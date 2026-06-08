<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\SocialMonitorController;
use Illuminate\Http\Request;

$ctrl = new SocialMonitorController();
$res = $ctrl->refresh(new Request());
echo "Trending refreshed.\n";
echo json_encode($res->getData(), JSON_PRETTY_PRINT) . "\n";
