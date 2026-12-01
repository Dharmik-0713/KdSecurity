<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create clients with unique emails and passwords
        $clients = [
            [
                'name' => 'TechCorp Inc.',
                'domain' => 'techcorp.io',
                'package' => 'Enterprise Multi-Target VAPT Suite',
                'status' => 'active',
                'overall_progress' => 75,
                'total_contract_value' => 6500,
                'payment_received' => 4000,
            ],
            [
                'name' => 'ShopEase E-Commerce',
                'domain' => 'shopease.com',
                'package' => 'Standard VAPT',
                'status' => 'active',
                'overall_progress' => 40,
                'total_contract_value' => 3000,
                'payment_received' => 1500,
            ],
            [
                'name' => 'FinPay Ltd.',
                'domain' => 'finpay.net',
                'package' => 'Standard VAPT',
                'status' => 'active',
                'overall_progress' => 65,
                'total_contract_value' => 4500,
                'payment_received' => 3000,
            ],
            [
                'name' => 'Digital Solutions Ltd.',
                'domain' => 'digitalsolutions.com',
                'package' => 'Enterprise VAPT',
                'status' => 'active',
                'overall_progress' => 55,
                'total_contract_value' => 5000,
                'payment_received' => 2500,
            ],
        ];

        foreach ($clients as $clientData) {
            Client::create([
                'name' => $clientData['name'],
                'domain' => $clientData['domain'],
                'package' => $clientData['package'],
                'status' => $clientData['status'],
                'overall_progress' => $clientData['overall_progress'],
                'total_contract_value' => $clientData['total_contract_value'],
                'payment_received' => $clientData['payment_received'],
                'email' => 'client' . rand(100, 999) . '@kdsecurity.com',
                'password' => Hash::Make('password'),
            ]);
        }
    }
}