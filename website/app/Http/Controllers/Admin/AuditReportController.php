<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditReport;
use App\Models\Client;
use App\Models\AuditTarget;
use Illuminate\Http\Request;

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
        ]);

        $report = AuditReport::create(array_merge($validated, [
            'client_id' => $clientId,
            'audit_target_id' => $targetId,
            'status' => 'generated',
            'generated_at' => now(),
        ]));

        return redirect()->route('admin.reports.show', $report->id)
                         ->with('success', 'Report draft created!');
    }

    public function show($id)
    {
        $report = AuditReport::with(['client', 'auditTarget'])->findOrFail($id);
        return view('admin.reports.show', compact('report'));
    }

    public function clientShow($id)
    {
        $report = AuditReport::with(['client', 'auditTarget'])->findOrFail($id);

        if (session('client_id') !== $report->client_id) {
            abort(403, 'Unauthorized access to report.');
        }

        return view('admin.reports.show', compact('report'));
    }
}
