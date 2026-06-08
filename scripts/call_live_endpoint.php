<?php
// Bootstrap and invoke SocialMonitorController::live() to simulate the live endpoint.
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\SocialMonitorController;

try {
    $controller = new SocialMonitorController();
    $request = Request::create('/admin/berita/trending/live', 'POST', []);
    $response = $controller->live($request);

    // Response can be a JsonResponse
    $content = $response->getContent();
    echo "Live endpoint response:\n";
    echo $content . "\n";
} catch (\Throwable $t) {
    echo "Error invoking live(): " . $t->getMessage() . "\n";
    echo $t->getTraceAsString() . "\n";
    exit(1);
}
