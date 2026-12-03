<?php
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== ContactRequests ===\n";
\App\Models\ContactRequest::select('id','full_name','status','scheduled_date','email','package')
    ->get()->each(function($r){
        echo $r->id.' | '.$r->full_name.' | '.$r->status.' | '.$r->scheduled_date.' | '.$r->email.' | '.$r->package."\n";
    });

echo "\n=== Clients ===\n";
\App\Models\Client::select('id','name','email','domain','status','package')
    ->get()->each(function($c){
        echo $c->id.' | '.$c->name.' | '.$c->email.' | '.$c->domain.' | '.$c->status.' | '.$c->package."\n";
    });