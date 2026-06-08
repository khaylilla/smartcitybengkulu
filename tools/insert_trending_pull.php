<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Berita;

$trend = [
    'title' => 'TEST TRENDING PULL - Simulasi',
    'excerpt' => 'Ini adalah simulasi penarikan konten trending ke redaksi.',
    'thumbnail' => 'https://via.placeholder.com/800x400.png?text=Trending',
    'img' => 'https://via.placeholder.com/800x400.png?text=Trending',
    'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
    'source' => 'Simulated Channel',
    'type' => 'youtube'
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
