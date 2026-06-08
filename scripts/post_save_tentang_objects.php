<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;

$payload = [
    'deskripsi' => 'Deskripsi object test via script.',
    'visi' => 'Visi object test via script.',
    'misi' => [
        ['id' => null, 'isi' => 'Misi objek 1 (script)'],
        ['id' => null, 'isi' => 'Misi objek 2 (script)']
    ],
    'nilai_utama' => [
        (object)['id' => null, 'judul' => 'Kolaborasi', 'deskripsi' => 'Bekerja sama antar OPD.'],
    ],
    'programs' => [
        (object)['id' => null, 'nama' => 'Program C (baru)', 'kategori' => 'baru'],
    ]
];

$json = json_encode($payload);

$request = Request::create('/admin/tentang/save', 'POST', [], [], [], ['CONTENT_TYPE' => 'application/json'], $json);

$controller = new App\Http\Controllers\TentangController();
$resp = $controller->save($request);

if ($resp instanceof \Illuminate\Http\JsonResponse) {
    echo $resp->getContent() . PHP_EOL;
} else {
    echo "Unexpected response\n";
}
