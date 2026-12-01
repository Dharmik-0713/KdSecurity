<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\AuditTarget;
use Illuminate\Database\Seeder;

class KdSecuritySeeder extends Seeder
{
    public function run(): void
    {
        // TechCorp Inc. — Enterprise Multi-Target VAPT Suite
        $techcorp = Client::create([
            'name' => 'Test Client 1',
            'domain' => 'test1.com',
            'email' => 'test1@kdsecurity.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'package' => 'Standard VAPT',
            'status' => 'active',
            'overall_progress' => 50,
            'total_contract_value' => 2000,
            'payment_received' => 1000,
        ]);

        AuditTarget::create([
            'client_id' => $techcorp->id,
            'name' => 'target_1_test1.com',
            'label' => 'Main Web Application',
            'status' => 'completed',
            'progress' => 100,
            'high' => 2,
            'medium' => 3,
        ]);

        AuditTarget::create([
            'client_id' => $techcorp->id,
            'name' => 'target_2_test1.com',
            'label' => 'API Endpoint',
            'status' => 'in_progress',
            'progress' => 60,
            'critical' => 1,
        ]);

        // ShopEase E-Commerce
        $shopease = Client::create([
            'name' => 'Test Client 2',
            'domain' => 'test2.com',
            'email' => 'test2@kdsecurity.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'package' => 'Enterprise VAPT',
            'status' => 'active',
            'overall_progress' => 75,
            'total_contract_value' => 5000,
            'payment_received' => 3000,
        ]);

        AuditTarget::create([
            'client_id' => $shopease->id,
            'name' => 'target_1_test2.com',
            'label' => 'E-Commerce Web Application',
            'status' => 'in_progress',
            'progress' => 40,
        ]);

        // FinPay Ltd.
        $finpay = Client::create([
            'name' => 'Test Client 3',
            'domain' => 'test3.com',
            'email' => 'test3@kdsecurity.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'package' => 'Standard VAPT',
            'status' => 'active',
            'overall_progress' => 40,
            'total_contract_value' => 3000,
            'payment_received' => 1500,
        ]);

        AuditTarget::create([
            'client_id' => $finpay->id,
            'name' => 'target_1_test3.com',
            'label' => 'Payment Gateway',
            'status' => 'in_progress',
            'progress' => 65,
        ]);

        // Contact requests
        \App\Models\ContactRequest::create([
            'full_name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '+91 98765 43210',
            'package' => 'Standard',
            'website_url' => 'test1.com',
            'message' => 'Request for security audit',
            'status' => 'pending',
            'advance_percentage' => '0',
        ]);

        \App\Models\ContactRequest::create([
            'full_name' => 'Another User',
            'email' => 'another@example.com',
            'phone' => '+91 98765 43211',
            'package' => 'Enterprise',
            'website_url' => 'test2.com',
            'message' => 'Urgent audit request',
            'status' => 'reviewed',
            'advance_percentage' => '25',
        ]);

        \App\Models\ContactRequest::create([
            'full_name' => 'Third User',
            'email' => 'third@example.com',
            'phone' => '+91 98765 43212',
            'package' => 'Basic',
            'website_url' => 'test3.com',
            'message' => 'Scheduled audit',
            'status' => 'scheduled',
            'advance_percentage' => '50',
            'scheduled_date' => '2026-01-01',
        ]);
    }
}