<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\SocialMonitorController;
use Illuminate\Http\Request;

$ctrl = new SocialMonitorController();
$res = $ctrl->live(new Request());
$data = [];
if (is_object($res) && method_exists($res, 'getData')) {
    $out = $res->getData();
    if (is_array($out) && isset($out['data']) && is_array($out['data'])) {
        $data = $out['data'];
    } elseif (is_object($out) && isset($out->data) && is_array($out->data)) {
        $data = $out->data;
    }
}

echo count($data) . "\n";
