<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\SocialMonitorController;
use Illuminate\Http\Request;

$ctrl = new SocialMonitorController();
// create a request with empty body -> controller will load all configured media sources
$res = $ctrl->live(new Request());

if (is_object($res) && method_exists($res, 'getData')) {
    echo json_encode($res->getData(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
} else {
    echo json_encode($res, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
}
