<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// id to delete (optional CLI arg)
$id = isset($argv[1]) && is_numeric($argv[1]) ? (int)$argv[1] : 4;

echo "Deleting dimensi id={$id}...\n";

$controller = new App\Http\Controllers\DimensiController();
$controller->destroy($id);

echo "-- DIMENSI NOW --\n";
echo trim(shell_exec('php scripts/dump_dimensi.php')) . "\n";
