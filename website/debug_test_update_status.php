<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ContactRequest;
use App\Http\Controllers\Admin\AdminController;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;

$controller = app(AdminController::class);
$request = Request::create('/admin/contact-requests/4/update-status', 'POST', [], [], [], [], json_encode(['status' => 'reviewed']));
$request->setLaravelSession($app->make('session'));

$result = $controller->updateStatus($request, 4);

echo "Update status result:\n";
var_dump($result->getContent());

echo "\nClient count: ".App\Models\Client::count()."\n";
foreach (App\Models\Client::all(['name','email','status','package']) as $c) {
    echo $c->name.' | '.$c->email.' | '.$c->status.' | '.$c->package."\n";
}