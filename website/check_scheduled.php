<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$requests = App\Models\ContactRequest::where('status', 'scheduled')->get();
echo "Scheduled requests count: " . $requests->count() . "\n";
foreach ($requests as $r) {
    echo $r->id . ': ' . $r->full_name . ' | date: ' . ($r->scheduled_date ?? 'NULL') . ' | status: ' . $r->status . "\n";
}

echo "\n--- Running checkScheduledRequests ---\n";
$controller = new App\Http\Controllers\Admin\AdminController();
$controller->checkScheduledRequests();

echo "\nAfter check:\n";
$requests = App\Models\ContactRequest::where('status', 'scheduled')->get();
echo "Still scheduled: " . $requests->count() . "\n";
foreach ($requests as $r) {
    echo $r->id . ': ' . $r->full_name . ' | ' . $r->status . "\n";
}