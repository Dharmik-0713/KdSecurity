<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use App\Models\Client;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Hash;

$client = Client::first();

if (! $client) {
    echo "No client found in database.\n";
    exit;
}

// Ensure the first client has a valid email and password
if (empty($client->email) || strpos($client->email, '@') === false) {
    $client->email = 'techcorp@kdsecurity.com';
}

$client->password = Hash::make('password123');
$client->save();

echo "Client login credentials updated successfully:\n";
echo 'Email: '.$client->email."\n";
echo "Password: password123\n";
