<?php

// Update only the `img` column for layanan matching by `nama`.
// Usage: php tools/update_layanan_images.php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Layanan;
use Illuminate\Support\Facades\DB;

$layanan = [
    ['nama' => 'E-Kinerja', 'img' => 'https://bkpsdm.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'E-Absen', 'img' => 'https://bkpsdm.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'SIMPEG', 'img' => 'https://bkpsdm.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'SEPIA', 'img' => 'https://bkpsdm.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'SIYANTI', 'img' => 'https://bkpsdm.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'SIPUKEK', 'img' => 'https://setda.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'LPSE', 'img' => 'https://lpse.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'PPID', 'img' => 'https://ppid.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'JDIH', 'img' => 'https://jdih.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'CSIRT', 'img' => 'https://csirt.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'PSE', 'img' => 'https://diskominfo.bengkulukota.go.id/pse/favicon.ico'],
    ['nama' => 'IPKD', 'img' => 'https://ipkd.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'TEMPOYAK', 'img' => 'https://tempoyak.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'Satu Data Bengkulu', 'img' => 'https://data.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'SIBER PRO', 'img' => 'https://diskominfo.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'Ben-Connect', 'img' => 'https://benconnect.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'E-Katalog Lokal', 'img' => 'https://ekatalog.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'Cloud Storage', 'img' => 'https://kominfo.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'Email Pribadi (ASN)', 'img' => 'https://kominfo.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'Hosting Gratis', 'img' => 'https://kominfo.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'Pembuatan Email', 'img' => 'https://kominfo.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'Permintaan Rekaman CCTV', 'img' => 'https://kominfo.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'Pembuatan Aplikasi & Web', 'img' => 'https://kominfo.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'Permohonan TTE', 'img' => 'https://kominfo.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'Sub Domain Baru', 'img' => 'https://kominfo.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'Kemitraan Media', 'img' => 'https://kominfo.bengkulukota.go.id/favicon.ico'],

    ['nama' => 'E-Pariwisata', 'img' => 'https://pariwisata.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'Agenda dan Event', 'img' => 'https://agenda.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'Website Diskominfo', 'img' => 'https://diskominfo.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'JDIH Kota Bengkulu', 'img' => 'https://jdih.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'Profil Kota Bengkulu', 'img' => 'https://profil.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'SIPARTA', 'img' => 'https://pariwisata.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'INOVASI', 'img' => 'https://inovasi.bengkulukota.go.id/favicon.ico'],

    ['nama' => 'SI-PERIZINAN', 'img' => 'https://dpmptsp.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'e-SAMSAT', 'img' => 'https://bapenda.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'SIBABE', 'img' => 'https://sibabe.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'PADEK', 'img' => 'https://bapenda.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'SIGAHADA', 'img' => 'https://disperindag.bengkulukota.go.id/favicon.ico'],

    ['nama' => 'SIM Puskesmas', 'img' => 'https://dinkes.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'Website RSHD', 'img' => 'https://linktr.ee/favicon.ico'],
    ['nama' => 'PPDB Online', 'img' => 'https://bengkulu.spmb.id/favicon.ico'],
    ['nama' => 'SRIKANDI', 'img' => 'https://srikandi.arsip.go.id/favicon.ico'],
    ['nama' => 'Sistem Informasi Kearsipan', 'img' => 'https://disarpus.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'NGEKIRONLINE', 'img' => 'http://ngekironline.co.id/favicon.ico'],
    ['nama' => 'SLAWE', 'img' => 'https://dukcapil.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'Apelkito', 'img' => 'https://perkim.bengkulukota.go.id/favicon.ico'],

    ['nama' => 'E-Hibah Bansos', 'img' => 'https://dinsos.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'DTKS', 'img' => 'https://dtks.kemensos.go.id/favicon.ico'],
    ['nama' => 'Layanan Darurat 112', 'img' => 'https://diskominfo.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'Silapkar', 'img' => 'https://silapkar.bengkulukota.go.id/favicon.ico'],

    ['nama' => 'Peta Rawan Bencana', 'img' => 'https://bpbd.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'SIL', 'img' => 'https://dlh.bengkulukota.go.id/favicon.ico'],
    ['nama' => 'Monitoring Kualitas Air', 'img' => 'https://dlh.bengkulukota.go.id/favicon.ico'],
];

echo "Starting update of layanan images...\n";

$updated = 0;
$missing = [];

DB::beginTransaction();
try {
    foreach ($layanan as $item) {
        $lay = Layanan::where('nama', $item['nama'])->first();
        if (!$lay) {
            $missing[] = $item['nama'];
            echo "Not found: {$item['nama']}\n";
            continue;
        }

        $lay->img = $item['img'];
        $lay->save();
        $updated++;
        echo "Updated img for: {$lay->nama} (id={$lay->id})\n";
    }

    DB::commit();
    echo "Update complete. Updated: {$updated}, Missing: " . count($missing) . "\n";
    if (count($missing) > 0) {
        echo "Missing names:\n" . implode("\n", $missing) . "\n";
    }
} catch (\Throwable $e) {
    DB::rollBack();
    echo "Error during update: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}

return 0;
