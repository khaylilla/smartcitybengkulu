<?php

// Import layanan from a hard-coded array into the `layanans` table.
// Usage: php tools/import_layanans.php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Layanan;
use App\Models\Opd;
use App\Models\Dimensi;
use Illuminate\Support\Facades\DB;

$layanan = [
    ['nama' => 'E-Kinerja', 'deskripsi' => 'Sistem informasi pengelolaan kinerja ASN Pemerintah Kota Bengkulu.', 'dimensi' => 'Smart Governance', 'opd' => 'BKPSDM Kota Bengkulu', 'url' => 'https://bkpsdm.bengkulukota.go.id/e-kinerja', 'img' => 'layanan/e-kinerja.png', 'status' => 'active'],
    ['nama' => 'E-Absen', 'deskripsi' => 'Layanan absensi pegawai secara elektronik.', 'dimensi' => 'Smart Governance', 'opd' => 'BKPSDM Kota Bengkulu', 'url' => 'https://bkpsdm.bengkulukota.go.id/e-absen', 'img' => 'layanan/e-absen.png', 'status' => 'active'],
    ['nama' => 'SIMPEG', 'deskripsi' => 'Sistem Informasi Manajemen Kepegawaian terpadu.', 'dimensi' => 'Smart Governance', 'opd' => 'BKPSDM Kota Bengkulu', 'url' => 'https://bkpsdm.bengkulukota.go.id/simpeg', 'img' => 'layanan/simpeg.png', 'status' => 'active'],
    ['nama' => 'SEPIA', 'deskripsi' => 'Sistem Elektronik Penilaian Indikator Aparatur.', 'dimensi' => 'Smart Governance', 'opd' => 'BKPSDM Kota Bengkulu', 'url' => 'https://bkpsdm.bengkulukota.go.id/sepia', 'img' => 'layanan/sepia.png', 'status' => 'active'],
    ['nama' => 'SIYANTI', 'deskripsi' => 'Sistem Informasi Pelayanan Terintegrasi ASN.', 'dimensi' => 'Smart Governance', 'opd' => 'BKPSDM Kota Bengkulu', 'url' => 'https://bkpsdm.bengkulukota.go.id/siyanti', 'img' => 'layanan/siyanti.png', 'status' => 'active'],
    ['nama' => 'SIPUKEK', 'deskripsi' => 'Sistem Informasi Pelayanan Umum dan Kepegawaian.', 'dimensi' => 'Smart Governance', 'opd' => 'Sekretariat Daerah', 'url' => 'https://setda.bengkulukota.go.id/sipukek', 'img' => 'layanan/sipukek.png', 'status' => 'active'],
    ['nama' => 'LPSE', 'deskripsi' => 'Layanan Pengadaan Secara Elektronik Kota Bengkulu.', 'dimensi' => 'Smart Governance', 'opd' => 'LPSE Kota Bengkulu', 'url' => 'https://lpse.bengkulukota.go.id', 'img' => 'layanan/lpse.png', 'status' => 'active'],
    ['nama' => 'PPID', 'deskripsi' => 'Pejabat Pengelola Informasi dan Dokumentasi.', 'dimensi' => 'Smart Governance', 'opd' => 'Dinas Komunikasi dan Informatika', 'url' => 'https://ppid.bengkulukota.go.id', 'img' => 'layanan/ppid.png', 'status' => 'active'],
    ['nama' => 'JDIH', 'deskripsi' => 'Jaringan Dokumentasi dan Informasi Hukum.', 'dimensi' => 'Smart Governance', 'opd' => 'Bagian Hukum Setda', 'url' => 'https://jdih.bengkulukota.go.id', 'img' => 'layanan/jdih.png', 'status' => 'active'],
    ['nama' => 'CSIRT', 'deskripsi' => 'Computer Security Incident Response Team Kota Bengkulu.', 'dimensi' => 'Smart Governance', 'opd' => 'Dinas Komunikasi dan Informatika', 'url' => 'https://csirt.bengkulukota.go.id', 'img' => 'layanan/csirt.png', 'status' => 'active'],
    ['nama' => 'PSE', 'deskripsi' => 'Layanan Pendaftaran Penyelenggara Sistem Elektronik.', 'dimensi' => 'Smart Governance', 'opd' => 'Dinas Komunikasi dan Informatika', 'url' => 'https://diskominfo.bengkulukota.go.id/pse', 'img' => 'layanan/pse.png', 'status' => 'active'],
    ['nama' => 'IPKD', 'deskripsi' => 'Pengukuran Indeks Pengelolaan Keuangan Daerah.', 'dimensi' => 'Smart Governance', 'opd' => 'BPKAD Kota Bengkulu', 'url' => 'https://ipkd.bengkulukota.go.id/', 'img' => 'layanan/ipkd.png', 'status' => 'active'],
    ['nama' => 'TEMPOYAK', 'deskripsi' => 'Sistem pemantauan tindak lanjut hasil pemeriksaan.', 'dimensi' => 'Smart Governance', 'opd' => 'Inspektorat Kota Bengkulu', 'url' => 'https://tempoyak.bengkulukota.go.id/', 'img' => 'layanan/tempoyak.png', 'status' => 'active'],
    ['nama' => 'Satu Data Bengkulu', 'deskripsi' => 'Portal integrasi data sektoral Kota Bengkulu.', 'dimensi' => 'Smart Governance', 'opd' => 'Diskominfo Kota Bengkulu', 'url' => 'https://data.bengkulukota.go.id/', 'img' => 'layanan/satudata.png', 'status' => 'active'],
    ['nama' => 'SIBER PRO', 'deskripsi' => 'Sistem Informasi Berita Pemerintah Kota Bengkulu.', 'dimensi' => 'Smart Governance', 'opd' => 'Diskominfo Kota Bengkulu', 'url' => 'https://diskominfo.bengkulukota.go.id/siberpro', 'img' => 'layanan/siberpro.png', 'status' => 'active'],
    ['nama' => 'Ben-Connect', 'deskripsi' => 'Aplikasi konektivitas layanan masyarakat.', 'dimensi' => 'Smart Governance', 'opd' => 'Diskominfo Kota Bengkulu', 'url' => 'https://benconnect.bengkulukota.go.id/', 'img' => 'layanan/benconnect.png', 'status' => 'active'],
    ['nama' => 'E-Katalog Lokal', 'deskripsi' => 'Katalog elektronik pengadaan barang dan jasa lokal.', 'dimensi' => 'Smart Governance', 'opd' => 'Bagian PBJ Setda Kota Bengkulu', 'url' => 'https://ekatalog.bengkulukota.go.id/', 'img' => 'layanan/ekatalog.png', 'status' => 'active'],
    ['nama' => 'Cloud Storage', 'deskripsi' => 'Layanan penyimpanan file berbasis awan.', 'dimensi' => 'Smart Governance', 'opd' => 'Diskominfo Kota Bengkulu', 'url' => 'https://kominfo.bengkulukota.go.id/layanan-cloud-storage/', 'img' => 'layanan/cloud.png', 'status' => 'active'],
    ['nama' => 'Email Pribadi (ASN)', 'deskripsi' => 'Layanan pembuatan email resmi pemerintahan.', 'dimensi' => 'Smart Governance', 'opd' => 'Diskominfo Kota Bengkulu', 'url' => 'https://kominfo.bengkulukota.go.id/email-pribadi/', 'img' => 'layanan/email.png', 'status' => 'active'],
    ['nama' => 'Hosting Gratis', 'deskripsi' => 'Layanan penyediaan hosting website instansi.', 'dimensi' => 'Smart Governance', 'opd' => 'Diskominfo Kota Bengkulu', 'url' => 'https://kominfo.bengkulukota.go.id/hosting/', 'img' => 'layanan/hosting.png', 'status' => 'active'],
    ['nama' => 'Pembuatan Email', 'deskripsi' => 'Layanan administrasi pembuatan email dinas.', 'dimensi' => 'Smart Governance', 'opd' => 'Diskominfo Kota Bengkulu', 'url' => 'https://kominfo.bengkulukota.go.id/pembuatan-email/', 'img' => 'layanan/create-email.png', 'status' => 'active'],
    ['nama' => 'Permintaan Rekaman CCTV', 'deskripsi' => 'Prosedur permintaan data rekaman CCTV area publik.', 'dimensi' => 'Smart Governance', 'opd' => 'Diskominfo Kota Bengkulu', 'url' => 'https://kominfo.bengkulukota.go.id/permohonan-layanan-cctv/', 'img' => 'layanan/cctv.png', 'status' => 'active'],
    ['nama' => 'Pembuatan Aplikasi & Web', 'deskripsi' => 'Layanan pendampingan pembuatan sistem informasi.', 'dimensi' => 'Smart Governance', 'opd' => 'Diskominfo Kota Bengkulu', 'url' => 'https://kominfo.bengkulukota.go.id/pembuatan-website-aplikasi/', 'img' => 'layanan/web-dev.png', 'status' => 'active'],
    ['nama' => 'Permohonan TTE', 'deskripsi' => 'Layanan pengajuan Tanda Tangan Elektronik.', 'dimensi' => 'Smart Governance', 'opd' => 'Diskominfo Kota Bengkulu', 'url' => 'https://kominfo.bengkulukota.go.id/permohonan-tte/', 'img' => 'layanan/tte.png', 'status' => 'active'],
    ['nama' => 'Sub Domain Baru', 'deskripsi' => 'Pengajuan nama sub domain resmi bengkulukota.go.id.', 'dimensi' => 'Smart Governance', 'opd' => 'Diskominfo Kota Bengkulu', 'url' => 'https://kominfo.bengkulukota.go.id/sub-domain-baru/', 'img' => 'layanan/subdomain.png', 'status' => 'active'],
    ['nama' => 'Kemitraan Media', 'deskripsi' => 'Layanan pendaftaran kemitraan media massa.', 'dimensi' => 'Smart Governance', 'opd' => 'Diskominfo Kota Bengkulu', 'url' => 'https://kominfo.bengkulukota.go.id/layanan-kemitraan-media-massa/', 'img' => 'layanan/media.png', 'status' => 'active'],

    ['nama' => 'E-Pariwisata', 'deskripsi' => 'Portal promosi pariwisata digital Kota Bengkulu.', 'dimensi' => 'Smart Branding', 'opd' => 'Dinas Pariwisata Kota Bengkulu', 'url' => 'https://pariwisata.bengkulukota.go.id', 'img' => 'layanan/pariwisata.png', 'status' => 'active'],
    ['nama' => 'Agenda dan Event', 'deskripsi' => 'Informasi kalender kegiatan dan event tahunan.', 'dimensi' => 'Smart Branding', 'opd' => 'Pemerintah Kota Bengkulu', 'url' => 'https://agenda.bengkulukota.go.id/', 'img' => 'layanan/agenda.png', 'status' => 'active'],
    ['nama' => 'Website Diskominfo', 'deskripsi' => 'Portal informasi utama Dinas Kominfo.', 'dimensi' => 'Smart Branding', 'opd' => 'Diskominfo Kota Bengkulu', 'url' => 'https://diskominfo.bengkulukota.go.id', 'img' => 'layanan/web-kominfo.png', 'status' => 'active'],
    ['nama' => 'JDIH Kota Bengkulu', 'deskripsi' => 'Pusat dokumentasi produk hukum daerah.', 'dimensi' => 'Smart Branding', 'opd' => 'Bagian Hukum Setda', 'url' => 'https://jdih.bengkulukota.go.id', 'img' => 'layanan/jdih-branding.png', 'status' => 'active'],
    ['nama' => 'Profil Kota Bengkulu', 'deskripsi' => 'Informasi profil geografis dan sejarah kota.', 'dimensi' => 'Smart Branding', 'opd' => 'Pemerintah Kota Bengkulu', 'url' => 'https://profil.bengkulukota.go.id/', 'img' => 'layanan/profil.png', 'status' => 'active'],
    ['nama' => 'SIPARTA', 'deskripsi' => 'Sistem Informasi Pariwisata Terintegrasi.', 'dimensi' => 'Smart Branding', 'opd' => 'Dinas Pariwisata', 'url' => 'https://pariwisata.bengkulukota.go.id/siparta', 'img' => 'layanan/siparta.png', 'status' => 'active'],
    ['nama' => 'INOVASI', 'deskripsi' => 'Etalase inovasi daerah Kota Bengkulu.', 'dimensi' => 'Smart Branding', 'opd' => 'Dinas Komunikasi dan Informatika', 'url' => 'https://inovasi.bengkulukota.go.id/', 'img' => 'layanan/inovasi.png', 'status' => 'active'],

    ['nama' => 'SI-PERIZINAN', 'deskripsi' => 'Sistem informasi pelayanan perizinan terpadu.', 'dimensi' => 'Smart Economy', 'opd' => 'DPMPTSP Kota Bengkulu', 'url' => 'https://dpmptsp.bengkulukota.go.id', 'img' => 'layanan/izin.png', 'status' => 'active'],
    ['nama' => 'e-SAMSAT', 'deskripsi' => 'Layanan pembayaran pajak kendaraan online.', 'dimensi' => 'Smart Economy', 'opd' => 'Bapenda Kota Bengkulu', 'url' => 'https://bapenda.bengkulukota.go.id', 'img' => 'layanan/samsat.png', 'status' => 'active'],
    ['nama' => 'SIBABE', 'deskripsi' => 'Sistem Informasi Pajak dan Retribusi Daerah.', 'dimensi' => 'Smart Economy', 'opd' => 'Bapenda Kota Bengkulu', 'url' => 'https://sibabe.bengkulukota.go.id/', 'img' => 'layanan/sibabe.png', 'status' => 'active'],
    ['nama' => 'PADEK', 'deskripsi' => 'Aplikasi Pajak Daerah Kota Bengkulu.', 'dimensi' => 'Smart Economy', 'opd' => 'Badan Pendapatan Daerah', 'url' => 'https://bapenda.bengkulukota.go.id/padek', 'img' => 'layanan/padek.png', 'status' => 'active'],
    ['nama' => 'SIGAHADA', 'deskripsi' => 'Sistem Informasi Harga Pangan Daerah.', 'dimensi' => 'Smart Economy', 'opd' => 'Dinas Perdagangan dan Perindustrian', 'url' => 'https://disperindag.bengkulukota.go.id/sigahada', 'img' => 'layanan/sigahada.png', 'status' => 'active'],

    ['nama' => 'SIM Puskesmas', 'deskripsi' => 'Sistem informasi manajemen pelayanan kesehatan.', 'dimensi' => 'Smart Living', 'opd' => 'Dinas Kesehatan Kota Bengkulu', 'url' => 'https://dinkes.bengkulukota.go.id', 'img' => 'layanan/puskesmas.png', 'status' => 'active'],
    ['nama' => 'Website RSHD', 'deskripsi' => 'Portal layanan RSUD Harapan dan Doa.', 'dimensi' => 'Smart Living', 'opd' => 'RSUD Kota Bengkulu', 'url' => 'https://linktr.ee/rsudkotabengkulu', 'img' => 'layanan/rshd.png', 'status' => 'active'],
    ['nama' => 'PPDB Online', 'deskripsi' => 'Pendaftaran Peserta Didik Baru secara online.', 'dimensi' => 'Smart Living', 'opd' => 'Disdikbud Kota Bengkulu', 'url' => 'https://bengkulu.spmb.id/', 'img' => 'layanan/ppdb.png', 'status' => 'active'],
    ['nama' => 'SRIKANDI', 'deskripsi' => 'Sistem Informasi Kearsipan Dinamis Terintegrasi.', 'dimensi' => 'Smart Living', 'opd' => 'Dinas Perpustakaan & Kearsipan', 'url' => 'https://srikandi.arsip.go.id', 'img' => 'layanan/srikandi.png', 'status' => 'active'],
    ['nama' => 'Sistem Informasi Kearsipan', 'deskripsi' => 'Layanan pengelolaan arsip digital.', 'dimensi' => 'Smart Living', 'opd' => 'Dinas Perpustakaan & Kearsipan', 'url' => 'https://disarpus.bengkulukota.go.id/', 'img' => 'layanan/arsip.png', 'status' => 'active'],
    ['nama' => 'NGEKIRONLINE', 'deskripsi' => 'Pendaftaran uji kir kendaraan secara online.', 'dimensi' => 'Smart Living', 'opd' => 'Dinas Perhubungan Kota Bengkulu', 'url' => 'http://ngekironline.co.id/pendaftaran', 'img' => 'layanan/kir.png', 'status' => 'active'],
    ['nama' => 'SLAWE', 'deskripsi' => 'Sistem Layanan Adminduk Warga Elektronik.', 'dimensi' => 'Smart Living', 'opd' => 'Dinas Kependudukan dan Pencatatan Sipil', 'url' => 'https://dukcapil.bengkulukota.go.id/slawe', 'img' => 'layanan/slawe.png', 'status' => 'active'],
    ['nama' => 'Apelkito', 'deskripsi' => 'Aplikasi Pelayanan Keluhan Masyarakat Kota.', 'dimensi' => 'Smart Living', 'opd' => 'Dinas Perumahan dan Permukiman', 'url' => 'https://perkim.bengkulukota.go.id/apelkito', 'img' => 'layanan/apelkito.png', 'status' => 'active'],

    ['nama' => 'E-Hibah Bansos', 'deskripsi' => 'Sistem pengajuan hibah dan bantuan sosial online.', 'dimensi' => 'Smart Society', 'opd' => 'Dinas Sosial Kota Bengkulu', 'url' => 'https://dinsos.bengkulukota.go.id', 'img' => 'layanan/bansos.png', 'status' => 'active'],
    ['nama' => 'DTKS', 'deskripsi' => 'Pengecekan Data Terpadu Kesejahteraan Sosial.', 'dimensi' => 'Smart Society', 'opd' => 'Dinas Sosial Kota Bengkulu', 'url' => 'https://dtks.kemensos.go.id', 'img' => 'layanan/dtks.png', 'status' => 'active'],
    ['nama' => 'Layanan Darurat 112', 'deskripsi' => 'Panggilan darurat terpadu bebas pulsa.', 'dimensi' => 'Smart Society', 'opd' => 'Dinas Komunikasi dan Informatika', 'url' => 'tel:112', 'img' => 'layanan/112.png', 'status' => 'active'],
    ['nama' => 'Silapkar', 'deskripsi' => 'Sistem Layanan Laporan Pemadam Kebakaran.', 'dimensi' => 'Smart Society', 'opd' => 'Dinas Pemadam Kebakaran', 'url' => 'https://silapkar.bengkulukota.go.id/main', 'img' => 'layanan/fire.png', 'status' => 'active'],

    ['nama' => 'Peta Rawan Bencana', 'deskripsi' => 'Informasi pemetaan wilayah rawan bencana alam.', 'dimensi' => 'Smart Environment', 'opd' => 'BPBD Kota Bengkulu', 'url' => 'https://bpbd.bengkulukota.go.id', 'img' => 'layanan/bencana.png', 'status' => 'active'],
    ['nama' => 'SIL', 'deskripsi' => 'Sistem Informasi Lingkungan Hidup daerah.', 'dimensi' => 'Smart Environment', 'opd' => 'DLH Kota Bengkulu', 'url' => 'https://dlh.bengkulukota.go.id', 'img' => 'layanan/lingkungan.png', 'status' => 'active'],
    ['nama' => 'Monitoring Kualitas Air', 'deskripsi' => 'Pemantauan berkala kondisi kualitas air.', 'dimensi' => 'Smart Environment', 'opd' => 'DLH Kota Bengkulu', 'url' => 'https://dlh.bengkulukota.go.id/monitoring', 'img' => 'layanan/water.png', 'status' => 'active'],
];

echo "Starting layanan import...\n";

DB::beginTransaction();
try {
    $inserted = 0;
    foreach ($layanan as $item) {
        // Ensure dimensi exists
        $dimensi = Dimensi::firstOrCreate(
            ['nama' => $item['dimensi']],
            ['deskripsi' => $item['dimensi'] . ' - diimpor']
        );

        // Ensure opd exists (try to find by exact name; create if missing)
        $opd = Opd::firstOrCreate(
            ['nama_opd' => $item['opd']],
            ['dimensi_id' => $dimensi->id, 'website' => null]
        );

        $attributes = [
            'nama' => $item['nama'],
        ];

        // Normalize status to match database enum values ('aktif'|'nonaktif')
        $rawStatus = strtolower($item['status'] ?? 'inactive');
        if (in_array($rawStatus, ['active', 'aktif', '1', 'true'], true)) {
            $status = 'aktif';
        } else {
            $status = 'nonaktif';
        }

        $values = [
            'deskripsi' => $item['deskripsi'] ?? null,
            'dimensi_id' => $dimensi->id,
            'opd_id' => $opd->id,
            'dimensi' => $dimensi->nama,
            'opd' => $opd->nama_opd,
            'url' => $item['url'] ?? null,
            'img' => $item['img'] ?? null,
            'status' => $status,
            'views' => 0,
        ];

        $lay = Layanan::updateOrCreate($attributes, $values);
        echo "Upsert Layanan: {$lay->nama} (id={$lay->id})\n";
        $inserted++;
    }

    DB::commit();
    echo "Layanan import complete. Inserted/Updated: {$inserted}\n";
} catch (\Throwable $e) {
    DB::rollBack();
    echo "Error during layanan import: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}

return 0;
