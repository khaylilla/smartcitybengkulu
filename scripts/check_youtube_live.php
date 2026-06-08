<?php
// Quick bootstrap script to resolve YouTube channel IDs from MediaSource identifiers
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\MediaSource;
use App\Services\SocialFetchers\YouTubeFetcher;

echo "Resolving YouTube identifiers from MediaSource (platform = youtube)\n";

try {
    $youtube = app(YouTubeFetcher::class);
    $items = MediaSource::where('platform', 'youtube')->get();
    if ($items->isEmpty()) {
        echo "No MediaSource rows with platform 'youtube' found.\n";
        exit(0);
    }
    foreach ($items as $m) {
        $ident = $m->identifier;
        echo "identifier: {$ident} -> ";
        try {
            $chan = $youtube->resolveChannelId($ident);
            if ($chan) echo "channelId: {$chan}\n";
            else echo "UNRESOLVED\n";
        } catch (\Exception $e) {
            echo "ERROR: " . $e->getMessage() . "\n";
        }
    }
} catch (\Throwable $t) {
    echo "Bootstrap or execution failed: " . $t->getMessage() . "\n";
    echo "Trace:\n" . $t->getTraceAsString() . "\n";
    exit(1);
}
