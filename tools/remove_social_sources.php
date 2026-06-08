<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\MediaSource;

$platforms = ['TikTok', 'Instagram', 'Facebook'];

$deleted = 0;
foreach ($platforms as $p) {
    $count = MediaSource::where('platform', $p)->delete();
    $deleted += $count;
}

echo "Deleted {$deleted} media_source rows for platforms: " . implode(', ', $platforms) . "\n";