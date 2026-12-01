<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\FinanceRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class FinanceController extends Controller
{
    public function index($clientId)
    {
        $client = Client::with('financeRecords')->findOrFail($clientId);
        $records = $client->financeRecords()->latest()->get();

        return view('admin.finance.index', compact('client', 'records'));
    }

    public function create($clientId)
    {
        $client = Client::findOrFail($clientId);

        return view('admin.finance.create', compact('client'));
    }

    public function store(Request $request, $clientId)
    {
        $client = Client::findOrFail($clientId);

        $validated = $request->validate([
            'invoice_number' => 'required|string|max:255|unique:finance_records,invoice_number',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,paid,overdue',
            'due_date' => 'required|date',
            'paid_date' => 'nullable|date|after_or_equal:due_date',
            'description' => 'nullable|string',
        ]);

        $client->financeRecords()->create($validated);

        return redirect()->route('admin.finance.index', $clientId)
            ->with('success', 'Finance record created successfully!');
    }

    public function edit($clientId, $recordId)
    {
        $client = Client::findOrFail($clientId);
        $record = FinanceRecord::where('client_id', $clientId)->findOrFail($recordId);

        return view('admin.finance.edit', compact('client', 'record'));
    }

    public function update(Request $request, $clientId, $recordId)
    {
        $record = FinanceRecord::where('client_id', $clientId)->findOrFail($recordId);

        $validated = $request->validate([
            'invoice_number' => 'required|string|max:255|unique:finance_records,invoice_number,' . $record->id,
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,paid,overdue',
            'due_date' => 'required|date',
            'paid_date' => 'nullable|date|after_or_equal:due_date',
            'description' => 'nullable|string',
        ]);

        $record->update($validated);

        return redirect()->route('admin.finance.index', $clientId)
            ->with('success', 'Finance record updated successfully!');
    }

    public function destroy($clientId, $recordId)
    {
        $record = FinanceRecord::where('client_id', $clientId)->findOrFail($recordId);
        $record->delete();

        return redirect()->route('admin.finance.index', $clientId)
            ->with('success', 'Finance record deleted successfully!');
    }
}
