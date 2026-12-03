<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditReport;
use App\Models\AuditTarget;
use App\Models\Client;
use App\Models\ContactRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index()
    {
        $clients = Client::with('auditTargets')->get();
        $totalClients = $clients->count();
        $inProgressAudits = $clients->where('status', 'active')->count();
        $completedProjects = $clients->where('status', 'completed')->count();
        $pendingReports = $clients->filter(function ($c) {
            return $c->overall_progress < 100;
        })->count();

        return view('admin.admin', compact('clients', 'totalClients', 'inProgressAudits', 'completedProjects', 'pendingReports'));
    }

    /**
     * Check for scheduled requests that should now be reviewed
     */
    public function checkScheduledRequests()
    {
        $scheduledRequests = ContactRequest::where('status', 'scheduled')
            ->whereNotNull('scheduled_date')
            ->whereDate('scheduled_date', '<=', now()->toDateString())
            ->get();

        foreach ($scheduledRequests as $request) {
            // Update status to reviewed when the scheduled date is reached
            $request->update(['status' => 'reviewed']);

            // Create client record if status is 'reviewed' and no client exists
            $existingClient = Client::where('name', $request->full_name)->first();
            if (! $existingClient) {
                $packagePrices = ['basic' => 15000, 'pro' => 35000, 'enterprise' => 75000];
                $package = $request->plan ?? 'basic';
                $clientData = [
                    'name' => $request->full_name,
                    'email' => $request->email,
                    'domain' => $request->website_url ?? 'N/A',
                    'status' => 'active',
                    'package' => ucfirst($package),
                    'password' => Hash::make('password123'), // Default password
                    'total_contract_value' => $packagePrices[$package] ?? 0,
                    'payment_received' => 0,
                    'overall_progress' => 0,
                ];
                Client::create($clientData);
            }

            // Send notification to client (if email exists)
            if ($request->client && $request->client->email) {
                try {
                    $emailContent = "Hello {$request->full_name},\n\n".
                        "Your security audit request has been scheduled for review on " .
                        $request->scheduled_date->format('M d, Y') . "\n\n".
                        "We will contact you with the results once the review is complete.\n\n".
                        "Best regards,\nKdSecurity Team";

                    $clientEmail = $request->client->email;
                    Mail::raw($emailContent, function ($message) use ($clientEmail) {
                        $message->to($clientEmail)
                            ->subject('Scheduled Security Audit Request');
                    });
                } catch (\Exception $e) {
                    Log::error('Failed to send scheduled request notification: ' . $e->getMessage());
                }
            }
        }
    }

    public function clientDetail($id = null)
    {
        // Default to TechCorp Inc. if no ID provided
        $client = $id ? Client::with('auditTargets')->findOrFail($id) : Client::with('auditTargets')->first();

        return view('admin.client-detail', compact('client'));
    }

    /**
     * Generate or reset password for a client
     *
     * @param  int  $clientId
     * @return RedirectResponse
     */
    public function generateClientCredentials(Request $request, $clientId)
    {
        $client = Client::findOrFail($clientId);

        $request->validate([
            'new_email' => [
                'required',
                'email',
                Rule::unique('clients', 'email')->ignore($client->id),
            ],
            'password' => 'nullable|string|min:8',
        ], [
            'new_email.unique' => 'This email is already used by another client.',
        ]);

        // Update email
        $client->email = $request->new_email;

        // Use provided password, otherwise auto-generate a strong one
        $plainPassword = $request->filled('password')
            ? $request->password
            : Str::password(12);

        $client->password = Hash::make($plainPassword);
        $client->save();

        // Send Email Notification with Credentials
        try {
            $emailContent = "Hello {$client->name},\n\n".
                "Your KdSecurity Client Portal credentials have been generated / updated:\n\n".
                'Login URL: '.route('login')."\n".
                "Email: {$client->email}\n".
                "Password: {$plainPassword}\n\n".
                "Please log in and change your password upon your first visit.\n\n".
                "Best regards,\nKdSecurity Team";

            Mail::raw($emailContent, function ($message) use ($client) {
                $message->to($client->email)
                    ->subject('Your KdSecurity Client Portal Credentials');
            });
        } catch (\Exception $e) {
            Log::error('Failed to send client credentials email: '.$e->getMessage());
        }

        return redirect()
            ->route('admin.client-detail', $client->id)
            ->with('success', 'Client credentials saved successfully!')
            ->with('generated_password', $plainPassword)
            ->with('generated_email', $client->email);
    }

    public function addTarget(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'label' => 'nullable|string|max:255',
        ]);

        AuditTarget::create([
            'client_id' => $id,
            'name' => $request->name,
            'label' => $request->label ?? 'General Asset',
            'status' => 'queued',
            'progress' => 0,
            'critical' => 0,
            'high' => 0,
            'medium' => 0,
            'low' => 0,
        ]);

        return redirect()
            ->route('admin.client-detail', $id)
            ->with('success', 'Target domain added successfully!');
    }

    /**
     * Update progress / vulnerabilities of a target asset
     */
    public function updateTarget(Request $request, $id, $targetId)
    {
        $request->validate([
            'progress' => 'required|integer|min:0|max:100',
            'status' => 'required|in:queued,in_progress,completed',
            'critical' => 'nullable|integer|min:0',
            'high' => 'nullable|integer|min:0',
            'medium' => 'nullable|integer|min:0',
            'low' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $target = AuditTarget::where('client_id', $id)->findOrFail($targetId);

        $data = [
            'progress' => $request->progress,
            'critical' => $request->critical ?? 0,
            'high' => $request->high ?? 0,
            'medium' => $request->medium ?? 0,
            'low' => $request->low ?? 0,
            'notes' => $request->notes,
        ];

        // Auto-align status with progress
        $status = $request->status;
        if ((int) $request->progress >= 100) {
            $status = 'completed';
        } elseif ($status === 'queued' && (int) $request->progress > 0) {
            $status = 'in_progress';
        }
        $data['status'] = $status;

        $target->update($data);

        // Recompute overall account progress as average of all targets
        $client = Client::with('auditTargets')->findOrFail($id);
        $client->overall_progress = $client->auditTargets->count()
            ? (int) round($client->auditTargets->avg('progress'))
            : 0;
        $client->save();

        return redirect()
            ->route('admin.client-detail', $id)
            ->with('success', 'Target updated successfully!');
    }

    /**
     * Close the client account once all work is finished
     */
    public function completeClient($id)
    {
        $client = Client::with('auditTargets')->findOrFail($id);

        foreach ($client->auditTargets as $target) {
            $target->progress = 100;
            $target->status = 'completed';
            $target->save();
        }

        $client->overall_progress = 100;
        $client->status = 'completed';
        $client->save();

        // Mark all generated reports as sent (delivered to client)
        AuditReport::where('client_id', $id)->update(['status' => 'sent']);

        return redirect()
            ->route('admin.client-detail', $id)
            ->with('success', 'Client account closed and marked as completed!');
    }

    public function contactRequests()
    {
        $requests = ContactRequest::latest()->get();
        $total = $requests->count();
        $pending = $requests->where('status', 'pending')->count();
        $reviewed = $requests->where('status', 'reviewed')->count();
        $scheduled = $requests->where('status', 'scheduled')->count();

        return view('admin.contact-requests', compact('requests', 'total', 'pending', 'reviewed', 'scheduled'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,reviewed',
        ]);

        $contact = ContactRequest::findOrFail($id);
        $contact->status = $request->status;
        $contact->scheduled_date = null;
        $contact->save();

        // Sync client visibility on the Admin Control Panel (client page)
        // - reviewed  → client appears on the client page
        // - pending   → client hidden from the client page
        $existingClient = Client::where('name', $contact->full_name)->first();

        if ($contact->status === 'reviewed') {
            $packagePrices = ['basic' => 15000, 'pro' => 35000, 'enterprise' => 75000];
            $package = $contact->package ?? 'basic';
            $clientData = [
                'name' => $contact->full_name,
                'email' => $contact->email,
                'domain' => $contact->website_url ?? 'N/A',
                'status' => 'active',
                'package' => ucfirst($package),
                'password' => Hash::make('password123'), // Default password
                'total_contract_value' => $packagePrices[$package] ?? 0,
                'payment_received' => 0,
                'overall_progress' => 0,
            ];

            if ($existingClient) {
                $existingClient->update($clientData);
            } else {
                Client::create($clientData);
            }
        } else {
            // pending → remove from client page
            if ($existingClient) {
                $existingClient->delete();
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Status updated successfully!']);
        }

        return back()->with('success', 'Status updated successfully!');
    }
}
