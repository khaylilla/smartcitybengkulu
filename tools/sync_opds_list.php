<?php

// Sync OPD list script
// Usage: php tools/sync_opds_list.php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Opd;
use App\Models\Dimensi;
use Illuminate\Support\Facades\DB;

$list = [
    ['nama' => 'Badan Kepegawaian dan Pengembangan Sumber Daya Manusia', 'website' => 'https://bkpsdm.bengkulukota.go.id'],
    ['nama' => 'Badan Kesatuan Bangsa dan Politik', 'website' => 'https://kesbangpol.bengkulukota.go.id'],
    ['nama' => 'Badan Penanggulangan Bencana Daerah', 'website' => 'https://bpbd.bengkulukota.go.id'],
    ['nama' => 'Badan Pendapatan Daerah', 'website' => 'https://bapenda.bengkulukota.go.id'],
    ['nama' => 'Badan Pengelolaan Keuangan dan Aset Daerah', 'website' => 'https://bpkad.bengkulukota.go.id'],
    ['nama' => 'Badan Perencanaan Pembangunan Daerah', 'website' => 'https://bappeda.bengkulukota.go.id'],
    ['nama' => 'Dinas Kearsipan dan Perpustakaan', 'website' => 'https://dispussip.bengkulukota.go.id'],
    ['nama' => 'Dinas Kependudukan dan Pencatatan Sipil', 'website' => 'https://disdukcapil.bengkulukota.go.id'],
    ['nama' => 'Dinas Kesehatan', 'website' => 'https://dinkes.bengkulukota.go.id'],
    ['nama' => 'Dinas Ketahanan Pangan dan Pertanian', 'website' => 'https://dtphp.bengkulukota.go.id'],
    ['nama' => 'Dinas Ketenagakerjaan', 'website' => 'https://disnakertrans.bengkulukota.go.id'],
    ['nama' => 'Dinas Komunikasi dan Informatika', 'website' => 'https://diskominfo.bengkulukota.go.id'],
    ['nama' => 'Dinas Koperasi dan Usaha Kecil dan Menengah', 'website' => 'https://diskopumkm.bengkulukota.go.id'],
    ['nama' => 'Dinas Lingkungan Hidup', 'website' => 'https://dlh.bengkulukota.go.id'],
    ['nama' => 'Dinas Pekerjaan Umum dan Penataan Ruang', 'website' => 'https://dispuppr.bengkulukota.go.id'],
    ['nama' => 'Dinas Pemadam Kebakaran dan Penyelamatan', 'website' => 'https://damkar.bengkulukota.go.id'],
    ['nama' => 'Dinas Pemberdayaan Perempuan, Perlindungan Anak, Pengendalian Penduduk dan Keluarga Berencana', 'website' => 'https://dp3ap2kb.bengkulukota.go.id'],
    ['nama' => 'Dinas Pemuda dan Olahraga', 'website' => 'https://dispora.bengkulukota.go.id'],
    ['nama' => 'Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu', 'website' => 'https://dpmptsp.bengkulukota.go.id'],
    ['nama' => 'Dinas Pendidikan dan Kebudayaan', 'website' => 'https://disdikbud.bengkulukota.go.id'],
    ['nama' => 'Dinas Perdagangan dan Perindustrian', 'website' => 'https://disperindag.bengkulukota.go.id'],
    ['nama' => 'Dinas Perhubungan', 'website' => 'https://dishub.bengkulukota.go.id'],
    ['nama' => 'Dinas Perikanan', 'website' => 'https://dislutkan.bengkulukota.go.id'],
    ['nama' => 'Dinas Perumahan dan Kawasan Permukiman dan Pertanahan', 'website' => 'https://disperkim.bengkulukota.go.id'],
    ['nama' => 'Dinas Sosial', 'website' => 'https://dinsos.bengkulukota.go.id'],
    ['nama' => 'Dinas Statistik', 'website' => 'https://statistik.bengkulukota.go.id'],
    ['nama' => 'Inspektorat Daerah', 'website' => 'https://inspektorat.bengkulukota.go.id'],
    ['nama' => 'Satuan Polisi Pamong Praja', 'website' => 'https://satpolpp.bengkulukota.go.id'],
    ['nama' => 'Sekretariat Daerah', 'website' => 'https://setda.bengkulukota.go.id'],
    ['nama' => 'Sekretariat Dewan Perwakilan Rakyat Daerah', 'website' => 'https://setdprd.bengkulukota.go.id'],
    ['nama' => 'Rumah Sakit Umum Daerah Kota Bengkulu', 'website' => 'https://rsud.bengkulukota.go.id'],
    ['nama' => 'PPID Utama Kota Bengkulu', 'website' => 'https://ppid.bengkulukota.go.id'],
];

echo "Starting OPD sync...\n";

DB::beginTransaction();
try {
    $defaultDimensi = Dimensi::firstOrCreate(
        ['nama' => 'Umum'],
        ['deskripsi' => 'Dimensi default untuk OPD yang diimpor']
    );

    $names = [];
    foreach ($list as $row) {
        $names[] = $row['nama'];
        $opd = Opd::updateOrCreate(
            ['nama_opd' => $row['nama']],
            ['website' => $row['website'], 'dimensi_id' => $defaultDimensi->id]
        );
        echo "Upsert OPD: {$opd->nama_opd} (id={$opd->id})\n";
    }

    // Delete OPD not in the list
    $deleted = Opd::whereNotIn('nama_opd', $names)->get();
    $delCount = $deleted->count();
    if ($delCount > 0) {
        foreach ($deleted as $d) {
            echo "Deleting OPD: {$d->nama_opd} (id={$d->id})\n";
            $d->delete();
        }
    }

    DB::commit();
    echo "OPD sync complete. Upserted: " . count($list) . ", Deleted: {$delCount}\n";
} catch (\Throwable $e) {
    DB::rollBack();
    echo "Error during OPD sync: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}

return 0;
