<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ContactRequest;
use App\Models\Client;

$c = ContactRequest::where('full_name', 'abctech')->first();
if (!$c) { echo "Request not found\n"; exit; }

$packagePrices = ['basic' => 15000, 'pro' => 35000, 'enterprise' => 75000];
$package = $c->package ?? 'basic';
$clientData = [
    'name' => $c->full_name,
    'email' => $c->email,
    'domain' => $c->website_url ?? 'N/A',
    'status' => 'active',
    'package' => ucfirst($package),
    'password' => \Illuminate\Support\Facades\Hash::make('password123'),
    'total_contract_value' => $packagePrices[$package] ?? 0,
    'payment_received' => 0,
    'overall_progress' => 0,
];

Client::create($clientData);
echo "Client created: abctech\n";
echo "Total clients: ".Client::count()."\n";