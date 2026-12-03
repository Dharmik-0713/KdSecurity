<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Resetting Third User to scheduled...\n";
\App\Models\ContactRequest::where('full_name', 'Third User')->update(['status' => 'scheduled']);

echo "Running AdminController index()...\n";
$controller = new \App\Http\Controllers\Admin\AdminController();
$controller->index();

echo "Checking if Third User is reviewed and client exists...\n";
$req = \App\Models\ContactRequest::where('full_name', 'Third User')->first();
echo "Status: " . $req->status . "\n";

$client = \App\Models\Client::where('name', 'Third User')->first();
if ($client) {
    echo "Client found: " . $client->name . " | Email: " . $client->email . "\n";
} else {
    echo "Client NOT found.\n";
}
