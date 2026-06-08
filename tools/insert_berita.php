<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Berita;
use Illuminate\Support\Facades\Storage;

// Sample data derived from the provided screenshot
$data = [
    'title' => 'berita',
    'category' => 'Sosial',
    'excerpt' => 'adnjhfuijskmkm',
    'author' => 'RBTV',
    'date' => '2026-04-25',
    'url' => 'https://github.com/',
    'status' => 'published',
];

// Try to attach an existing public image as media if available
$sourceImage = public_path('images/hero-banner.png');
if (file_exists($sourceImage)) {
    $dest = 'berita/' . uniqid() . '-' . basename($sourceImage);
    Storage::disk('public')->put($dest, file_get_contents($sourceImage));
    $data['img'] = Storage::url($dest);
} else {
    // fallback to placeholder image URL
    $data['img'] = 'https://via.placeholder.com/800x400.png?text=Berita';
}

try {
    $b = Berita::create($data);
    echo "Created Berita id={$b->id}\n";
    echo "Title: {$b->title}\n";
    echo "Image: {$b->img}\n";
} catch (Throwable $e) {
    echo "Error inserting berita: " . $e->getMessage() . "\n";
}
