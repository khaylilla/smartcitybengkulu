<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Layanan;
use App\Models\Dimensi;
use App\Models\Opd;
use Illuminate\Support\Facades\Storage;

// Data from the UI screenshot
$nama = 'dwkqdllkjd';
$deskripsi = 'wow';
$dimensiName = 'Smart City';
$opdName = 'Dinas Kominfo';
$url = 'https://kominfo.bengkulukota.go.id/';
$ikon = 'home';
$status = 'aktif';

// find or create dimensi/opd
$dim = Dimensi::firstOrCreate(
    ['nama' => $dimensiName],
    ['status' => 'aktif', 'deskripsi' => 'dibuat oleh script otomatis']
);
$opd = Opd::firstOrCreate(
    ['nama_opd' => $opdName],
    ['dimensi_id' => $dim->id, 'website' => $url]
);

// choose an image from public/images as placeholder
$sourceImage = public_path('images/hero-banner.png');
if (!file_exists($sourceImage)) {
    echo "Source image not found: $sourceImage\n";
    exit(1);
}

$destinationPath = 'layanans/' . uniqid() . '-' . basename($sourceImage);
// ensure public disk exists
Storage::disk('public')->put($destinationPath, file_get_contents($sourceImage));
$publicUrl = Storage::url($destinationPath);

$payload = [
    'nama' => $nama,
    'deskripsi' => $deskripsi,
    'dimensi_id' => $dim->id,
    'opd_id' => $opd->id,
    'dimensi' => $dim->nama,
    'opd' => $opd->nama_opd,
    'url' => $url,
    'ikon' => $ikon,
    'img' => $publicUrl,
    'status' => $status,
];

try {
    $layanan = Layanan::create($payload);
    echo "Created layanan id=" . $layanan->id . "\n";
    echo "Image URL: " . $publicUrl . "\n";
} catch (Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
