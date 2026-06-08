<?php
// usage: php tools/import_docx_to_db.php path/to/file.docx
// Simple .docx table importer. Maps first table to OPD and second table to LAYANAN if present.

require __DIR__ . '/../vendor/autoload.php';

// bootstrap Laravel so we can use models
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Opd;
use App\Models\Layanan;
use App\Models\Dimensi;
use Illuminate\Support\Facades\DB;

if ($argc < 2) {
    echo "Usage: php tools/import_docx_to_db.php path/to/file.docx\n";
    exit(1);
}

$path = $argv[1];
if (!file_exists($path)) {
    echo "File not found: $path\n";
    exit(1);
}

$zip = new ZipArchive();
if ($zip->open($path) !== true) {
    echo "Unable to open docx file as zip: $path\n";
    exit(1);
}

$xml = $zip->getFromName('word/document.xml');
if ($xml === false) {
    echo "document.xml not found inside docx\n";
    exit(1);
}

// very small DOM parser for tables
libxml_use_internal_errors(true);
$dom = new DOMDocument();
$dom->loadXML($xml);
$xpath = new DOMXPath($dom);
$xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');

$tbls = $xpath->query('//w:tbl');
if ($tbls->length === 0) {
    echo "No tables found in document.xml\n";
    exit(0);
}

function tableToArray(DOMXPath $xpath, DOMElement $tbl) {
    $rows = [];
    $rNodes = $xpath->query('.//w:tr', $tbl);
    foreach ($rNodes as $r) {
        $cells = $xpath->query('.//w:tc', $r);
        $row = [];
        foreach ($cells as $c) {
            $texts = $xpath->query('.//w:t', $c);
            $txt = [];
            foreach ($texts as $t) $txt[] = $t->nodeValue;
            $row[] = trim(implode('', $txt));
        }
        // skip empty rows
        $has = false; foreach ($row as $v) { if (strlen(trim($v))>0) { $has=true; break; } }
        if ($has) $rows[] = $row;
    }
    return $rows;
}

// We'll process first table as OPD if header indicates, and another table as LAYANAN.
$processed = 0;
DB::beginTransaction();
try {
    for ($i = 0; $i < $tbls->length; $i++) {
        $tbl = $tbls->item($i);
        $rows = tableToArray($xpath, $tbl);
        if (count($rows) < 1) continue;
        // header row
        $headers = array_map(function($h){ return strtolower(trim(preg_replace('/[^a-z0-9 ]/i','',$h))); }, $rows[0]);
        $dataRows = array_slice($rows, 1);

        // heuristics: if headers contain 'nama opd' or 'opd' -> OPD table
        $hstr = implode('|', $headers);
        if (stripos($hstr, 'opd') !== false || stripos($hstr, 'nama opd') !== false) {
            echo "Importing OPD table (rows: " . count($dataRows) . ")\n";
                foreach ($dataRows as $r) {
                $rowAssoc = [];
                foreach ($headers as $k => $col) {
                    $rowAssoc[$col] = isset($r[$k]) ? $r[$k] : null;
                }
                // map columns: nama_opd, dimensi, website
                $nama_opd = $rowAssoc['nama opd'] ?? $rowAssoc['nama_opd'] ?? $rowAssoc['nama'] ?? null;
                $dimensiName = $rowAssoc['dimensi'] ?? $rowAssoc['kategori'] ?? ($rowAssoc['nama dimensi'] ?? null);
                $website = $rowAssoc['website'] ?? $rowAssoc['link'] ?? null;
                // fallback: some tables include a leading index column. If nama_opd empty, try shifting by one.
                if (empty($nama_opd) && isset($r[1]) && strlen(trim($r[1]))>0) {
                    $nama_opd = trim($r[1]);
                    if (isset($r[2]) && strlen(trim($r[2]))>0) $website = trim($r[2]);
                }
                if (!$nama_opd) {
                    echo "Skipping OPD row missing nama: " . json_encode($r) . "\n";
                    continue;
                }

                // ensure dimensi exists
                $dimensi = null;
                if ($dimensiName) {
                    $dimensi = Dimensi::firstOrCreate(['nama' => $dimensiName], ['deskripsi' => '', 'status' => 'aktif']);
                } else {
                    $dimensi = Dimensi::first();
                    if (!$dimensi) $dimensi = Dimensi::create(['nama' => 'Umum', 'deskripsi' => '', 'status' => 'aktif']);
                }

                $opd = Opd::firstOrCreate([
                    'nama_opd' => $nama_opd,
                    'dimensi_id' => $dimensi->id
                ], [
                    'website' => $website
                ]);
                echo "Upsert OPD: {$opd->nama_opd} (id={$opd->id})\n";
            }
            $processed++;
            continue;
        }

        // heuristics for layanan: header contains 'nama layanan' or 'url' or 'deskripsi'
        if (stripos($hstr, 'layanan') !== false || stripos($hstr, 'url') !== false || stripos($hstr, 'deskripsi') !== false) {
            echo "Importing LAYANAN table (rows: " . count($dataRows) . ")\n";
            foreach ($dataRows as $r) {
                $rowAssoc = [];
                foreach ($headers as $k => $col) {
                    $rowAssoc[$col] = isset($r[$k]) ? $r[$k] : null;
                }
                $nama = $rowAssoc['nama layanan'] ?? $rowAssoc['nama_layanan'] ?? $rowAssoc['nama'] ?? null;
                $deskripsi = $rowAssoc['deskripsi'] ?? $rowAssoc['keterangan'] ?? null;
                $dimensiName = $rowAssoc['dimensi'] ?? $rowAssoc['kategori'] ?? null;
                $opdName = $rowAssoc['opd'] ?? $rowAssoc['organisasi'] ?? null;
                $url = $rowAssoc['url'] ?? $rowAssoc['tautan'] ?? null;
                $img = $rowAssoc['img'] ?? $rowAssoc['image'] ?? $rowAssoc['gambar'] ?? null;
                $status = $rowAssoc['status'] ?? 'aktif';

                    // fallback for tables with leading index column
                    if (empty($nama) && isset($r[1]) && strlen(trim($r[1]))>0) {
                        // try to infer columns: [no, nama, deskripsi, dimensi, opd, url, img]
                        $nama = $r[1] ?? $nama;
                        if (empty($deskripsi) && isset($r[2])) $deskripsi = $r[2];
                        if (empty($dimensiName) && isset($r[3])) $dimensiName = $r[3];
                        if (empty($opdName) && isset($r[4])) $opdName = $r[4];
                        if (empty($url) && isset($r[5])) $url = $r[5];
                        if (empty($img) && isset($r[6])) $img = $r[6];
                    }

                if (!$nama) { echo "Skipping layanan missing nama: " . json_encode($r) . "\n"; continue; }

                // ensure dimensi & opd
                $dimensi = null;
                if ($dimensiName) {
                    $dimensi = Dimensi::firstOrCreate(['nama' => $dimensiName], ['deskripsi' => '', 'status' => 'aktif']);
                }
                $opd = null;
                if ($opdName) {
                    // try to find OPD by name; if not exists, create and link to dimensi if available
                    if ($dimensi) {
                        $opd = Opd::firstOrCreate(['nama_opd' => $opdName, 'dimensi_id' => $dimensi->id], ['website' => null]);
                    } else {
                        $opd = Opd::firstOrCreate(['nama_opd' => $opdName], ['website' => null, 'dimensi_id' => (Dimensi::first()->id ?? null)]);
                    }
                }

                $data = [
                    'nama' => $nama,
                    'deskripsi' => $deskripsi ?: '',
                    'url' => $url ?: '',
                    'status' => $status,
                    'ikon' => $rowAssoc['ikon'] ?? null,
                ];
                if ($dimensi) { $data['dimensi_id'] = $dimensi->id; $data['dimensi'] = $dimensi->nama; }
                if ($opd) { $data['opd_id'] = $opd->id; $data['opd'] = $opd->nama_opd; }
                if ($img) { $data['img'] = $img; }

                $layanan = Layanan::firstOrCreate(['nama' => $nama], $data);
                echo "Upsert Layanan: {$layanan->nama} (id={$layanan->id})\n";
            }
            $processed++;
            continue;
        }

        echo "Skipping table #{$i} (headers: {$hstr})\n";
    }

    DB::commit();
    echo "Import complete. Tables processed: {$processed}\n";
} catch (Exception $e) {
    DB::rollBack();
    echo "Error during import: " . $e->getMessage() . "\n";
}

exit(0);
