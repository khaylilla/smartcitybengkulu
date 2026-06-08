<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Layanan;
use App\Models\Dimensi;
use App\Models\Opd;

// create related dimensi/opd if not exist
$dim = Dimensi::firstOrCreate(
    ['nama' => 'Test Dimensi'],
    ['status' => 'aktif', 'deskripsi' => 'Dimensi untuk pengujian']
);
$opd = Opd::firstOrCreate(['nama_opd' => 'Unit Test OPD'], ['dimensi_id' => $dim->id]);

$payload = [
    'nama' => 'Layanan Test '.time(),
    'deskripsi' => 'Deskripsi test',
    'dimensi_id' => $dim->id,
    'opd_id' => $opd->id,
    'dimensi' => $dim->nama,
    'opd' => $opd->nama_opd,
    'url' => 'https://example.test',
    'ikon' => 'test-icon',
    'img' => null,
    'status' => 'aktif',
];

try {
    // Debug: list columns in layanans
    $columns = \Illuminate\Support\Facades\Schema::getColumnListing('layanans');
    echo "layanans columns: " . implode(', ', $columns) . "\n";

    $layanan = Layanan::create($payload);
    echo "Created Layanan id=" . $layanan->id . "\n";
} catch (Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
