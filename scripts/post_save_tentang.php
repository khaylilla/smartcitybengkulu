<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;

$payload = [
    'deskripsi' => 'Deskripsi test via script.',
    'visi' => 'Visi test via script.',
    'misi' => [
        'Misi pertama (script)',
        'Misi kedua (script)'
    ],
    'nilai_utama' => [
        ['judul' => 'Integritas', 'deskripsi' => 'Menjunjung tinggi integritas publik.'],
        ['judul' => 'Inovasi', 'deskripsi' => 'Mendorong inovasi layanan publik.']
    ],
    'programs' => [
        ['nama' => 'Program A (baru)', 'kategori' => 'baru'],
        ['nama' => 'Program B (lanjutan)', 'kategori' => 'lanjutan']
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
