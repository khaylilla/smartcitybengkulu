<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;

$id = 5; // target
echo "Simulate AJAX delete for dimensi id={$id}\n";

$req = Request::create('/admin/dimensi/' . $id, 'DELETE');
$req->headers->set('Accept', 'application/json');

$controller = new App\Http\Controllers\DimensiController();
$resp = $controller->destroy($req, $id);

if ($resp instanceof Illuminate\Http\JsonResponse || method_exists($resp, 'getContent')) {
    echo "Response: ";
    echo $resp->getContent() . PHP_EOL;
} else {
    echo "Unexpected response type\n";
}

echo "-- DIMENSI NOW --\n";
echo trim(shell_exec('php scripts/dump_dimensi.php')) . "\n";
