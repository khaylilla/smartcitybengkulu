<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Berita;

class FixBeritaImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'berita:fix-images {--dry-run}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Download external berita images into local storage and update DB paths';

    public function handle()
    {
        $this->info('Starting berita:fix-images');
        $dry = $this->option('dry-run');

        // Use cursor to avoid memory spikes
        $bar = $this->output->createProgressBar(Berita::count());
        $bar->start();

        foreach (Berita::cursor() as $b) {
            $bar->advance();
            $img = $b->img;
            if (empty($img)) {
                continue;
            }

            // If already local (not beginning with http) skip
            if (!Str::startsWith($img, ['http://', 'https://'])) {
                // ensure path exists; if not, leave as-is
                continue;
            }

            // Use deterministic filename based on url hash to avoid duplicates
            $hash = md5($img);
            // try to determine extension from url
            $ext = pathinfo(parse_url($img, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION);
            $ext = strtolower($ext ?: 'jpg');
            if (!in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
                // fallback to jpg
                $ext = 'jpg';
            }

            $filename = 'berita/' . $hash . '.' . $ext;

            // If file already exists in storage, just update DB to point to it
            if (Storage::disk('public')->exists($filename)) {
                $this->line("Already downloaded: {$filename}");
                if (!$dry) {
                    $b->img = $filename;
                    $b->save();
                }
                continue;
            }

            // Attempt download
            try {
                $resp = Http::timeout(10)->get($img);
                if ($resp->successful()) {
                    $body = $resp->body();
                    if (!$dry) {
                        Storage::disk('public')->put($filename, $body);
                        $b->img = $filename;
                        $b->save();
                        $this->line("Saved: {$filename}");
                    } else {
                        $this->line("[dry] Would save: {$filename}");
                    }
                } else {
                    $this->error("Failed to download: {$img} (status {$resp->status()})");
                }
            } catch (\Exception $e) {
                $this->error("Error fetching {$img}: " . $e->getMessage());
                continue;
            }
        }

        $bar->finish();
        $this->info('\nDone.');
        return 0;
    }
}
