<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;

class ClientDashboardController extends Controller
{
    public function index(Request $request)
    {
        $clientId = session('client_id');
        if (!$clientId) {
            return redirect('/login');
        }

        $client = Client::with(['auditTargets', 'auditReports'])->findOrFail($clientId);

        return view('client.dashboard', compact('client'));
    }
}