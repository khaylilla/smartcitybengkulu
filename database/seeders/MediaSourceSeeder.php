<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MediaSource;

class MediaSourceSeeder extends Seeder
{
    public function run()
    {
        // Example media sources (identifier should match social account username or domain)
        $items = [
            // RSS feeds provided
            ['platform' => 'RSS', 'identifier' => 'https://bengkulu.antaranews.com/rss/terkini.xml', 'name' => 'ANTARA Bengkulu', 'verified' => true],
            ['platform' => 'RSS', 'identifier' => 'https://rss.detik.com/index.php/news', 'name' => 'Detik News', 'verified' => true],
            ['platform' => 'RSS', 'identifier' => 'https://www.kompas.com/tag/bengkulu/rss', 'name' => 'Kompas Bengkulu', 'verified' => true],

            // YouTube placeholders (replace identifiers with actual channel IDs starting with 'UC')
            ['platform' => 'YouTube', 'identifier' => 'UC_REPLACE_TVRI_BENGKULU', 'name' => 'TVRI Bengkulu', 'verified' => false],
            ['platform' => 'YouTube', 'identifier' => 'UC_REPLACE_RRI_BENGKULU', 'name' => 'RRI Bengkulu', 'verified' => false],
            ['platform' => 'YouTube', 'identifier' => 'UC_REPLACE_CNNINDONESIA', 'name' => 'CNN Indonesia', 'verified' => false],
        ];

        foreach ($items as $i) {
            MediaSource::updateOrCreate(['platform' => $i['platform'], 'identifier' => $i['identifier']], $i);
        }
    }
}
