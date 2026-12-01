<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ContactRequest;

echo "=== CONTACT REQUESTS STATUS ===\n";
foreach (ContactRequest::all(['full_name','status','scheduled_date']) as $r) {
    echo $r->full_name . ' | ' . $r->status . ' | ' . ($r->scheduled_date ? $r->scheduled_date->toDateString() : 'N/A') . "\n";
}