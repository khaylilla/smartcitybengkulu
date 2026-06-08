<?php

// Skrip ini menggantikan seluruh data di tabel opd dengan daftar OPD baru.
// Jalankan: php scripts/replace_opd_list.php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Opd;
use App\Models\Dimensi;
use Illuminate\Support\Facades\DB;

try {
    echo "Memulai proses: truncate + insert OPD...\n";

    // Matikan cek foreign key sementara (MySQL)
    DB::statement('SET FOREIGN_KEY_CHECKS=0;');
    Opd::truncate();
    DB::statement('SET FOREIGN_KEY_CHECKS=1;');

    $rows = [
        ['nama' => 'Badan Kepegawaian dan Pengembangan SDM', 'website' => 'https://bkpsdm.bengkulukota.go.id', 'dimensi' => 'Smart Governance'],
        ['nama' => 'Badan Kesatuan Bangsa dan Politik', 'website' => 'https://kesbangpol.bengkulukota.go.id', 'dimensi' => 'Smart Governance'],
        ['nama' => 'Badan Penanggulangan Bencana Daerah', 'website' => 'https://bpbd.bengkulukota.go.id', 'dimensi' => 'Smart Environment'],
        ['nama' => 'Badan Pendapatan Daerah', 'website' => 'https://bapenda.bengkulukota.go.id', 'dimensi' => 'Smart Economy'],
        ['nama' => 'Badan Pengelolaan Keuangan dan Aset Daerah', 'website' => 'https://bpkad.bengkulukota.go.id', 'dimensi' => 'Smart Governance'],
        ['nama' => 'Badan Perencanaan Pembangunan Daerah', 'website' => '', 'dimensi' => 'Smart Governance'],
        ['nama' => 'Dinas Kearsipan dan Perpustakaan', 'website' => 'https://dispussip.bengkulukota.go.id', 'dimensi' => 'Smart Living'],
        ['nama' => 'Dinas Kependudukan dan Pencatatan Sipil', 'website' => 'https://disdukcapil.bengkulukota.go.id', 'dimensi' => 'Smart Living'],
        ['nama' => 'Dinas Kesehatan', 'website' => 'https://dinkes.bengkulukota.go.id', 'dimensi' => 'Smart Living'],
        ['nama' => 'Dinas Ketahanan Pangan dan Pertanian', 'website' => 'https://dtphp.bengkulukota.go.id', 'dimensi' => 'Smart Economy'],
        ['nama' => 'Dinas Ketenagakerjaan', 'website' => 'https://disnakertrans.bengkulukota.go.id', 'dimensi' => 'Smart Economy'],
        ['nama' => 'Dinas Komunikasi dan Informatika', 'website' => 'https://diskominfo.bengkulukota.go.id', 'dimensi' => 'Smart Governance'],
        ['nama' => 'Dinas Koperasi dan Usaha Kecil Menengah', 'website' => 'https://diskopumkm.bengkulukota.go.id', 'dimensi' => 'Smart Economy'],
        ['nama' => 'Dinas Lingkungan Hidup', 'website' => 'https://dlh.bengkulukota.go.id', 'dimensi' => 'Smart Environment'],
        ['nama' => 'Dinas Pekerjaan Umum dan Penataan Ruang', 'website' => 'https://dispuppr.bengkulukota.go.id', 'dimensi' => 'Smart Living'],
        ['nama' => 'Dinas Pemadam Kebakaran dan Penyelamatan', 'website' => 'https://damkar.bengkulukota.go.id', 'dimensi' => 'Smart Society'],
        ['nama' => 'Dinas P3AP2KB', 'website' => 'https://dp3ap2kb.bengkulukota.go.id', 'dimensi' => 'Smart Society'],
        ['nama' => 'Dinas Pemuda dan Olahraga', 'website' => 'https://dispora.bengkulukota.go.id', 'dimensi' => 'Smart Branding'],
        ['nama' => 'Dinas PMPTSP', 'website' => 'https://dpmptsp.bengkulukota.go.id', 'dimensi' => 'Smart Economy'],
        ['nama' => 'Dinas Pendidikan dan Kebudayaan', 'website' => 'https://disdikbud.bengkulukota.go.id', 'dimensi' => 'Smart Living'],
        ['nama' => 'Dinas Perdagangan dan Perindustrian', 'website' => 'https://disperindag.bengkulukota.go.id', 'dimensi' => 'Smart Economy'],
        ['nama' => 'Dinas Perhubungan', 'website' => 'https://dishub.bengkulukota.go.id', 'dimensi' => 'Smart Living'],
        ['nama' => 'Dinas Perikanan', 'website' => 'https://dislutkan.bengkulukota.go.id', 'dimensi' => 'Smart Economy'],
        ['nama' => 'Dinas Perumahan, Permukiman, Pertanahan', 'website' => 'https://disperkim.bengkulukota.go.id', 'dimensi' => 'Smart Living'],
        ['nama' => 'Dinas Sosial', 'website' => 'https://dinsos.bengkulukota.go.id', 'dimensi' => 'Smart Society'],
        ['nama' => 'Dinas Statistik', 'website' => 'https://statistik.bengkulukota.go.id', 'dimensi' => 'Smart Governance'],
        ['nama' => 'Inspektorat Daerah', 'website' => 'https://inspektorat.bengkulukota.go.id', 'dimensi' => 'Smart Governance'],
        ['nama' => 'Satuan Polisi Pamong Praja', 'website' => 'https://satpolpp.bengkulukota.go.id', 'dimensi' => 'Smart Governance'],
        ['nama' => 'Sekretariat Daerah', 'website' => 'https://setda.bengkulukota.go.id', 'dimensi' => 'Smart Governance'],
        ['nama' => 'Sekretariat DPRD', 'website' => 'https://setdprd.bengkulukota.go.id', 'dimensi' => 'Smart Governance'],
        ['nama' => 'RSUD Kota Bengkulu', 'website' => 'https://rsud.bengkulukota.go.id', 'dimensi' => 'Smart Living'],
        ['nama' => 'PPID Utama Kota Bengkulu', 'website' => 'https://ppid.bengkulukota.go.id', 'dimensi' => 'Smart Governance'],
    ];

    $inserted = 0;

    foreach ($rows as $r) {
        $dim = Dimensi::firstOrCreate(['nama' => $r['dimensi']], ['nama' => $r['dimensi']]);
        Opd::create([
            'nama_opd' => $r['nama'],
            'dimensi_id' => $dim->id,
            'website' => $r['website']
        ]);
        $inserted++;
    }

    echo "Selesai. Jumlah OPD yang dimasukkan: {$inserted}\n";

} catch (Exception $e) {
    echo "Terjadi kesalahan: " . $e->getMessage() . "\n";
    exit(1);
}

return 0;
