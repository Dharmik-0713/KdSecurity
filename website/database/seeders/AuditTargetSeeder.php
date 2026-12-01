<?php

namespace Database\Seeders;

use App\Models\AuditTarget;
use App\Models\Client;
use Illuminate\Database\Seeder;

class AuditTargetSeeder extends Seeder
{
    public function run(): void
    {
        $clients = Client::all();

        foreach ($clients as $client) {
            // Create 3 audit targets per client
            for ($i = 1; $i <= 3; $i++) {
                AuditTarget::create([
                    'client_id' => $client->id,
                    'name' => 'target_' . $i . '_' . strtolower($client->domain),
                    'label' => 'Main ' . $i . ' ' . $client->domain,
                    'status' => $i % 2 == 0 ? 'completed' : 'in_progress',
                    'progress' => $i * 30,
                    'high' => $i % 3,
                    'medium' => $i % 2,
                ]);
            }
        }
    }
}