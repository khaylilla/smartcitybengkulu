<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Berita;

$trend = [
    'title' => 'Walikota Targetkan Warga Sebagai Peserta BPJS Kesehatan 96 Persen',
    'excerpt' => 'Walikota menargetkan 96% kepesertaan BPJS Kesehatan bagi warga.',
    'thumbnail' => 'https://via.placeholder.com/400x240.png?text=Media+Center',
    'img' => 'https://via.placeholder.com/800x400.png?text=Media+Center',
    'url' => 'https://mediacenter.bengkulukota.go.id/some-article',
    'source' => 'Media Center Kota Bengkulu',
    'type' => 'RSS'
];

$data = [
    'title' => $trend['title'],
    'category' => 'TRENDING NEWS',
    'excerpt' => $trend['excerpt'],
    'img' => $trend['img'],
    'author' => $trend['source'],
    'date' => date('Y-m-d'),
    'url' => $trend['url'],
    'status' => 'published',
    'tags' => 'TRENDING'
];

try {
    $b = Berita::create($data);
    echo "Created Berita id={$b->id}\n";
    echo "Title: {$b->title}\n";
    echo "Category: {$b->category}\n";
    echo "Tags: {$b->tags}\n";
    echo "Image: {$b->img}\n";
    echo "URL: {$b->url}\n";
} catch (Throwable $e) {
    echo "Error inserting berita: " . $e->getMessage() . "\n";
}
