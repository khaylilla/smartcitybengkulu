<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;

echo "-- DIMENSI BEFORE --\n";
echo trim(shell_exec('php scripts/dump_dimensi.php')) . "\n\n";

$first = App\Models\Dimensi::first();
if (!$first) {
    echo "No dimensi found, creating a sample...\n";
    $first = App\Models\Dimensi::create([
        'nama' => 'Sample Dimensi',
        'deskripsi' => 'Created for test',
        'ikon' => 'layers',
        'status' => 'aktif',
        'urutan' => 999,
    ]);
}

echo "Using dimensi id={$first->id}\n";

// Test edit (store) - update nama/deskripsi via controller
$controller = new App\Http\Controllers\DimensiController();
$payload = [
    'id' => $first->id,
    'nama' => $first->nama . ' (edited)',
    'deskripsi' => ($first->deskripsi ?? '') . ' (edited)',
    'status' => $first->status ?? 'aktif',
    'urutan' => $first->urutan ?? 1,
    'ikon' => $first->ikon ?? 'layers',
    // only include gambar_url if it's a valid absolute URL
    'gambar_url' => (filter_var($first->gambar ?? '', FILTER_VALIDATE_URL) ? $first->gambar : null),
];

$req = Request::create('/admin/dimensi/store', 'POST', $payload);
// Call store
$resp = $controller->store($req);
echo "Store called (edit).\n";

echo "-- DIMENSI AFTER EDIT --\n";
echo trim(shell_exec('php scripts/dump_dimensi.php')) . "\n\n";

// Test delete via controller destroy
echo "Deleting dimensi id={$first->id}...\n";
$controller->destroy($first->id);

echo "-- DIMENSI AFTER DELETE --\n";
echo trim(shell_exec('php scripts/dump_dimensi.php')) . "\n";
