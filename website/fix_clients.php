<?php

use Illuminate\Support\Facades\DB;
use App\Models\Client;
use Illuminate\Support\Facades\Hash;

// Ensure all clients have a unique email
$clients = Client::all();
foreach ($clients as $index => $client) {
    if (empty($client->email)) {
        $client->email = 'client' . $client->id . rand(100, 999) . '@kdsecurity.com';
        $client->password = Hash::make('password');
        $client->save();
    }
}
