<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Client;
use App\Models\ContactRequest;

echo "=== CONTACT REQUESTS ===\n";
foreach (ContactRequest::all(['id','full_name','status','scheduled_date','package','website_url']) as $r) {
    echo $r->id.' | '.$r->full_name.' | '.$r->status.' | '.$r->scheduled_date.' | '.$r->package.' | '.$r->website_url."\n";
}
echo "\n=== CLIENTS ===\n";
echo 'Count: '.Client::count()."\n";
