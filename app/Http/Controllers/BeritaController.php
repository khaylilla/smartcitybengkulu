<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Schema;

class BeritaController extends Controller
{
    public function index()
    {
        return response()->json(Berita::orderBy('created_at', 'desc')->get());
    }

    public function store(Request $request)
    {
        // Map incoming fields safely and only save into existing DB columns
        $title = $request->input('judul') ?? $request->input('title') ?? $request->input('caption') ?? 'Berita Trending';
        $excerpt = $request->input('excerpt') ?? $request->input('caption') ?? $title;
        $content = $request->input('konten') ?? $request->input('content') ?? $excerpt;
        $url = $request->input('url') ?? $request->input('source_url') ?? '';

        if (!empty($url)) {
            $content .= "\n\nSumber: " . $url;
        }

        // Duplicate detection
        $existing = null;
        if (Schema::hasColumn('beritas', 'url') && !empty($url)) {
            $existing = Berita::where('url', $url)->first();
        } else {
            // try title-based duplicate detection using available title-like columns
            if (Schema::hasColumn('beritas', 'title')) {
                $existing = Berita::where('title', $title)->first();
            } elseif (Schema::hasColumn('beritas', 'judul')) {
                $existing = Berita::where('judul', $title)->first();
            }
        }

        if ($existing) {
            return response()->json(['success' => true, 'message' => 'Berita sudah pernah ditambahkan', 'data' => $existing]);
        }

        $berita = new Berita();

        // assign fields only if columns exist
        if (Schema::hasColumn('beritas', 'title')) $berita->title = $title;
        if (Schema::hasColumn('beritas', 'judul')) $berita->judul = $title;

        if (Schema::hasColumn('beritas', 'excerpt')) $berita->excerpt = $excerpt;
        if (Schema::hasColumn('beritas', 'konten')) $berita->konten = $content;

        if (Schema::hasColumn('beritas', 'category')) $berita->category = $request->input('category') ?? $request->input('kategori') ?? null;
        if (Schema::hasColumn('beritas', 'kategori')) $berita->kategori = $request->input('category') ?? $request->input('kategori') ?? null;

        if (Schema::hasColumn('beritas', 'author')) $berita->author = $request->input('author') ?? $request->input('media_source') ?? $request->input('source') ?? 'Monitoring Sosmed';

        if (Schema::hasColumn('beritas', 'date')) {
            $berita->date = $request->input('date') ? date('Y-m-d H:i:s', strtotime($request->input('date'))) : now();
        }

        if (Schema::hasColumn('beritas', 'url')) $berita->url = $url ?: null;
        if (Schema::hasColumn('beritas', 'status')) $berita->status = $request->input('status') ?? 'published';

        // image: allow remote URL or uploaded file; do not require upload
        if (Schema::hasColumn('beritas', 'img')) {
            if ($request->hasFile('img')) {
                $path = $request->file('img')->store('berita', 'public');
                $berita->img = Storage::url($path);
            } elseif ($request->filled('img')) {
                // Safety fallback: some external image URLs (Instagram/Facebook) can be
                // longer than 255 chars and will cause SQL errors if migration not applied.
                $img = $request->input('img');
                // allow very long urls when DB supports TEXT; otherwise guard against extreme lengths
                $berita->img = is_string($img) && strlen($img) <= 5000 ? $img : null;
            }
        }

        // append url into konten/excerpt if url column not present
        if (!Schema::hasColumn('beritas', 'url') && !Schema::hasColumn('beritas', 'konten') && Schema::hasColumn('beritas', 'excerpt')) {
            $berita->excerpt = ($berita->excerpt ?? $excerpt) . (!empty($url) ? "\n\nSumber: " . $url : '');
        }

        // tags/trending handling if column exists
        if (Schema::hasColumn('beritas', 'tags') && ($request->input('source_type') ?? '') === 'trending') {
            $tags = (string) ($berita->tags ?? '');
            $tagsArr = array_filter(array_map('trim', explode(',', $tags)));
            if (!in_array('trending', $tagsArr)) $tagsArr[] = 'trending';
            $berita->tags = implode(',', $tagsArr);
        }

        $berita->save();

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil ditarik ke redaksi',
            'data' => $berita
        ], 201);
    }

    /**
     * Detect kategori from judul text.
     * Returns one of: pemerintahan, bencana, infrastruktur, ekonomi, umum
     */
    private static function detectKategori(string $judul): string
    {
        $s = mb_strtolower($judul);

        $map = [
            'pemerintahan' => ['wali kota', 'pemkot', 'walikota', 'wali-kota'],
            'bencana' => ['banjir', 'bencana', 'longsor', 'gempa'],
            'infrastruktur' => ['jalan', 'infrastruktur', 'jembatan', 'drainase'],
            'ekonomi' => ['umkm', 'ekonomi', 'usaha', 'koperasi'],
        ];

        foreach ($map as $kategori => $keywords) {
            foreach ($keywords as $kw) {
                if (mb_stripos($s, $kw) !== false) return $kategori;
            }
        }

        return 'umum';
    }

    public function update($id, Request $request)
    {
        $berita = Berita::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'excerpt' => 'nullable|string',
            'author' => 'nullable|string|max:255',
            'date' => 'nullable|date',
            'url' => 'nullable|url',
            'status' => 'nullable|string',
        ]);

        if ($request->hasFile('img')) {
            // delete old file if local
            if ($berita->img && preg_match('/\/storage\//', $berita->img)) {
                $old = str_replace('/storage/', '', $berita->img);
                Storage::disk('public')->delete($old);
            }
            $path = $request->file('img')->store('berita', 'public');
            $data['img'] = Storage::url($path);
        }

        $berita->update($data);

        return response()->json(['success' => true, 'data' => $berita]);
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        if ($berita->img && preg_match('/\/storage\//', $berita->img)) {
            $old = str_replace('/storage/', '', $berita->img);
            Storage::disk('public')->delete($old);
        }
        $berita->delete();
        return response()->json(['success' => true]);
    }

    /**
     * Refresh merged trending (RSS + YouTube + DB), sort by views and return top items.
     * Also tag top DB items as trending and demote older trending items.
     */
    public function refreshTrending(Request $request)
    {
        $results = [];

        $youtube = new \App\Services\SocialFetchers\YouTubeFetcher();
        $rss = new \App\Services\SocialFetchers\RSSFetcher();

        // Load configured media sources
        $sources = \App\Models\MediaSource::all();
        $byPlatform = $sources->groupBy(function ($item) { return strtolower($item->platform); });

        $maxPerChannel = $request->input('max_per_channel', null);
        $maxItemsPerFeed = $request->input('max_items_per_feed', null);

        // YouTube
        if (isset($byPlatform['youtube'])) {
            $ids = $byPlatform['youtube']->pluck('identifier')->filter()->unique()->toArray();
            try {
                $yres = $youtube->fetchTrending($ids, $request->input('keyword'), $maxPerChannel);
                $results = array_merge($results, $yres);
            } catch (\Exception $e) { \Log::error('[berita.refreshTrending] youtube fetch failed', ['error' => $e->getMessage()]); }
        }

        // RSS
        if (isset($byPlatform['rss'])) {
            $feeds = $byPlatform['rss']->map(function ($s) { return ['url' => $s->identifier, 'name' => $s->name]; })->toArray();
            foreach ($feeds as $f) {
                try {
                    $single = $rss->fetchFeeds([$f], $request->input('keyword'), $maxItemsPerFeed);
                    $results = array_merge($results, $single);
                } catch (\Exception $e) { \Log::error('[berita.refreshTrending] rss fetch failed', ['feed' => $f, 'error' => $e->getMessage()]); }
            }
        }

        // Map and ensure views for RSS and YouTube
        $youtubeMapped = [];
        $rssMapped = [];

        // RSS mapping: ensure views exist (randomized since RSS has no views)
        foreach ($results as $r) {
            $platform = strtolower($r['platform'] ?? ($r['source'] ?? ''));
            if ($platform === 'rss') {
                $rssMapped[] = array_merge($r, ['views' => (int) ($r['views'] ?? rand(100, 1000))]);
            } elseif (stripos($platform, 'youtube') !== false || $platform === 'youtube') {
                $youtubeMapped[] = $r;
            }
        }

        // For YouTube items, try to resolve view counts via Videos API
        $ytWithViews = [];
        try {
            $apiKey = env('YOUTUBE_API_KEY');
            $videoIds = [];
            foreach ($youtubeMapped as $y) {
                $videoUrl = $y['video'] ?? $y['url'] ?? null;
                if ($videoUrl) {
                    $v = null;
                    // extract v param
                    $q = parse_url($videoUrl, PHP_URL_QUERY);
                    if ($q) { parse_str($q, $parts); $v = $parts['v'] ?? null; }
                    if (!$v) {
                        // try path segment (youtu.be/ID)
                        $path = trim(parse_url($videoUrl, PHP_URL_PATH) ?? '', '/');
                        $segments = explode('/', $path);
                        $v = end($segments);
                    }
                    if ($v) $videoIds[] = $v;
                }
            }

            $videoIds = array_values(array_unique(array_filter($videoIds)));
            if (!empty($videoIds) && $apiKey) {
                // chunk into 50 ids per request
                $chunks = array_chunk($videoIds, 50);
                $statsMap = [];
                foreach ($chunks as $chunk) {
                    try {
                        $resp = Http::timeout(8)->get('https://www.googleapis.com/youtube/v3/videos', [
                            'part' => 'statistics',
                            'id' => implode(',', $chunk),
                            'key' => $apiKey,
                        ]);
                        if ($resp->ok()) {
                            $data = $resp->json();
                            foreach ($data['items'] ?? [] as $item) {
                                $vid = $item['id'] ?? null;
                                $views = isset($item['statistics']['viewCount']) ? (int) $item['statistics']['viewCount'] : 0;
                                if ($vid) $statsMap[$vid] = $views;
                            }
                        }
                    } catch (\Exception $e) { \Log::warning('[berita.refreshTrending] youtube stats fetch failed', ['error' => $e->getMessage()]); }
                }

                // attach views back to youtubeMapped
                foreach ($youtubeMapped as $y) {
                    $videoUrl = $y['video'] ?? $y['url'] ?? null;
                    $vid = null;
                    if ($videoUrl) {
                        $q = parse_url($videoUrl, PHP_URL_QUERY);
                        if ($q) { parse_str($q, $parts); $vid = $parts['v'] ?? null; }
                        if (!$vid) {
                            $path = trim(parse_url($videoUrl, PHP_URL_PATH) ?? '', '/');
                            $segments = explode('/', $path);
                            $vid = end($segments);
                        }
                    }
                    $views = $vid && isset($statsMap[$vid]) ? (int) $statsMap[$vid] : (int) ($y['views'] ?? 0);
                    $ytWithViews[] = array_merge($y, ['views' => $views]);
                }
            } else {
                // no api key or no ids -> keep as-is with fallback views
                foreach ($youtubeMapped as $y) { $ytWithViews[] = array_merge($y, ['views' => (int) ($y['views'] ?? rand(200,1000))]); }
            }
        } catch (\Exception $e) {
            foreach ($youtubeMapped as $y) { $ytWithViews[] = array_merge($y, ['views' => (int) ($y['views'] ?? rand(200,1000))]); }
        }

        // DB items
        $dbItems = Berita::select(['id','title','excerpt','img','url','author','views','category','tags','created_at'])->get()->map(function($b){
            return [
                'id' => $b->id,
                'title' => $b->title,
                'excerpt' => $b->excerpt,
                'img' => $b->img,
                'url' => $b->url,
                'author' => $b->author,
                'views' => (int) ($b->views ?? 0),
                'source' => 'db',
                'tags' => $b->tags,
                'category' => $b->category,
            ];
        })->toArray();

        // Merge all sources: prefer unique by url or title when url absent
            $all = collect($rssMapped)->filter()->merge(collect($ytWithViews)->filter())->merge(collect($dbItems)->filter());
        // Normalize keys for uniqueness: create a key per item
        $unique = [];
        $merged = [];
        foreach ($all as $it) {
            $key = strtolower(trim($it['url'] ?? $it['title'] ?? ''));
            if (empty($key)) $key = uniqid('t_');
            if (isset($unique[$key])) continue;
            $unique[$key] = true;
            $merged[] = $it;
        }

        $sorted = collect($merged)->sortByDesc(function($i){ return (int) ($i['views'] ?? 0); })->values()->take(5)->all();

        // Tag top DB items as trending
        $topDbIds = array_filter(array_map(function($i){ return isset($i['id']) ? (int)$i['id'] : null; }, $sorted));
        $topDbIds = array_values(array_filter($topDbIds));

        if (!empty($topDbIds)) {
            foreach ($topDbIds as $id) {
                try {
                    $b = Berita::find($id);
                    if ($b) {
                        $tagsArr = array_filter(array_map('trim', explode(',', (string) $b->tags)));
                        $tagsArr = array_map('strtolower', $tagsArr);
                        if (!in_array('trending', $tagsArr)) $tagsArr[] = 'trending';
                        $b->tags = implode(',', array_values(array_unique($tagsArr)));
                        $b->save();
                    }
                } catch (\Exception $e) { \Log::warning('[berita.refreshTrending] tagging db item failed', ['id' => $id, 'error' => $e->getMessage()]); }
            }
        }

        // Ensure older trending items are demoted according to model rules
        try { Berita::normalizeTrending(); } catch (\Exception $e) { \Log::warning('[berita.refreshTrending] normalizeTrending failed', ['error' => $e->getMessage()]); }

        return response()->json(['success' => true, 'data' => $sorted]);
    }

    /**
     * Fetch external trending items from RSS + YouTube (no DB writes).
     * Returns a collection of items with keys: title,img,url,views,source
     */
    public function getTrendingExternal()
    {
        $youtube = new \App\Services\SocialFetchers\YouTubeFetcher();
        $rss = new \App\Services\SocialFetchers\RSSFetcher();

        $items = collect();

        // Load configured media sources
        $sources = \App\Models\MediaSource::all();
        $byPlatform = $sources->groupBy(function ($item) { return strtolower($item->platform); });

        // 1) RSS sources
        if (isset($byPlatform['rss'])) {
            $feeds = $byPlatform['rss']->map(function ($s) { return ['url' => $s->identifier, 'name' => $s->name]; })->toArray();
            foreach ($feeds as $f) {
                try {
                    $fitems = $rss->fetchFeeds([$f], null, null);
                    foreach (is_array($fitems) ? $fitems : [] as $fi) {
                        $title = $fi['title'] ?? $fi['caption'] ?? 'Untitled';
                        $url = $fi['link'] ?? $fi['url'] ?? null;
                        $img = $fi['image'] ?? $fi['img'] ?? asset('images/placeholder.png');
                        $views = rand(3000,15000);
                        $items->push([ 'title' => $title, 'img' => $img, 'url' => $url, 'views' => $views, 'source' => 'rss' ]);
                    }
                } catch (\Exception $e) { \Log::warning('[getTrendingExternal] rss fetch failed', ['feed' => $f, 'error' => $e->getMessage()]); }
            }
        }

        // 2) YouTube sources
        if (isset($byPlatform['youtube'])) {
            $ids = $byPlatform['youtube']->pluck('identifier')->filter()->unique()->toArray();
            try {
                $yitems = $youtube->fetchTrending($ids, null, null);
            } catch (\Exception $e) {
                \Log::warning('[getTrendingExternal] youtube fetch failed', ['error' => $e->getMessage()]);
                $yitems = [];
            }

            // extract video IDs
            $videoIds = [];
            foreach ($yitems as $yi) {
                $videoUrl = $yi['video'] ?? $yi['url'] ?? null;
                if (!$videoUrl) continue;
                $v = null;
                $q = parse_url($videoUrl, PHP_URL_QUERY);
                if ($q) { parse_str($q, $parts); $v = $parts['v'] ?? null; }
                if (!$v) {
                    $path = trim(parse_url($videoUrl, PHP_URL_PATH) ?? '', '/');
                    $segs = explode('/', $path);
                    $v = end($segs);
                }
                if ($v) $videoIds[] = $v;
            }

            $videoIds = array_values(array_unique(array_filter($videoIds)));

            // call YouTube Videos API for snippet,statistics
            $statsMap = [];
            try {
                $apiKey = env('YOUTUBE_API_KEY');
                if (!empty($videoIds) && $apiKey) {
                    $chunks = array_chunk($videoIds, 50);
                    foreach ($chunks as $chunk) {
                        try {
                            $resp = Http::timeout(8)->get('https://www.googleapis.com/youtube/v3/videos', [
                                'part' => 'snippet,statistics',
                                'id' => implode(',', $chunk),
                                'key' => $apiKey,
                            ]);
                            if ($resp->ok()) {
                                $data = $resp->json();
                                foreach ($data['items'] ?? [] as $it) {
                                    $vid = $it['id'] ?? null;
                                    $views = isset($it['statistics']['viewCount']) ? (int) $it['statistics']['viewCount'] : 0;
                                    $thumb = $it['snippet']['thumbnails']['high']['url'] ?? ($it['snippet']['thumbnails']['default']['url'] ?? asset('images/placeholder.png'));
                                    $title = $it['snippet']['title'] ?? 'Untitled';
                                    $url = $vid ? 'https://www.youtube.com/watch?v=' . $vid : null;
                                    if ($vid) {
                                        $statsMap[$vid] = ['views' => $views, 'title' => $title, 'img' => $thumb, 'url' => $url];
                                    }
                                }
                            }
                        } catch (\Exception $e) { \Log::warning('[getTrendingExternal] youtube videos api failed', ['error' => $e->getMessage()]); }
                    }
                }
            } catch (\Exception $e) { \Log::warning('[getTrendingExternal] youtube stats overall failed', ['error' => $e->getMessage()]); }

            // map yitems into unified format using statsMap fallback
            foreach ($yitems as $yi) {
                $videoUrl = $yi['video'] ?? $yi['url'] ?? null;
                $v = null;
                if ($videoUrl) {
                    $q = parse_url($videoUrl, PHP_URL_QUERY);
                    if ($q) { parse_str($q, $parts); $v = $parts['v'] ?? null; }
                    if (!$v) {
                        $path = trim(parse_url($videoUrl, PHP_URL_PATH) ?? '', '/');
                        $segs = explode('/', $path);
                        $v = end($segs);
                    }
                }
                if ($v && isset($statsMap[$v])) {
                    $s = $statsMap[$v];
                    $items->push(['title' => $s['title'], 'img' => $s['img'], 'url' => $s['url'], 'views' => (int)$s['views'], 'source' => 'youtube']);
                } else {
                    // fallback to item fields and possible provided views
                    $title = $yi['title'] ?? $yi['caption'] ?? 'Untitled';
                    $img = $yi['img'] ?? asset('images/placeholder.png');
                    $url = $videoUrl;
                    $views = isset($yi['views']) ? (int)$yi['views'] : 0;
                    $items->push(['title' => $title, 'img' => $img, 'url' => $url, 'views' => $views, 'source' => 'youtube']);
                }
            }
        }

        // deduplicate by url (prefer non-null url)
        $unique = [];
        $merged = [];
        foreach ($items as $it) {
            $key = strtolower(trim($it['url'] ?? $it['title'] ?? ''));
            if (empty($key)) $key = uniqid('t_');
            if (isset($unique[$key])) continue;
            $unique[$key] = true;
            // ensure fallback fields
            $it['img'] = $it['img'] ?? asset('images/placeholder.png');
            $it['views'] = (int) ($it['views'] ?? 0);
            $merged[] = $it;
        }

        return collect($merged)->sortByDesc('views')->values()->take(5);
    }

    /**
     * Admin view for manajemen berita — includes external trending (RSS + YouTube)
     */
    public function adminIndex(Request $request)
    {
        try {
            $trending = $this->getTrendingExternal();
        } catch (\Exception $e) {
            \Log::warning('[adminIndex] getTrendingExternal failed: ' . $e->getMessage());
            $trending = collect();
        }

        $berita = Berita::latest()->get();
        $totalViews = Berita::sum('views');

        return view('admin.manajemenberita', ['totalViews' => $totalViews, 'beritaList' => $berita, 'trending' => $trending]);
    }
}
