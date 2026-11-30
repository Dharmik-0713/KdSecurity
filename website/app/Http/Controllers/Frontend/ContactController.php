<?php

namespace App\Http\Controllers\Frontend;

use App\Models\ContactRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $package = $request->query('package');
        return view('frontend.contact', compact('package'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'package' => 'nullable|string|max:50',
            'website_url' => 'nullable|url|max:255',
            'message' => 'nullable|string|max:5000',
            'advance_percentage' => 'required|string|in:0,25,50,100',
        ]);

        $contactRequest = ContactRequest::create($data);

        // Send email notification to Admin
        try {
            $emailContent = "New Security Audit Request Details:\n\n" .
                "Name: {$data['full_name']}\n" .
                "Email: {$data['email']}\n" .
                "Phone: " . ($data['phone'] ?? 'N/A') . "\n" .
                "Plan Selected: " . ucfirst($data['package'] ?? 'Custom') . "\n" .
                "Website: " . ($data['website_url'] ?? 'N/A') . "\n" .
                "Advance Option Chosen: {$data['advance_percentage']}%\n" .
                "Message: " . ($data['message'] ?? 'None');

            Mail::raw($emailContent, function ($message) use ($data) {
                $message->to('dharmik.poshia@gmail.com')
                        ->subject('New Security Audit Request - ' . $data['full_name']);
            });
        } catch (\Exception $e) {
            Log::error("Failed to send contact email: " . $e->getMessage());
        }

        return redirect()->route('contact')
            ->with('success', 'Thank you, ' . $data['full_name'] . '. Your security audit request has been received. We will contact you shortly.');
    }
}