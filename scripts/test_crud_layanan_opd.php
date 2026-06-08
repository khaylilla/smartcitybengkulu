<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Opd;
use App\Models\Dimensi;
use App\Models\Layanan;

echo "Starting CRUD test for OPD and Layanan...\n";

// 1. create Dimensi and Opd
$dim = Dimensi::firstOrCreate(['nama' => 'Test Dimensi CRUD'], ['deskripsi' => 'desc', 'ikon' => 'layers', 'status' => 'aktif', 'urutan' => 1000]);
$opd = Opd::create(['nama_opd' => 'Test OPD CRUD', 'website' => 'https://example.test', 'dimensi_id' => $dim->id]);

echo "Created Dimensi id={$dim->id}, Opd id={$opd->id}\n";

// 2. create Layanan
$lay = Layanan::create([
    'nama' => 'Test Layanan CRUD',
    'deskripsi' => 'Deskripsi layanan untuk testing',
    'dimensi' => $dim->nama,
    'opd' => $opd->nama_opd,
    'dimensi_id' => $dim->id,
    'opd_id' => $opd->id,
    'url' => 'https://example.test/service',
    'status' => 'aktif',
]);

echo "Created Layanan id={$lay->id}\n";

// 3. update Layanan
$lay->update(['nama' => 'Test Layanan CRUD - Updated']);
$lay->refresh();
echo "Updated Layanan name={$lay->nama}\n";

// 4. delete Layanan via controller
$lc = new App\Http\Controllers\LayananController();
$res = $lc->destroy($lay->id);
echo "Deleted layanan id={$lay->id} via controller\n";

// 5. create another layanan to test OPD delete reassignment
$lay2 = Layanan::create([
    'nama' => 'Test Layanan 2',
    'deskripsi' => 'Second layanan',
    'dimensi' => $dim->nama,
    'opd' => $opd->nama_opd,
    'dimensi_id' => $dim->id,
    'opd_id' => $opd->id,
    'url' => 'https://example.test/service2',
    'status' => 'aktif',
]);

echo "Created Layanan id={$lay2->id} to test OPD delete reassignment\n";

// 6. delete OPD via controller
$bc = new App\Http\Controllers\BadanController();
$resp = $bc->destroy($opd->id);

// show layanan now
$after = Layanan::find($lay2->id);
echo "After OPD delete, layanan opd_id={$after->opd_id}, opd string={$after->opd}\n";

// cleanup: delete created dimensi fallback if present
// (skip cleanup to leave DB state visible)

echo "CRUD test complete.\n";
