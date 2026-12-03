<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditReport;
use App\Models\AuditReportEvidence;
use App\Models\AuditTarget;
use App\Models\Client;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuditReportController extends Controller
{
    public function create($clientId, $targetId)
    {
        $client = Client::findOrFail($clientId);
        $target = AuditTarget::findOrFail($targetId);

        return view('admin.reports.create', compact('client', 'target'));
    }

    public function store(Request $request, $clientId, $targetId)
    {
        $validated = $request->validate([
            'report_title' => 'required|string|max:255',
            'summary' => 'required|string',
            'critical_count' => 'required|integer',
            'high_count' => 'required|integer',
            'medium_count' => 'required|integer',
            'low_count' => 'required|integer',
            'findings' => 'nullable|string',
            'evidence.*' => 'nullable|file|max:10240', // max 10MB per file
        ]);

        $report = AuditReport::create(array_merge($validated, [
            'client_id' => $clientId,
            'audit_target_id' => $targetId,
            'status' => 'generated',
            'generated_at' => now(),
        ]));

        // Upload evidence files
        if ($request->hasFile('evidence')) {
            foreach ($request->file('evidence') as $file) {
                $path = $file->store('evidence', 'public');
                AuditReportEvidence::create([
                    'report_id' => $report->id,
                    'file_path' => $path,
                    'description' => $file->getClientOriginalName(),
                ]);
            }
        }

        // Send New Report Email Notification to Client if email exists
        if ($report->client && $report->client->email) {
            try {
                $client = $report->client;
                $emailContent = "Hello {$client->name},\n\n".
                    "A new security audit report has been generated for your target ({$report->auditTarget->name}):\n\n".
                    "Report Title: {$report->report_title}\n".
                    "Critical Issues: {$report->critical_count} | High Issues: {$report->high_count} | Medium Issues: {$report->medium_count} | Low Issues: {$report->low_count}\n\n".
                    "You can view and download your full report by logging into your client portal:\n".
                    route('client.dashboard')."\n\n".
                    "Best regards,\nKdSecurity Team";

                Mail::raw($emailContent, function ($message) use ($client, $report) {
                    $message->to($client->email)
                        ->subject('New Security Audit Report Generated: '.$report->report_title);
                });
            } catch (\Exception $e) {
                Log::error('Failed to send report generation email: '.$e->getMessage());
            }
        }

        return redirect()->route('admin.reports.show', $report->id)
            ->with('success', 'Report generated successfully!');
    }

    public function uploadEvidence(Request $request, $reportId)
    {
        $report = AuditReport::findOrFail($reportId);

        $request->validate([
            'evidence.*' => 'required|file|max:10240',
        ]);

        foreach ($request->file('evidence') as $file) {
            $path = $file->store('evidence', 'public');
            AuditReportEvidence::create([
                'report_id' => $report->id,
                'file_path' => $path,
                'description' => $file->getClientOriginalName(),
            ]);
        }

        return back()->with('success', 'Evidence uploaded successfully!');
    }

    public function show($id)
    {
        $report = AuditReport::with(['client', 'auditTarget', 'evidence'])->findOrFail($id);

        return view('admin.reports.show', compact('report'));
    }

    public function clientShow($id)
    {
        $report = AuditReport::with(['client', 'auditTarget', 'evidence'])->findOrFail($id);

        if (session('client_id') !== $report->client_id) {
            abort(403, 'Unauthorized access to report.');
        }

        return view('admin.reports.show', compact('report'));
    }

    public function downloadPdf($id)
    {
        $report = AuditReport::with(['client', 'auditTarget', 'evidence'])->findOrFail($id);

        // Check client authorization - only the report's client can download PDF
        if (session('client_id') && session('client_id') !== $report->client_id) {
            abort(403, 'Unauthorized access to report.');
        }

        $pdf = Pdf::loadView('reports.pdf', compact('report'));

        return $pdf->download('KdSecurity_Report_'.$report->id.'.pdf');
    }
}
