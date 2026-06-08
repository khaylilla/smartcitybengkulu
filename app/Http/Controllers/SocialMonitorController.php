<?php

namespace App\Http\Controllers;

use App\Models\TrendingItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SocialMonitorController extends Controller
{
    // in-memory store for last Facebook fetch debug info (non-persistent)
    private $fbDebugStore = [];

    // Alternate debug route: send param as 'id' instead of 'user_id'
    public function debugInstagramAlt($id)
    {
        $base = config('services.instagram.base_url');
        $host = config('services.instagram.host');
        $key = config('services.rapidapi.key');

        $endpoint = rtrim($base ?? '', '/') . '/feed';
        $params = ['id' => $id];
        $headersUsed = ['host' => $host ?? null, 'has_key' => !empty($key)];

        if (empty($base) || empty($host)) {
            return response()->json([
                'endpoint' => $endpoint,
                'params' => $params,
                'headers_used' => $headersUsed,
                'status' => null,
                'raw_body' => null,
                'decoded_json' => null,
            ], 400);
        }

        try {
            $resp = Http::withHeaders([
                'X-RapidAPI-Key' => $key,
                'X-RapidAPI-Host' => $host,
                'Accept' => 'application/json',
            ])->get($endpoint, $params);

            $status = $resp->status();
            $raw = $resp->body();
            $decoded = null;
            try { $decoded = $resp->json(); } catch (\Exception $e) { $decoded = null; }

            return response()->json([
                'endpoint' => $endpoint,
                'params' => $params,
                'headers_used' => $headersUsed,
                'status' => $status,
                'raw_body' => $raw,
                'decoded_json' => $decoded,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'endpoint' => $endpoint,
                'params' => $params,
                'headers_used' => $headersUsed,
                'status' => 500,
                'raw_body' => $e->getMessage(),
                'decoded_json' => null,
            ], 500);
        }
    }

    // Refresh trending items (mock implementation)
    public function refresh(Request $request)
    {
        // More robust: use YouTube API + RSS feeds (media_sources holds identifiers/feeds)
        TrendingItem::truncate();

        $results = [];

        // platform fetchers: only YouTube + RSS for live data
        $youtube = new \App\Services\SocialFetchers\YouTubeFetcher();
        $rss = new \App\Services\SocialFetchers\RSSFetcher();

        $mediaFilter = $request->input('media'); // optional name or identifier filter
        $keyword = $request->input('keyword'); // optional keyword filter

        // Load configured media sources
        $sources = \App\Models\MediaSource::all();

        if ($mediaFilter) {
            $filters = is_array($mediaFilter) ? $mediaFilter : [$mediaFilter];
            $sources = $sources->filter(function ($s) use ($filters) {
                foreach ($filters as $f) {
                    if (stripos($s->name ?? $s->identifier, $f) !== false) return true;
                }
                return false;
            });
        }

        $byPlatform = $sources->groupBy(function ($item) { return strtolower($item->platform); });

        // optional limits forwarded from frontend; null = no frontend-enforced limit
        $maxPerChannel = $request->input('max_per_channel', null);
        $maxItemsPerFeed = $request->input('max_items_per_feed', null);

        // YouTube: identifiers should be channel IDs or channel URLs stored in media_sources.identifier
        if (isset($byPlatform['youtube'])) {
            $ids = $byPlatform['youtube']->pluck('identifier')->filter()->unique()->toArray();
            \Log::info('[trending.refresh] youtube ids to fetch', ['ids' => $ids]);
            try {
                $yres = $youtube->fetchTrending($ids, $keyword, $maxPerChannel);
                $results = array_merge($results, $yres);
                \Log::info('[trending.refresh] youtube fetched', ['items' => count($yres)]);
            } catch (\Exception $e) { \Log::error('[trending.refresh] youtube fetch failed', ['error' => $e->getMessage()]); }
        }

        // RSS: identifier stored as feed URL
        if (isset($byPlatform['rss'])) {
            $feeds = $byPlatform['rss']->map(function ($s) { return ['url' => $s->identifier, 'name' => $s->name]; })->toArray();
            \Log::info('[trending.refresh] rss feeds to fetch', ['feeds' => $feeds]);
            foreach ($feeds as $f) {
                try {
                    $single = $rss->fetchFeeds([$f], $keyword, $maxItemsPerFeed);
                    $results = array_merge($results, $single);
                    \Log::info('[trending.refresh] rss feed fetched', ['feed' => $f, 'items' => count($single)]);
                } catch (\Exception $e) { \Log::error('[trending.refresh] rss feed failed', ['feed' => $f, 'error' => $e->getMessage()]); }
            }
        }

        // no fallback social platform mocks — rely on YouTube + RSS live data

        // Optional global keyword filter across all fetched items
        if ($keyword) {
            $results = array_filter($results, function ($r) use ($keyword) {
                return isset($r['caption']) && stripos($r['caption'], $keyword) !== false;
            });
        }

        // Final filter: only keep items that match configured media sources when applicable
        $allowed = $sources->groupBy(function ($item) { return strtolower($item->platform); });

        $saved = [];
        foreach ($results as $r) {
            $platform = strtolower($r['platform'] ?? '');
            $author = $r['author'] ?? null;
            $keep = false;

            if (isset($allowed[$platform])) {
                foreach ($allowed[$platform] as $ms) {
                    // match by identifier or name
                    if ($author && strtolower($ms->identifier) === strtolower($author)) { $keep = true; break; }
                    if ($author && strtolower($ms->name ?? '') === strtolower($author)) { $keep = true; break; }
                    // for RSS, identifier is feed url; allow keeping all RSS items when feed is selected
                    if ($platform === 'rss') { $keep = true; break; }
                }
            }

            if ($keep) {
                // map fields to support live storage
                $published = $r['published_at'] ?? null;
                try {
                    $publishedAt = $published ? Carbon::parse($published) : null;
                } catch (\Exception $e) {
                    $publishedAt = null;
                }

                $saved[] = TrendingItem::create([
                    'platform' => $r['platform'] ?? null,
                    'caption' => $r['caption'] ?? null,
                    'title' => $r['title'] ?? $r['caption'] ?? null,
                    'source' => $r['source'] ?? $r['platform'] ?? null,
                    'img' => $r['img'] ?? null,
                    'video' => $r['video'] ?? null,
                    'url' => $r['url'] ?? null,
                    'likes' => $r['likes'] ?? null,
                    'comments' => $r['comments'] ?? null,
                    'published_at' => $publishedAt,
                ]);
            }
        }

        return response()->json(['success' => true, 'data' => $saved]);
    }

    // Return live (non-persisted) results from configured YouTube channels and RSS feeds
    public function live(Request $request)
    {
        // New flow: fetch MediaSource records and build per-platform lists,
        // normalize items, dedupe, sort by views desc and return grouped + global response
        $keyword = $request->input('keyword', null);
        $maxPerChannel = $request->input('max_per_channel', null);
        $maxItemsPerFeed = $request->input('max_items_per_feed', null);

        $youtube = new \App\Services\SocialFetchers\YouTubeFetcher();
        $rss = new \App\Services\SocialFetchers\RSSFetcher();

        $sources = \App\Models\MediaSource::all();

        $byPlatform = $sources->groupBy(function ($item) { return strtolower($item->platform); });

        $platformResults = [
            'youtube' => [],
            'rss' => [],
            'instagram' => [],
            'facebook' => [],
        ];

        $debug_sources = [];

        // Helper closures
        // Use class helper normalizeLiveItem() instead of closure

        // Process YouTube per media source with logging
        if (isset($byPlatform['youtube']) && $byPlatform['youtube']->count() > 0) {
            foreach ($byPlatform['youtube'] as $ytSource) {
                $msId = $ytSource->id ?? null; $msName = $ytSource->name ?? null; $ident = $ytSource->identifier ?? null;
                try {
                    \Log::info('[LiveTrending] Fetch source start', ['media_source_id' => $msId, 'name' => $msName, 'platform' => $ytSource->platform, 'identifier' => $ident]);
                    // fetchTrending accepts array of channel ids; call per-source to get per-source logging
                    $yitems = $youtube->fetchTrending([$ident], $keyword, $maxPerChannel);
                    $rawCount = is_array($yitems) ? count($yitems) : 0;
                    $normalized = [];
                    $directItems = [];
                    $directDebug = [];
                    if (!empty($yitems)) {
                        foreach ($yitems as $it) {
                            $n = $this->normalizeLiveItem(is_object($it) ? (array)$it : (array)$it, $msId, $msName, 'YouTube', 'youtube');
                            if ($n) $normalized[] = $n;
                        }
                    }
                    // fallback: if no items from service fetcher, try direct YouTube Data API flow
                    if ($rawCount === 0) {
                        $apiKey = config('services.youtube.key') ?: env('YOUTUBE_API_KEY') ?: env('GOOGLE_YOUTUBE_API_KEY') ?: env('YOUTUBE_DATA_API_KEY');
                        $direct = $this->fetchYouTubeItemsDirect($ident, $apiKey, $maxPerChannel ?: 10);
                        $directItems = $direct['items'] ?? [];
                        $directDebug = $direct['debug'] ?? [];
                        foreach ($directItems as $it) {
                            $n = $this->normalizeLiveItem((array)$it, $msId, $msName, 'YouTube', 'youtube');
                            if ($n) $normalized[] = $n;
                        }
                        // merge debug details into debug_sources entry below
                    }
                    $normCount = count($normalized);
                    if ($rawCount === 0) {
                        \Log::warning('[LiveTrending] Fetch source empty', ['media_source_id' => $msId, 'name' => $msName, 'platform' => $ytSource->platform, 'identifier' => $ident, 'raw_count' => $rawCount]);
                        $status = 'empty';
                    } else {
                        \Log::info('[LiveTrending] Fetch source success', ['media_source_id' => $msId, 'name' => $msName, 'platform' => $ytSource->platform, 'identifier' => $ident, 'raw_count' => $rawCount, 'normalized_count' => $normCount, 'sample' => $normalized[0] ?? null]);
                        $status = 'success';
                    }
                    $platformResults['youtube'] = array_merge($platformResults['youtube'], $normalized);
                    $combinedRaw = $rawCount + (is_array($directItems) ? count($directItems) : 0);
                    $youtubeDebugExtras = [
                        'api_key_exists' => !empty($apiKey ?? null),
                        'channel_id' => $ident,
                        'http_status' => $directDebug['http_status'] ?? null,
                        'response_error' => $directDebug['error'] ?? null,
                        'uploads_playlist_id' => $directDebug['uploads_playlist_id'] ?? null,
                        'playlist_total_results' => $directDebug['playlist_total_results'] ?? null,
                        'debug_message' => $directDebug['debug_message'] ?? null,
                    ];
                    $debug_sources[] = array_merge(['id' => $msId, 'name' => $msName, 'platform' => strtolower(trim($ytSource->platform)), 'identifier' => $ident, 'raw_count' => $combinedRaw, 'normalized_count' => $normCount, 'status' => $status, 'error' => null, 'sample' => $normalized[0] ?? null], $youtubeDebugExtras);
                } catch (\Exception $e) {
                    \Log::error('[LiveTrending] Fetch source failed', ['media_source_id' => $msId, 'name' => $msName, 'platform' => $ytSource->platform, 'identifier' => $ident, 'error' => $e->getMessage()]);
                    $debug_sources[] = ['id' => $msId, 'name' => $msName, 'platform' => strtolower(trim($ytSource->platform)), 'identifier' => $ident, 'raw_count' => 0, 'normalized_count' => 0, 'status' => 'failed', 'error' => $e->getMessage(), 'sample' => null];
                    continue;
                }
            }
        }

        // Process RSS
        // Process RSS per media source with logging
        if (isset($byPlatform['rss']) && $byPlatform['rss']->count() > 0) {
            foreach ($byPlatform['rss'] as $rssSource) {
                $msId = $rssSource->id ?? null; $msName = $rssSource->name ?? null; $ident = $rssSource->identifier ?? null;
                try {
                    \Log::info('[LiveTrending] Fetch source start', ['media_source_id' => $msId, 'name' => $msName, 'platform' => $rssSource->platform, 'identifier' => $ident]);
                    $f = ['url' => $ident, 'name' => $msName, 'id' => $msId];
                    $single = $rss->fetchFeeds([$f], $keyword, $maxItemsPerFeed);
                    $rawCount = is_array($single) ? count($single) : 0;
                    $normalized = [];
                    if (!empty($single)) {
                        foreach ($single as $it) {
                            $n = $this->normalizeLiveItem(is_object($it) ? (array)$it : (array)$it, $msId, $msName, 'RSS', 'rss');
                            if ($n) $normalized[] = $n;
                        }
                    }
                    $normCount = count($normalized);
                    if ($rawCount === 0) {
                        \Log::warning('[LiveTrending] Fetch source empty', ['media_source_id' => $msId, 'name' => $msName, 'platform' => $rssSource->platform, 'identifier' => $ident, 'raw_count' => $rawCount]);
                        $status = 'empty';
                    } else {
                        \Log::info('[LiveTrending] Fetch source success', ['media_source_id' => $msId, 'name' => $msName, 'platform' => $rssSource->platform, 'identifier' => $ident, 'raw_count' => $rawCount, 'normalized_count' => $normCount, 'sample' => $normalized[0] ?? null]);
                        $status = 'success';
                    }
                    $platformResults['rss'] = array_merge($platformResults['rss'], $normalized);
                    $debug_sources[] = ['id' => $msId, 'name' => $msName, 'platform' => strtolower(trim($rssSource->platform)), 'identifier' => $ident, 'raw_count' => $rawCount, 'normalized_count' => $normCount, 'status' => $status, 'error' => null, 'sample' => $normalized[0] ?? null];
                } catch (\Exception $e) {
                    \Log::error('[LiveTrending] Fetch source failed', ['media_source_id' => $msId, 'name' => $msName, 'platform' => $rssSource->platform, 'identifier' => $ident, 'error' => $e->getMessage()]);
                    $debug_sources[] = ['id' => $msId, 'name' => $msName, 'platform' => strtolower(trim($rssSource->platform)), 'identifier' => $ident, 'raw_count' => 0, 'normalized_count' => 0, 'status' => 'failed', 'error' => $e->getMessage(), 'sample' => null];
                    continue;
                }
            }
        }

        // Process Facebook
        // Process Facebook per media source with logging
        if (isset($byPlatform['facebook']) && $byPlatform['facebook']->count() > 0) {
            foreach ($byPlatform['facebook'] as $fbSource) {
                $msId = $fbSource->id ?? null; $msName = $fbSource->name ?? null; $ident = $fbSource->identifier ?? null;
                try {
                    \Log::info('[LiveTrending] Fetch source start', ['media_source_id' => $msId, 'name' => $msName, 'platform' => $fbSource->platform, 'identifier' => $ident]);
                    $fres = $this->fetchFacebookItems($fbSource);
                    $arr = is_array($fres) ? $fres : (method_exists($fres, 'toArray') ? $fres->toArray() : (array)$fres);

                    // Temporary debug: inspect raw first item for possible direct image URLs
                    $firstRaw = $arr[0] ?? null;
                    \Log::info('[FB RAW IMAGE INSPECT]', [
                        'media_source_id' => $msId,
                        'name' => $msName,
                        'identifier' => $ident,
                        'raw_keys' => is_array($firstRaw) ? array_keys($firstRaw) : null,
                        'details' => data_get($firstRaw, 'details'),
                        'reactions' => data_get($firstRaw, 'reactions'),
                        'values' => data_get($firstRaw, 'values'),
                        'attachments' => data_get($firstRaw, 'attachments'),
                        'attached_post' => data_get($firstRaw, 'attached_post'),
                    ]);
                    $rawCount = count($arr);
                    $normalized = [];
                    foreach ($arr as $it) {
                        $n = $this->normalizeLiveItem(is_object($it) ? (array)$it : (array)$it, $msId, $msName, 'Facebook', 'facebook');
                        if ($n) $normalized[] = $n;
                    }
                    $normCount = count($normalized);

                    // if no raw posts or normalization produced none, gather debug info
                    if ($rawCount === 0 || $normCount === 0) {
                        \Log::warning('[LiveTrending] Fetch source empty-or-not-normalized', ['media_source_id' => $msId, 'name' => $msName, 'platform' => $fbSource->platform, 'identifier' => $ident, 'raw_count' => $rawCount, 'normalized_count' => $normCount]);
                        $status = 'empty';

                        $dbgArr = null;
                        if (!empty($this->fbDebugStore[$ident])) {
                            $dbgArr = $this->fbDebugStore[$ident];
                        } else {
                            $fbHost = config('services.facebook.host') ?: env('FACEBOOK_API_HOST');
                            $quotaKey = 'facebook_quota_exceeded.' . md5($fbHost);
                            if (Cache::get($quotaKey)) {
                                // don't call debug endpoint if provider quota flagged
                                $dbgArr = ['debug_message' => 'Facebook RapidAPI monthly quota exceeded.'];
                            } else {
                                try {
                                    $dbg = $this->debugFacebook($ident);
                                    $dbgArr = is_object($dbg) && method_exists($dbg, 'getData') ? $dbg->getData(true) : (is_array($dbg) ? $dbg : null);
                                } catch (\Exception $e) {
                                    $dbgArr = null;
                                }
                            }
                        }

                        $endpoint = is_array($dbgArr) ? ($dbgArr['endpoint'] ?? null) : null;
                        $params = is_array($dbgArr) ? ($dbgArr['params'] ?? ['profile_id' => $ident, 'timezone' => 'UTC']) : ['profile_id' => $ident, 'timezone' => 'UTC'];
                        $http_status = is_array($dbgArr) ? ($dbgArr['status'] ?? ($dbgArr['http_status'] ?? null)) : null;
                        $response_keys = is_array($dbgArr) ? ($dbgArr['response_keys'] ?? null) : null;
                        $response_preview_raw = is_array($dbgArr) ? ($dbgArr['response_preview'] ?? null) : null;

                        $response_preview = null;
                        try { $rpj = is_array($response_preview_raw) ? json_encode($response_preview_raw) : (is_string($response_preview_raw) ? $response_preview_raw : null); if ($rpj !== null) $response_preview = mb_substr($rpj, 0, 1000); } catch (\Exception $e) { $response_preview = null; }
                        $extracted_path = is_array($dbgArr) ? ($dbgArr['extracted_path'] ?? null) : null;
                        $raw_sample_keys = is_array($dbgArr) ? ($dbgArr['raw_sample_keys'] ?? null) : null;
                        $raw_sample_preview = is_array($dbgArr) ? ($dbgArr['raw_sample_preview'] ?? null) : null;

                        $dropReason = 'no_valid_posts_found';
                        if (stripos((string)$ident, '/share/') !== false) $dropReason = 'identifier_contains_share_may_need_page_or_post_url';

                        $extra = [
                            'endpoint' => $endpoint,
                            'params' => $params,
                            'http_status' => $http_status,
                            'response_keys' => $response_keys,
                            'response_preview' => $response_preview,
                            'extracted_path' => $extracted_path,
                            'raw_count' => $rawCount,
                            'raw_sample_keys' => $raw_sample_keys,
                            'raw_sample_preview' => $raw_sample_preview,
                            'normalized_drop_reason' => $dropReason,
                            'debug_message' => is_array($dbgArr) ? ($dbgArr['debug_message'] ?? null) : null,
                        ];
                    } else {
                        \Log::info('[LiveTrending] Fetch source success', ['media_source_id' => $msId, 'name' => $msName, 'platform' => $fbSource->platform, 'identifier' => $ident, 'raw_count' => $rawCount, 'normalized_count' => $normCount, 'sample' => $normalized[0] ?? null]);
                        $status = 'success';

                        // Populate Facebook debug extra info from in-memory fbDebugStore when available
                        $dbgArr = !empty($this->fbDebugStore[$ident]) ? $this->fbDebugStore[$ident] : null;

                        $endpoint = is_array($dbgArr) ? ($dbgArr['endpoint'] ?? null) : null;
                        $params = is_array($dbgArr) ? ($dbgArr['params'] ?? ['profile_id' => $ident, 'timezone' => 'UTC']) : ['profile_id' => $ident, 'timezone' => 'UTC'];
                        $http_status = is_array($dbgArr) ? ($dbgArr['http_status'] ?? ($dbgArr['status'] ?? null)) : null;
                        $response_keys = is_array($dbgArr) ? ($dbgArr['response_keys'] ?? null) : null;
                        $extracted_path = is_array($dbgArr) ? ($dbgArr['extracted_path'] ?? null) : null;
                        $raw_sample_keys = is_array($dbgArr) ? ($dbgArr['raw_sample_keys'] ?? null) : null;
                        $raw_sample_preview = is_array($dbgArr) ? ($dbgArr['raw_sample_preview'] ?? null) : null;

                        $response_preview_raw = is_array($dbgArr) ? ($dbgArr['response_preview'] ?? null) : null;
                        $response_preview = null;
                        try { $rpj = is_array($response_preview_raw) ? json_encode($response_preview_raw) : (is_string($response_preview_raw) ? $response_preview_raw : null); if ($rpj !== null) $response_preview = mb_substr($rpj,0,1000); } catch (\Exception $e) { $response_preview = null; }

                        $target_limit = is_array($dbgArr) ? ($dbgArr['target_limit'] ?? null) : null;
                        $per_request_limit = is_array($dbgArr) ? ($dbgArr['per_request_limit'] ?? null) : null;
                        $request_limit = is_array($dbgArr) ? ($dbgArr['request_limit'] ?? null) : null;

                        $sample = $normalized[0] ?? null;
                        $sample_views = is_array($sample) ? ($sample['views'] ?? null) : null;
                        $sample_views_source = is_array($sample) ? ($sample['views_source'] ?? null) : null;
                        $sample_thumbnail = is_array($sample) ? ($sample['thumbnail'] ?? null) : null;
                        $sample_img = is_array($sample) ? ($sample['img'] ?? null) : null;
                        $sample_published_at = is_array($sample) ? ($sample['published_at'] ?? null) : null;

                        $extra = [
                            'endpoint' => $endpoint,
                            'params' => $params,
                            'http_status' => $http_status,
                            'response_keys' => $response_keys,
                            'response_preview' => $response_preview,
                            'extracted_path' => $extracted_path,
                            'raw_count' => $rawCount,
                            'raw_sample_keys' => $raw_sample_keys,
                            'raw_sample_preview' => $raw_sample_preview,
                            'target_limit' => $target_limit,
                            'per_request_limit' => $per_request_limit,
                            'request_limit' => $request_limit,
                            'sample_views' => $sample_views,
                            'sample_views_source' => $sample_views_source,
                            'sample_thumbnail' => $sample_thumbnail,
                            'sample_img' => $sample_img,
                            'sample_published_at' => $sample_published_at,
                        ];
                    }

                    $platformResults['facebook'] = array_merge($platformResults['facebook'], $normalized);
                    $debug_sources[] = array_merge(['id' => $msId, 'name' => $msName, 'platform' => strtolower(trim($fbSource->platform)), 'identifier' => $ident, 'raw_count' => $rawCount, 'normalized_count' => $normCount, 'status' => $status, 'error' => null, 'sample' => $normalized[0] ?? null], $extra);
                } catch (\Exception $e) { 
                    \Log::error('[LiveTrending] Fetch source failed', ['media_source_id' => $msId, 'name' => $msName, 'platform' => $fbSource->platform, 'identifier' => $ident, 'error' => $e->getMessage()]);
                    $debug_sources[] = ['id' => $msId, 'name' => $msName, 'platform' => strtolower(trim($fbSource->platform)), 'identifier' => $ident, 'raw_count' => 0, 'normalized_count' => 0, 'status' => 'failed', 'error' => $e->getMessage(), 'sample' => null];
                    continue;
                }
            }
        }

        // Process Instagram
        // Process Instagram per media source with logging
        if (isset($byPlatform['instagram']) && $byPlatform['instagram']->count() > 0) {
            foreach ($byPlatform['instagram'] as $igSource) {
                $msId = $igSource->id ?? null; $msName = $igSource->name ?? null; $ident = $igSource->identifier ?? null;
                try {
                    \Log::info('[LiveTrending] Fetch source start', ['media_source_id' => $msId, 'name' => $msName, 'platform' => $igSource->platform, 'identifier' => $ident]);
                    $ires = $this->fetchInstagramItems($igSource);
                    $arr = is_array($ires) ? $ires : (method_exists($ires, 'toArray') ? $ires->toArray() : (array)$ires);
                    $rawCount = count($arr);
                    $normalized = [];
                    foreach ($arr as $it) {
                        $n = $this->normalizeLiveItem(is_object($it) ? (array)$it : (array)$it, $msId, $msName, 'Instagram', 'instagram');
                        if ($n) $normalized[] = $n;
                    }
                    $normCount = count($normalized);
                    if ($rawCount === 0) {
                        \Log::warning('[LiveTrending] Fetch source empty', ['media_source_id' => $msId, 'name' => $msName, 'platform' => $igSource->platform, 'identifier' => $ident, 'raw_count' => $rawCount]);
                        $status = 'empty';
                        // If Instagram quota previously exceeded, avoid extra API calls and surface safe debug message
                                                $igHost = config('services.instagram.host') ?: env('INSTAGRAM_API_HOST');
                                                $quotaKey = 'instagram_quota_exceeded.' . md5($igHost);
                                                $quotaFlag = Cache::get($quotaKey);
                        if ($quotaFlag) {
                            $dbgArr = ['debug_message' => 'Instagram RapidAPI monthly quota exceeded.'];
                        } else {
                            // call debug endpoint to gather details
                            try {
                                $dbg = $this->debugInstagram($ident);
                                $dbgArr = is_object($dbg) && method_exists($dbg, 'getData') ? $dbg->getData(true) : (is_array($dbg) ? $dbg : null);
                            } catch (\Exception $e) { $dbgArr = ['error' => $e->getMessage()]; }
                        }

                        $responseKeys = [];
                        $responsePreview = null;
                        if (is_array($dbgArr) && isset($dbgArr['decoded_json']) && is_array($dbgArr['decoded_json'])) {
                            $responseKeys = array_keys($dbgArr['decoded_json']);
                            $rp = $dbgArr['decoded_json'];
                            // preview first few items
                            if (is_array($rp)) {
                                $first = array_slice($rp, 0, 3);
                                $responsePreview = $first;
                            }
                        }
                        // produce safe, non-verbose debug message for UI
                        if (!empty($quotaFlag)) {
                            $debugMessage = 'Instagram RapidAPI monthly quota exceeded.';
                        } else {
                            $debugMessage = 'Instagram fetch returned no posts; check server logs.';
                        }

                        $limit = (int)(config('services.instagram.limit') ?: env('INSTAGRAM_FULL_POSTS_LIMIT', 20));
                        $extra = [
                            'username' => $ident,
                            'endpoint' => is_array($dbgArr) ? ($dbgArr['endpoint'] ?? null) : null,
                            'params' => is_array($dbgArr) ? ($dbgArr['params'] ?? ['username' => $ident, 'limit' => $limit]) : ['username' => $ident, 'limit' => $limit],
                            'http_status' => is_array($dbgArr) ? ($dbgArr['status'] ?? null) : null,
                            'response_keys' => $responseKeys,
                            'response_preview' => $responsePreview,
                            'extracted_path' => is_array($dbgArr) ? ($dbgArr['extracted_path'] ?? null) : null,
                            'raw_count' => $rawCount,
                            'normalized_count' => $normCount,
                            'debug_message' => $debugMessage,
                        ];
                    } else {
                        \Log::info('[LiveTrending] Fetch source success', ['media_source_id' => $msId, 'name' => $msName, 'platform' => $igSource->platform, 'identifier' => $ident, 'raw_count' => $rawCount, 'normalized_count' => $normCount, 'sample' => $normalized[0] ?? null]);
                        $status = 'success';
                        $extra = [];
                    }
                    $platformResults['instagram'] = array_merge($platformResults['instagram'], $normalized);
                    $debug_sources[] = array_merge(['id' => $msId, 'name' => $msName, 'platform' => strtolower(trim($igSource->platform)), 'identifier' => $ident, 'raw_count' => $rawCount, 'normalized_count' => $normCount, 'status' => $status, 'error' => null, 'sample' => $normalized[0] ?? null], $extra);
                } catch (\Exception $e) { 
                    \Log::error('[LiveTrending] Fetch source failed', ['media_source_id' => $msId, 'name' => $msName, 'platform' => $igSource->platform, 'identifier' => $ident, 'error' => $e->getMessage()]);
                    $debug_sources[] = ['id' => $msId, 'name' => $msName, 'platform' => strtolower(trim($igSource->platform)), 'identifier' => $ident, 'raw_count' => 0, 'normalized_count' => 0, 'status' => 'failed', 'error' => $e->getMessage(), 'sample' => null];
                    continue;
                }
            }
        }

        // Try to improve YouTube items by fetching video statistics when possible
        if (!empty($platformResults['youtube'])) {
            $videoIds = [];
            foreach ($platformResults['youtube'] as $it) {
                if (!empty($it['videoId'])) $videoIds[] = $it['videoId'];
                else {
                    // try to extract from url
                    $u = $it['url'] ?? '';
                    if ($u && preg_match('/(?:v=|youtu\.be\/)([^&?#\/]+)/', $u, $m)) $videoIds[] = $m[1];
                }
            }
            $videoIds = array_values(array_unique(array_filter($videoIds)));
            if (!empty($videoIds)) {
                // find an API key in config or env
                $apiKey = config('services.youtube.key') ?? config('services.youtube.api_key') ?? env('YOUTUBE_API_KEY') ?? env('GOOGLE_API_KEY');
                if ($apiKey) {
                    try {
                        $chunks = array_chunk($videoIds, 50);
                        $statsMap = [];
                        foreach ($chunks as $chunk) {
                            $ids = implode(',', $chunk);
                            $resp = Http::get('https://www.googleapis.com/youtube/v3/videos', ['part' => 'statistics', 'id' => $ids, 'key' => $apiKey]);
                            if ($resp->ok()) {
                                $json = $resp->json();
                                foreach (data_get($json, 'items', []) as $vi) {
                                    $vid = data_get($vi, 'id');
                                    $vc = data_get($vi, 'statistics.viewCount');
                                    if (is_numeric($vc)) $statsMap[$vid] = (int)$vc;
                                }
                            } else {
                                \Log::warning('[LiveTrending] youtube stats fetch failed', ['status' => $resp->status(), 'ids' => $ids]);
                            }
                        }
                        // apply stats to items
                        if (!empty($statsMap)) {
                            foreach ($platformResults['youtube'] as &$it) {
                                $vid = $it['videoId'] ?? null;
                                if (!$vid && !empty($it['url']) && preg_match('/(?:v=|youtu\.be\/)([^&?#\/]+)/', $it['url'], $m)) $vid = $m[1];
                                if ($vid && isset($statsMap[$vid])) {
                                    $it['views'] = (int)$statsMap[$vid];
                                    $it['views_source'] = 'api_views';
                                }
                            }
                            unset($it);
                        }
                        $debug_sources[] = ['id' => null, 'name' => 'youtube_stats', 'platform' => 'youtube', 'identifier' => implode(',', array_slice($videoIds,0,10)), 'raw_count' => count($videoIds), 'normalized_count' => count($platformResults['youtube']), 'status' => !empty($statsMap) ? 'stats_fetched' : 'no_stats', 'error' => null];
                    } catch (\Exception $e) {
                        \Log::error('[LiveTrending] youtube stats fetch exception', ['error' => $e->getMessage()]);
                        $debug_sources[] = ['id' => null, 'name' => 'youtube_stats', 'platform' => 'youtube', 'identifier' => implode(',', array_slice($videoIds,0,10)), 'raw_count' => count($videoIds), 'normalized_count' => count($platformResults['youtube']), 'status' => 'stats_failed', 'error' => $e->getMessage()];
                    }
                } else {
                    $debug_sources[] = ['id' => null, 'name' => 'youtube_stats', 'platform' => 'youtube', 'identifier' => implode(',', array_slice($videoIds,0,10)), 'raw_count' => count($videoIds), 'normalized_count' => count($platformResults['youtube']), 'status' => 'no_api_key', 'error' => 'no_api_key_found'];
                }
            }
        }

        // Deduplicate & sort per platform, limit 25 each
        $groups = [];
        foreach (['youtube','rss','instagram','facebook'] as $p) {
            $items = $platformResults[$p] ?? [];
            // dedupe by url then id then title
            $items = $this->dedupeLiveItems($items);
            if (in_array($p, ['instagram','facebook'])) {
                // sort by views desc, then published_at desc
                usort($items, function($a, $b) {
                    $cmp = (($b['views'] ?? 0) <=> ($a['views'] ?? 0));
                    if ($cmp === 0) {
                        $pa = isset($a['published_at']) ? strtotime($a['published_at']) : 0;
                        $pb = isset($b['published_at']) ? strtotime($b['published_at']) : 0;
                        return $pb <=> $pa;
                    }
                    return $cmp;
                });
            } else {
                usort($items, function($a,$b){ return ($b['views'] ?? 0) <=> ($a['views'] ?? 0); });
            }
            $groups[$p] = array_slice($items, 0, 25);
        }

        // Combine all groups into global list (no global cap)
        $global = array_values(array_merge($groups['youtube'], $groups['rss'], $groups['instagram'], $groups['facebook']));
        $global = $this->dedupeLiveItems($global);
        usort($global, function($a,$b){ return ($b['views'] ?? 0) <=> ($a['views'] ?? 0); });
        // Do NOT enforce a global 50-item cap here; keep all items (max possible 100 from 4x25)
        $topGlobal = $global;

        $meta = [
            'total' => count($topGlobal),
            'limit_global' => null,
            'limit_per_platform' => 25,
            'max_possible_total' => 100,
            'sorted_by' => 'views_desc_published_at_desc',
            'debug_sources' => $debug_sources,
        ];

        return response()->json(['success' => true, 'data' => $topGlobal, 'groups' => $groups, 'meta' => $meta]);
    }

    // Deduplicate items by url -> id -> title
    private function dedupeLiveItems(array $items)
    {
        // filter out truly empty items first
        $items = array_filter($items, function($it) {
            $t = $this->scalarString($it['title'] ?? null);
            $c = $this->scalarString($it['caption'] ?? null);
            $u = $this->scalarString($it['url'] ?? null);
            return ($t !== '' || $c !== '' || $u !== '');
        });

        $seen = [];
        $out = [];
        foreach ($items as $it) {
            $key = null;
            if (!empty($it['url'])) $key = $this->scalarString($it['url']);
            elseif (!empty($it['id'])) $key = 'id:' . $this->scalarString($it['id']);
            elseif (!empty($it['title'])) $key = 'title:' . $this->scalarString(mb_substr($it['title'], 0, 200));
            else continue; // skip if no key
            if (isset($seen[$key])) continue;
            $seen[$key] = true;
            // ensure views integer
            $it['views'] = (int)($it['views'] ?? 0);
            $out[] = $it;
        }
        return $out;
    }

    // Helper: determine if a value is a list-style array
    private function isListArray($value): bool
    {
        return is_array($value) && function_exists('array_is_list') ? array_is_list($value) : (is_array($value) && array_keys($value) === range(0, count($value) - 1));
    }

    // Safe scalar string extractor to avoid array-to-string conversion
    private function scalarString($value): string
    {
        if (is_null($value)) return '';
        if (is_scalar($value)) return trim((string)$value);
        return '';
    }

    // Helper: try multiple paths and extract a list of post items from payload
    // Returns ['items' => array, 'path' => string|null, 'raw' => mixed]
    private function extractItemsFromPayload(array $payload, array $paths): array
    {
        foreach ($paths as $p) {
            $v = data_get($payload, $p);
            if ($v === null) continue;
            // normalize objects to arrays
            if (is_object($v)) $v = (array)$v;
            // if list array, return as-is
            if ($this->isListArray($v)) {
                return ['items' => $v, 'path' => $p, 'raw' => $payload];
            }
            // if associative array, check if it looks like a single post (has id/message/caption/permalink/shortcode)
            if (is_array($v)) {
                $keys = array_keys($v);
                $likelyPostKeys = ['id','pk','message','caption','permalink','shortcode','code','url','text','title'];
                foreach ($likelyPostKeys as $k) {
                    if (array_key_exists($k, $v)) {
                        return ['items' => [$v], 'path' => $p, 'raw' => $payload];
                    }
                }
                // not a post, skip
            }
        }
        // fallback: if payload itself is a list
        if ($this->isListArray($payload)) return ['items' => $payload, 'path' => null, 'raw' => $payload];
        // if payload looks like a single post
        if (is_array($payload)) {
            $likelyPostKeys = ['id','pk','message','caption','permalink','shortcode','code','url','text','title'];
            foreach ($likelyPostKeys as $k) {
                if (array_key_exists($k, $payload)) return ['items' => [$payload], 'path' => null, 'raw' => $payload];
            }
        }
        return ['items' => [], 'path' => null, 'raw' => $payload];
    }

    // Validate if a string looks like a direct image URL suitable for img src
    private function isValidImageUrl($value): bool
    {
        if (!is_string($value)) return false;
        $v = trim($value);
        if ($v === '') return false;
        $low = strtolower($v);

        // Explicitly disallow Facebook photo page URLs and post/permalink like paths
        if (stripos($low, 'facebook.com/photo.php') !== false) return false;
        if (stripos($low, '/posts/') !== false) return false;
        if (stripos($low, 'permalink') !== false) return false;

        // Accept known Facebook CDN or direct image patterns
        if (stripos($low, 'fbcdn') !== false) return true;
        if (stripos($low, 'scontent') !== false) return true;
        if (stripos($low, 'safe_image.php') !== false) return true;

        // Accept common image file extensions in path
        if (preg_match('/\.(jpg|jpeg|png|webp|gif)(?:[?\\#].*)?$/i', $low)) return true;

        return false;
    }

    // Return the first valid image URL found among a list of data_get paths
    private function firstValidImageUrl(array $item, array $paths): ?string
    {
        foreach ($paths as $p) {
            $v = data_get($item, $p);
            if ($v === null) continue;
            // normalize to scalar candidate(s)
            if (is_scalar($v)) {
                $s = trim((string)$v);
                if ($s !== '' && $this->isValidImageUrl($s)) return $s;
                // otherwise skip and continue searching for a direct image URL
                continue;
            }
            if (is_array($v) || is_object($v)) {
                // try common subkeys
                $cands = ['url','src','uri','image','thumbnail','thumbnail_url','picture','full_picture','media_url'];
                foreach ($cands as $k) {
                    $sub = data_get($v, $k);
                    if (is_scalar($sub)) {
                        $s = trim((string)$sub);
                        if ($s === '') continue;
                        if ($this->isValidImageUrl($s)) return $s;
                        // otherwise continue searching
                        continue;
                    }
                }
                // if array/object contains stringable values at numeric keys, try first
                if (is_array($v) && $this->isListArray($v)) {
                    foreach ($v as $elem) {
                        if (is_scalar($elem)) {
                            $s = trim((string)$elem);
                            if ($s === '') continue;
                            if ($this->isValidImageUrl($s)) return $s;
                            continue;
                        }
                    }
                }
            }
        }
        return null;
    }


    /**
     * Normalize single raw item to canonical shape and compute views
     * Returns null if item is considered empty/invalid
     */
    private function normalizeLiveItem(array $item, $msId = null, $msName = null, $platformLabel = 'Unknown', $typeLower = '')
    {
        // Safe extraction for title/caption to avoid array-to-string conversion
        $platformLower = strtolower($typeLower);
        $capCandidates = [
            'caption.text',
            'caption.node.text',
            'edge_media_to_caption.edges.0.node.text',
            'caption',
            'text',
            'title',
            'description',
            'message',
        ];
        $captionText = '';
        foreach ($capCandidates as $cKey) {
            $v = data_get($item, $cKey);
            if ($v === null) continue;
            if (is_array($v) || is_object($v)) {
                $v = data_get($v, 'text') ?? data_get($v, 'node.text') ?? data_get($v, 'edges.0.node.text') ?? null;
            }
            $s = $this->scalarString($v);
            if ($s !== '') { $captionText = $s; break; }
        }

        // Title and caption handling: Instagram gets special treatment
        if ($platformLower === 'instagram') {
            $fallbackId = $this->scalarString(data_get($item, 'code') ?? data_get($item, 'shortcode') ?? data_get($item, 'id'));
            $title = mb_substr($captionText ?: $fallbackId, 0, 120);
            $caption = $captionText ?: $title;
        } else {
            // Generic title extraction using scalarString across many possible keys
            $titleCandidates = ['title','name','headline','caption','message','text','description','content','post_text','full_text'];
            $foundTitle = '';
            foreach ($titleCandidates as $k) {
                $s = $this->scalarString(data_get($item, $k));
                if ($s !== '') { $foundTitle = $s; break; }
            }
            $title = mb_substr($foundTitle, 0, 120);
            $caption = $captionText ?: $title ?: null;
        }

        // initialize commonly-used vars so platform-specific extraction won't be overwritten
        $url = null;
        $image = null;
        $published = null;
        $likes = 0;
        $comments = 0;
        $shares = 0;
        $idVal = null;

        // --- Facebook-specific extraction (handle nested provider fields from facebook-scraper-api4) ---
        if ($platformLower === 'facebook') {
            // helper to extract scalar or nested text/message from value
            $extractText = function ($v) {
                if (is_null($v)) return '';
                if (is_scalar($v)) return trim((string)$v);
                if (is_array($v) || is_object($v)) {
                    $tv = data_get($v, 'message') ?? data_get($v, 'text') ?? data_get($v, 'content') ?? data_get($v, 'name') ?? data_get($v, 'caption') ?? null;
                    if (is_scalar($tv)) return trim((string)$tv);
                    // try common nested paths
                    $tv = data_get($v, '0.message') ?? data_get($v, '0.text') ?? data_get($v, 'text') ?? null;
                    if (is_scalar($tv)) return trim((string)$tv);
                }
                return '';
            };

            // id candidates
            $idCandidates = ['id','post_id','story_fbid','postId','details.id','details.post_id','details.story_fbid','details.postId'];
            $fbId = null;
            foreach ($idCandidates as $p) {
                $v = data_get($item, $p);
                if ($v === null) continue;
                if (is_scalar($v)) { $fbId = (string)$v; break; }
                if (is_array($v) || is_object($v)) {
                    $s = $extractText($v);
                    if ($s !== '') { $fbId = $s; break; }
                }
            }
            if ($fbId) $idVal = $fbId;

            // url candidates
            $urlCandidates = ['permalink','permalink_url','url','link','post_url','share_url','details.permalink','details.permalink_url','details.url','details.link','details.post_url','details.post_link','details.share_url'];
            $fbUrl = null;
            foreach ($urlCandidates as $p) {
                $v = data_get($item, $p);
                if ($v === null) continue;
                if (is_scalar($v)) { $fbUrl = trim((string)$v); break; }
                if (is_array($v) || is_object($v)) {
                    $s = $extractText($v);
                    if ($s !== '') { $fbUrl = $s; break; }
                }
            }
            if (!empty($fbUrl)) $url = $fbUrl;

            // caption / title candidates (prefer message/text-like fields)
            $fbCapCandidates = ['message','text','story','description','content','post_text','full_text','name','details.message','details.text','details.story','details.description','details.content','details.post_text','details.full_text','details.name','details.caption','values.message','values.text','values.description','values.content'];
            $fbCaption = '';
            foreach ($fbCapCandidates as $p) {
                $v = data_get($item, $p);
                if ($v === null) continue;
                $s = is_scalar($v) ? $this->scalarString($v) : $extractText($v);
                if ($s !== '') { $fbCaption = $s; break; }
            }
            if ($fbCaption !== '') {
                $caption = $fbCaption;
                if (empty($title)) {
                    $title = mb_substr($fbCaption, 0, 120);
                }
            } else {
                // if caption empty but title present, set caption = title
                if (empty($caption) && !empty($title)) $caption = $title;
            }

            // image/thumbnail candidates (many nested possible paths from new provider)
            // Prioritized candidates (prefer attachments.photo_image and values.photo_image)
            $fbImg = null;
            $fbImgCandidates = [
                'attachments.0.photo_image.uri',
                'attachments.0.photo_image',
                'values.photo_image',
                'values.photo_image.uri',
                'attachments.all_subattachments.nodes.0.media.image.uri',
                'attachments.all_subattachments.nodes.0.media.image.src',
                'attachments.all_subattachments.nodes.0.media.viewer_image.uri',
                'attachments.all_subattachments.nodes.0.media.viewer_image.src',
                'user_details.profile_picture_url',
                // other fallbacks
                'attachments.0.media.photo_image.uri',
                'attachments.0.media.image.uri', 'attachments.0.media.image.src', 'attachments.0.media.image.url',
                'attachments.0.image.uri', 'attachments.0.image.src', 'attachments.0.image.url',
                'attachments.0.thumbnail', 'attachments.0.thumbnail_url', 'attachments.0.picture', 'attachments.0.full_picture',
                'attachments.data.0.media.image.src', 'attachments.data.0.media.image.uri', 'attachments.data.0.media.image.url',
                'attachments.data.0.image.src', 'attachments.data.0.image.uri', 'attachments.data.0.image.url',
                'details.thumbnail', 'details.thumbnail_url', 'details.image', 'details.image_url', 'details.picture', 'details.picture_url', 'details.full_picture', 'details.media_url',
                'values.thumbnail', 'values.thumbnail_url', 'values.image', 'values.image_url', 'values.picture', 'values.picture_url', 'values.full_picture', 'values.media_url',
                'attached_post.thumbnail', 'attached_post.thumbnail_url', 'attached_post.image', 'attached_post.image_url', 'attached_post.picture', 'attached_post.full_picture',
                'full_picture','picture','image','thumbnail','media_url','attachments.0.url','attachments.data.0.url'
            ];

            foreach ($fbImgCandidates as $candPath) {
                $val = data_get($item, $candPath);
                $maybe = $this->extractFacebookPhotoImage($val);
                if ($maybe) { $fbImg = $maybe; break; }
                // if val is scalar and looks like a non-image post link, capture as URL fallback
                if (is_string($val) && !empty($val)) {
                    $lowc = strtolower($val);
                    if (stripos($lowc, 'facebook.com/photo.php') !== false || stripos($lowc, '/posts/') !== false || stripos($lowc, 'permalink') !== false) {
                        if (empty($url)) $url = trim($val);
                    }
                }
            }
            // Guard: if fbImg still looks like a JSON string, extract real uri
            if (is_string($fbImg) && str_starts_with(trim($fbImg), '{')) {
                $fbImg = $this->extractFacebookPhotoImage($fbImg);
            }
            if (!empty($fbImg) && is_string($fbImg)) $image = $fbImg;

            // published candidates (prefer values.publish_time)
            $pubCandidates = ['values.publish_time','values.created_time','details.publish_time','details.created_time','details.timestamp','created_time','published_at','timestamp','date','created_at','details.published_at','details.date','details.created_at','details.creation_time'];
            $fbPub = null;
            foreach ($pubCandidates as $p) {
                $v = data_get($item, $p);
                if ($v === null) continue;
                if (is_numeric($v)) { $fbPub = (int)$v; break; }
                if (is_scalar($v)) { $fbPub = trim((string)$v); break; }
            }
            if ($fbPub) {
                try {
                    if (is_numeric($fbPub)) $published = (new \Carbon\Carbon())->createFromTimestamp((int)$fbPub)->toIso8601String();
                    else $published = (new \Carbon\Carbon($fbPub))->toIso8601String();
                } catch (\Exception $e) { $published = null; }
            }

            // likes/comments/shares/reactions
            $intFrom = function(array $it, array $cands) {
                foreach ($cands as $k) {
                    $v = data_get($it, $k);
                    if (is_numeric($v)) return (int)$v;
                    if (is_array($v) || is_object($v)) {
                        // try common nested totals
                        $try = data_get($v, 'total') ?? data_get($v, 'count') ?? data_get($v, 'reaction_count') ?? null;
                        if (is_numeric($try)) return (int)$try;
                    }
                }
                return 0;
            };

            $likes = $intFrom($item, ['likes','like_count','reactions.like','reactions.likes','reactions.total','reactions.count','reactions.reaction_count','details.likes','details.like_count']);
            $comments = $intFrom($item, ['comments','comment_count','comments_count','details.comments','details.comment_count','details.comments_count']);
            $shares = $intFrom($item, ['shares','share_count','details.shares','details.share_count']);
            $reactions = $intFrom($item, ['reactions','reaction_count','reactions.total','reactions.count','details.reactions','details.reaction_count']);

            // If url missing but details.post_id available, try to build a fallback URL using post_id and any available post_link
            if (empty($url)) {
                $postId = data_get($item, 'details.post_id') ?? data_get($item, 'post_id') ?? null;
                $postLink = data_get($item, 'details.post_link') ?? data_get($item, 'post_link') ?? null;
                if (!empty($postLink)) $url = $postLink;
                elseif (!empty($postId)) {
                    // cannot reliably know page username; attempt common posts URL with numeric id split
                    // If postId contains underscore (pageid_postid), try using that as /{pageid}/posts/{postid}
                    if (strpos((string)$postId, '_') !== false) {
                        $parts = explode('_', (string)$postId, 2);
                        if (!empty($parts[0]) && !empty($parts[1])) {
                            $url = 'https://www.facebook.com/' . $parts[0] . '/posts/' . $parts[1];
                        }
                    }
                    // otherwise leave url null (we prefer details.post_link when available)
                }
            }

            // ensure caption/title rules
            if (empty($title) && !empty($caption)) { $title = mb_substr($caption, 0, 120); }
            if (empty($caption) && !empty($title)) { $caption = $title; }

            // Do not drop items just because url missing if we have a post_link/detail
            // (dedupe/dropping occurs later)
        }

        // Generic extraction for non-Facebook platforms (do not overwrite Facebook-specific results)
        if ($platformLower !== 'facebook') {
            $url = data_get($item, 'url') ?? data_get($item, 'link') ?? data_get($item, 'permalink') ?? data_get($item, 'permalink_url') ?? data_get($item, 'post_url') ?? data_get($item, 'share_url') ?? $url ?? null;

            // If permalink missing but shortcode/code exists, build canonical Instagram post URL
            if (empty($url)) {
                $sc = data_get($item, 'shortcode') ?? data_get($item, 'code') ?? null;
                if (!empty($sc)) {
                    $url = 'https://www.instagram.com/p/' . ltrim($sc, '/') . '/';
                }
            }

            // image candidates (only for non-facebook)
            $image = data_get($item, 'thumbnail') ?? data_get($item, 'thumbnail_url') ?? data_get($item, 'display_url') ?? data_get($item, 'media_url') ?? data_get($item, 'image') ?? data_get($item, 'img') ?? data_get($item, 'picture') ?? data_get($item, 'full_picture') ?? data_get($item, 'cover_url') ?? data_get($item, 'cover') ?? data_get($item, 'image_versions2.candidates.0.url') ?? data_get($item, 'carousel_media.0.image_versions2.candidates.0.url') ?? data_get($item, 'media.0.image.src') ?? data_get($item, 'attachments.0.media.image.src') ?? data_get($item, 'attachments.data.0.media.image.src') ?? $image ?? null;
            if (empty($image)) $image = null;

            // author/source
            $author = data_get($item, 'author') ?? data_get($item, 'page_name') ?? data_get($item, 'source') ?? data_get($item, 'account_name') ?? data_get($item, 'username') ?? $msName ?? null;

            // published
            $published = data_get($item, 'published_at') ?? data_get($item, 'pubDate') ?? data_get($item, 'date') ?? data_get($item, 'created_time') ?? data_get($item, 'taken_at') ?? data_get($item, 'taken_at_timestamp') ?? data_get($item, 'timestamp') ?? data_get($item, 'created_at') ?? $published ?? null;
            if ($published) {
                try {
                    if (is_numeric($published)) {
                        $published = (new \Carbon\Carbon())->createFromTimestamp((int)$published)->toIso8601String();
                    } else {
                        $published = (new \Carbon\Carbon($published))->toIso8601String();
                    }
                } catch (\Exception $e) { $published = null; }
            }

            // engagement fields for non-facebook
            $likes = (int)(data_get($item, 'likes') ?? data_get($item, 'like_count') ?? data_get($item, 'reactions') ?? data_get($item, 'reaction_count') ?? 0);
            $comments = (int)(data_get($item, 'comments') ?? data_get($item, 'comment_count') ?? 0);
            $shares = (int)(data_get($item, 'shares') ?? data_get($item, 'share_count') ?? 0);

            // id fallback
            $idVal = data_get($item, 'id') ?? data_get($item, 'pk') ?? data_get($item, 'code') ?? data_get($item, 'shortcode') ?? $idVal ?? null;
            if ($idVal === null && isset($url)) $idVal = $url;
        }
        // Final Facebook image guard: ensure $image is direct URL or null
        if ($platformLower === 'facebook') {
            // Try to extract if image is JSON or nested shape
            $image = $this->extractFacebookPhotoImage($image) ?: $image;

            if (is_string($image) && trim($image) !== '' && str_starts_with(trim($image), '{')) {
                $image = $this->extractFacebookPhotoImage($image);
            }

            if (!$this->isValidImageUrl($image)) {
                $image = null;
            }
        }

        $normalized = [
            'id' => $idVal ? (string)$idVal : null,
            'title' => $title,
            'caption' => $caption ?: null,
            'excerpt' => data_get($item, 'excerpt') ?? null,
            'url' => $url,
            'thumbnail' => $image,
            'img' => $image,
            'likes' => $likes > 0 ? $likes : null,
            'comments' => $comments > 0 ? $comments : null,
            'shares' => $shares > 0 ? $shares : null,
            'published_at' => $published,
            'source' => $msName ?: (data_get($item, 'source') ?? $platformLabel),
            'platform' => $platformLabel,
            'type' => $typeLower,
            'media_source_id' => $msId ?? null,
        ];

        // compute views and views_source
        $viewsInfo = $this->normalizeViewsValue($item, strtolower($typeLower));
        $normalized['views'] = $viewsInfo['views'];
        $normalized['views_source'] = $viewsInfo['views_source'];

        // YouTube: extract videoId if possible
        if (strtolower($typeLower) === 'youtube' || stripos($normalized['url'] ?? '', 'youtube') !== false || stripos($normalized['url'] ?? '', 'youtu.be') !== false) {
            $vid = null;
            if (!empty($item['id']) && preg_match('/^[A-Za-z0-9_\-]{10,}$/', $item['id'])) $vid = $item['id'];
            if (!$vid && !empty($normalized['url'])) {
                if (preg_match('/(?:v=|youtu\.be\/)([^&?#\/]+)/', $normalized['url'], $m)) $vid = $m[1];
            }
            if ($vid) $normalized['videoId'] = $vid;
        }

        // Drop item if totally empty (no title, no caption, no url)
        $t = $this->scalarString($normalized['title'] ?? null);
        $c = $this->scalarString($normalized['caption'] ?? null);
        $u = $this->scalarString($normalized['url'] ?? null);
        if ($t === '' && $c === '' && $u === '') return null;

        return $normalized;
    }


    /**
     * Normalize/derive views value and its source
     * Returns ['views' => int, 'views_source' => string]
     */
    private function normalizeViewsValue(array $item, string $platform = ''): array
    {
        // helper to coerce various shapes into integer
        $extractInt = function ($v) {
            if (is_null($v)) return null;
            if (is_numeric($v)) return (int)$v;
            if (is_string($v) && preg_match('/^\d+$/', trim($v))) return (int)trim($v);
            if (is_array($v) || is_object($v)) {
                $try = data_get($v, 'count') ?? data_get($v, 'total') ?? data_get($v, 'value') ?? data_get($v, 'number') ?? data_get($v, 'summary.total_count') ?? data_get($v, 'summary.count') ?? null;
                if (is_numeric($try)) return (int)$try;
            }
            return null;
        };

        $platformLower = strtolower($platform);

        // FACEBOOK: prioritize nested/API fields and then nested engagement-derived estimate
        if ($platformLower === 'facebook') {
            // prefer explicit view-like metrics when present across many nested keys
            $viewsCandidates = ['details.play_count','values.play_count','play_count','views','view_count','video_view_count','values.views','values.view_count','values.video_view_count','details.views','details.view_count'];
            foreach ($viewsCandidates as $k) {
                $n = $extractInt(data_get($item, $k));
                if (is_numeric($n) && $n > 0) {
                    $source = (stripos($k, 'play') !== false || stripos($k, 'video') !== false) ? 'api_play_count' : 'api_views';
                    return ['views' => (int)$n, 'views_source' => $source];
                }
            }

            // engagement-based estimate
            // Determine reaction total preferentially from explicit total fields
            $reactionTotal = $extractInt(data_get($item, 'reactions.total_reaction_count'))
                ?? $extractInt(data_get($item, 'reactions.total'))
                ?? $extractInt(data_get($item, 'reactions.count'))
                ?? $extractInt(data_get($item, 'reactions.reaction_count'))
                ?? $extractInt(data_get($item, 'values.reactions'))
                ?? $extractInt(data_get($item, 'values.reaction_count'))
                ?? $extractInt(data_get($item, 'details.reactions'))
                ?? $extractInt(data_get($item, 'details.reaction_count'));

            // if still null, try summing individual reaction types
            if (!is_numeric($reactionTotal) || $reactionTotal === null) {
                $reactionTotal = 0;
                $reactTypes = ['Like','like','Love','love','Care','care','Wow','wow','Haha','haha','Sad','sad','Angry','angry'];
                foreach ($reactTypes as $rt) {
                    $v = $extractInt(data_get($item, 'reactions.' . $rt));
                    if (is_numeric($v)) $reactionTotal += (int)$v;
                }
                if ($reactionTotal === 0) $reactionTotal = null;
            }

            // comments
            $comments = $extractInt(data_get($item, 'details.comments_count'))
                ?? $extractInt(data_get($item, 'details.comment_count'))
                ?? $extractInt(data_get($item, 'comments_count'))
                ?? $extractInt(data_get($item, 'comment_count'))
                ?? $extractInt(data_get($item, 'comments'))
                ?? 0;

            // shares
            $shares = $extractInt(data_get($item, 'details.share_count'))
                ?? $extractInt(data_get($item, 'values.share_count'))
                ?? $extractInt(data_get($item, 'share_count'))
                ?? $extractInt(data_get($item, 'shares'))
                ?? 0;

            $reactionTotal = is_numeric($reactionTotal) ? (int)$reactionTotal : 0;
            $comments = is_numeric($comments) ? (int)$comments : 0;
            $shares = is_numeric($shares) ? (int)$shares : 0;

            // compute engagement score
            $engagementViews = ($reactionTotal * 3) + ($comments * 5) + ($shares * 7);
            if ($engagementViews > 0) return ['views' => (int)$engagementViews, 'views_source' => 'api_engagement'];

            // final facebook fallback
            return ['views' => 1, 'views_source' => 'fallback'];
        }

        // NON-FACEBOOK: prefer explicit top-level view-like metrics
        $topLevelViewKeys = ['views','view_count','views_count','play_count','video_view_count','ig_play_count','watch_count','impressions','reach'];
        foreach ($topLevelViewKeys as $k) {
            $n = $extractInt(data_get($item, $k));
            if (is_numeric($n) && $n >= 0) {
                $source = in_array($k, ['play_count','video_view_count','ig_play_count']) ? 'api_play_count' : 'api_views';
                return ['views' => (int)$n, 'views_source' => $source];
            }
        }
        // nested statistics.viewCount
        $n = $extractInt(data_get($item, 'statistics.viewCount'));
        if (is_numeric($n)) return ['views' => (int)$n, 'views_source' => 'api_views'];

        // engagement-based estimate for other platforms (preserve Instagram formula behavior)
        $likes = $extractInt(data_get($item, 'likes') ?? data_get($item, 'like_count') ?? data_get($item, 'reactions') ?? data_get($item, 'reaction_count')) ?? 0;
        $comments = $extractInt(data_get($item, 'comments') ?? data_get($item, 'comment_count')) ?? 0;
        $shares = $extractInt(data_get($item, 'shares') ?? data_get($item, 'share_count')) ?? 0;
        $reactions = $extractInt(data_get($item, 'reactions') ?? data_get($item, 'reaction_count')) ?? 0;
        $engagementViews = ($likes * 3) + ($comments * 5) + $reactions + ($shares * 7);
        if ($engagementViews > 0) return ['views' => (int)$engagementViews, 'views_source' => 'api_engagement'];

        // RSS special estimate based on recency
        if ($platformLower === 'rss') {
            $publishedAt = data_get($item, 'published_at') ?? data_get($item, 'pubDate') ?? data_get($item, 'date') ?? null;
            $ageHours = 24;
            if ($publishedAt) {
                try { $ageHours = max(0, now()->diffInHours(new \Carbon\Carbon($publishedAt))); } catch (\Exception $e) { $ageHours = 24; }
            }
            $est = max(50, 1000 - ($ageHours * 20));
            return ['views' => (int)$est, 'views_source' => 'estimated_rss'];
        }

        return ['views' => 1, 'views_source' => 'fallback'];
    }

    // Direct YouTube Data API fetch: channels -> uploads playlist -> playlistItems
    private function fetchYouTubeItemsDirect(?string $channelId, ?string $apiKey, int $maxItems = 10): array
    {
        $items = [];
        $debug = [];
        try {
            if (empty($channelId) || empty($apiKey)) {
                $debug['debug_message'] = 'missing_channel_or_api_key';
                return ['items' => $items, 'debug' => $debug];
            }

            // 1) channels -> get uploads playlist id
            $chResp = Http::get('https://www.googleapis.com/youtube/v3/channels', ['part' => 'contentDetails', 'id' => $channelId, 'key' => $apiKey]);
            $debug['channel_http_status'] = $chResp->status();
            if (!$chResp->ok()) {
                $debug['error'] = 'channels_request_failed';
                $debug['debug_message'] = $chResp->body();
                return ['items' => $items, 'debug' => $debug];
            }
            $chJson = $chResp->json();
            $uploads = data_get($chJson, 'items.0.contentDetails.relatedPlaylists.uploads');
            $debug['uploads_playlist_id'] = $uploads;

            if (empty($uploads)) {
                $debug['debug_message'] = 'no_uploads_playlist_found';
                return ['items' => $items, 'debug' => $debug];
            }

            // 2) playlistItems -> get recent uploads
            $plResp = Http::get('https://www.googleapis.com/youtube/v3/playlistItems', ['part' => 'snippet,contentDetails', 'playlistId' => $uploads, 'maxResults' => min(25, max(1, $maxItems)), 'key' => $apiKey]);
            $debug['playlist_http_status'] = $plResp->status();
            if (!$plResp->ok()) {
                $debug['error'] = 'playlistItems_failed';
                $debug['debug_message'] = $plResp->body();
                return ['items' => $items, 'debug' => $debug];
            }
            $plJson = $plResp->json();
            $debug['playlist_total_results'] = data_get($plJson, 'pageInfo.totalResults');

            $rawItems = data_get($plJson, 'items', []);
            foreach ($rawItems as $ri) {
                $sn = data_get($ri, 'snippet', []);
                $videoId = data_get($sn, 'resourceId.videoId') ?? data_get($ri, 'contentDetails.videoId');
                $title = data_get($sn, 'title');
                $desc = data_get($sn, 'description');
                $thumb = data_get($sn, 'thumbnails.high.url') ?? data_get($sn, 'thumbnails.default.url');
                $published = data_get($sn, 'publishedAt');
                $url = $videoId ? 'https://www.youtube.com/watch?v=' . $videoId : null;

                $items[] = [
                    'id' => $videoId ?: null,
                    'title' => $title,
                    'caption' => $desc,
                    'url' => $url,
                    'thumbnail' => $thumb,
                    'img' => $thumb,
                    'published_at' => $published,
                    'source' => $channelId,
                    'platform' => 'YouTube',
                    'type' => 'youtube',
                    'videoId' => $videoId,
                ];
            }

            return ['items' => $items, 'debug' => $debug];
        } catch (\Exception $e) {
            $debug['error'] = $e->getMessage();
            $debug['debug_message'] = 'exception';
            return ['items' => $items, 'debug' => $debug];
        }
    }

    /**
     * Extract a direct image URL from various facebook provider shapes
     * Accepts scalar string (possibly JSON), array or object and returns direct image URL or null
     */
    private function extractFacebookPhotoImage($value): ?string
    {
        if (is_null($value)) return null;

        // If scalar string
        if (is_string($value)) {
            $s = trim($value);
            if ($s === '') return null;
            // direct URL
            if ($this->isValidImageUrl($s)) return $s;
            // try JSON decode
            $decoded = null;
            if (($s[0] === '{' || $s[0] === '[')) {
                $decoded = @json_decode($s, true);
                if (json_last_error() !== JSON_ERROR_NONE) $decoded = null;
            }
            if (is_array($decoded)) {
                // try common keys
                $cands = ['uri','url','src','image.uri','photo_image.uri','photo_image','image'];
                foreach ($cands as $k) {
                    $v = data_get($decoded, $k);
                    if (is_string($v) && $this->isValidImageUrl($v)) return trim($v);
                }
            }
            return null;
        }

        // If array or object
        if (is_array($value) || is_object($value)) {
            $arr = is_array($value) ? $value : (array)$value;
            $cands = ['uri','url','src','image.uri','photo_image.uri','photo_image','image','0.uri'];
            foreach ($cands as $k) {
                $v = data_get($arr, $k);
                if (is_string($v) && $this->isValidImageUrl($v)) return trim($v);
            }
            // if nested image structure
            if (isset($arr['photo_image']) && (is_array($arr['photo_image']) || is_object($arr['photo_image']))) {
                $v = data_get($arr, 'photo_image.uri') ?? data_get($arr, 'photo_image.url') ?? data_get($arr, 'photo_image.src');
                if (is_string($v) && $this->isValidImageUrl($v)) return trim($v);
            }
            if (isset($arr['image']) && (is_array($arr['image']) || is_object($arr['image']))) {
                $v = data_get($arr, 'image.uri') ?? data_get($arr, 'image.url') ?? data_get($arr, 'image.src');
                if (is_string($v) && $this->isValidImageUrl($v)) return trim($v);
            }
        }

        return null;
    }

    // Fetch posts for a Facebook media source via RapidAPI provider
    public function debugFacebook($id)
    {
        $key = config('services.rapidapi.key') ?: env('RAPIDAPI_KEY');
        $host = config('services.facebook.host') ?: env('FACEBOOK_API_HOST');
        $base = config('services.facebook.base_url') ?: env('FACEBOOK_API_BASE_URL');
        $endpointPath = config('services.facebook.posts_endpoint') ?: env('FACEBOOK_POSTS_ENDPOINT', '/get_facebook_page_posts_details_from_id');

        $headersUsed = ['host' => $host ?? null, 'has_key' => !empty($key)];

        // profile_id must be numeric
        $profileId = trim((string)($id ?? ''));
        if ($profileId === '' || !ctype_digit($profileId)) {
            return response()->json([
                'endpoint' => rtrim($base ?? '', '/') . $endpointPath,
                'params' => ['profile_id' => $profileId, 'timezone' => 'UTC'],
                'headers_used' => $headersUsed,
                'status' => null,
                'response_keys' => null,
                'response_preview' => null,
                'extracted_path' => null,
                'raw_count' => 0,
                'debug_message' => 'Facebook identifier must be numeric profile_id for facebook-scraper-api4.',
            ], 400);
        }

        if (empty($base) || empty($host)) {
            return response()->json([
                'endpoint' => rtrim($base ?? '', '/') . $endpointPath,
                'params' => ['profile_id' => $profileId, 'timezone' => 'UTC'],
                'headers_used' => $headersUsed,
                'status' => null,
                'response_keys' => null,
                'response_preview' => null,
                'extracted_path' => null,
                'raw_count' => 0,
                'debug_message' => 'missing_config',
            ], 400);
        }

        $endpoint = rtrim($base, '/') . $endpointPath;
        $params = ['profile_id' => $profileId, 'timezone' => 'UTC'];

        try {
            $resp = Http::withHeaders([
                'Content-Type' => 'application/json',
                'X-RapidAPI-Host' => $host,
                'X-RapidAPI-Key' => $key,
                'Accept' => 'application/json',
            ])->get($endpoint, $params);

            $status = $resp->status();
            $raw = $resp->body();
            $decoded = null;
            try { $decoded = $resp->json(); } catch (\Exception $e) { $decoded = null; }

            $paths = [
                'data.posts', 'data.items', 'data', 'posts', 'items', 'result.posts', 'result.items', 'response.posts', 'response.items'
            ];
            $extraction = ['items' => [], 'path' => null, 'raw' => $decoded];
            if (is_array($decoded)) $extraction = $this->extractItemsFromPayload($decoded, $paths);

            $responseKeys = is_array($decoded) ? array_keys($decoded) : null;
            $responsePreview = null;
            if (!empty($extraction['items'])) $responsePreview = array_slice($extraction['items'], 0, 3);

            return response()->json([
                'endpoint' => $endpoint,
                'params' => $params,
                'headers_used' => $headersUsed,
                'status' => $status,
                'response_keys' => $responseKeys,
                'response_preview' => $responsePreview,
                'extracted_path' => $extraction['path'] ?? null,
                'raw_count' => is_array($extraction['items']) ? count($extraction['items']) : 0,
                'raw_sample_keys' => is_array($extraction['items']) && !empty($extraction['items'][0]) ? array_keys((array)$extraction['items'][0]) : null,
                'raw_sample_preview' => is_array($extraction['items']) ? array_slice($extraction['items'], 0, 3) : null,
                'debug_message' => null,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'endpoint' => $endpoint,
                'params' => $params,
                'headers_used' => $headersUsed,
                'status' => 500,
                'response_keys' => null,
                'response_preview' => null,
                'extracted_path' => null,
                'raw_count' => 0,
                'raw_sample_keys' => null,
                'raw_sample_preview' => null,
                'debug_message' => 'Facebook fetch failed; check server logs.',
            ], 500);
        }
    }

    // Fetch posts for a Facebook media source via RapidAPI provider
    private function fetchFacebookItems($source)
    {
        try {
            $cacheKey = 'social.facebook.' . ($source->identifier ?? 'unknown');
            $ttl = config('services.facebook.cache_ttl', 1800);

            // quota guard: if previously detected monthly quota exceeded, avoid further requests
            // provider-specific quota guard
            $fbHost = config('services.facebook.host') ?: env('FACEBOOK_API_HOST');
            $quotaKey = 'facebook_quota_exceeded.' . md5($fbHost);
            if (Cache::get($quotaKey)) {
                \Log::warning('[social.facebook.quota_blocked]', ['identifier' => $source->identifier ?? null, 'host' => $fbHost]);
                // store debug message for live() consumption
                try { $this->fbDebugStore[$source->identifier ?? ''] = ['debug_message' => 'Facebook RapidAPI quota/provider blocked for current host.']; } catch (\Exception $e) {}
                return collect([]);
            }

            // return cached value if available
            $cached = Cache::get($cacheKey);
            if (!empty($cached)) {
                \Log::info('[social.facebook.cache.hit]', ['key' => $cacheKey]);
                return collect($cached);
            }

            $key = config('services.rapidapi.key') ?: env('RAPIDAPI_KEY');
            $host = config('services.facebook.host') ?: env('FACEBOOK_API_HOST');
            $base = config('services.facebook.base_url') ?: env('FACEBOOK_API_BASE_URL');
            $endpointPath = config('services.facebook.posts_endpoint') ?: env('FACEBOOK_POSTS_ENDPOINT', '/get_facebook_page_posts_details_from_id');
            // target total limit (configurable) vs per-request provider max
            $targetLimit = (int) (config('services.facebook.limit') ?: env('FACEBOOK_FETCH_LIMIT', 20));
            $targetLimit = max(1, $targetLimit);
            $perRequestLimit = 9; // provider max
            $requestLimit = min($perRequestLimit, $targetLimit);

            // For debugging/live, bypass stale cache
            try { Cache::forget($cacheKey); } catch (\Exception $e) {}

            // profile_id is stored in source->identifier and must be numeric
            $profileId = trim((string)($source->identifier ?? ''));
            if ($profileId === '' || !ctype_digit($profileId)) {
                \Log::warning('[social.facebook.invalid_identifier]', ['identifier' => $source->identifier]);
                try { $this->fbDebugStore[$source->identifier ?? ''] = ['debug_message' => 'Facebook identifier must be numeric profile_id for facebook-scraper-api4.']; } catch (\Exception $e) {}
                return collect([]);
            }

            if (empty($base) || empty($host) || empty($key)) {
                return collect([]);
            }

            // build endpoint and params for facebook-scraper-api4 provider
            $endpoint = rtrim($base, '/') . $endpointPath;
            $params = [
                'profile_id' => $profileId,
                'timezone' => 'UTC',
                'limit' => $requestLimit,
            ];

            $headers = [
                'Content-Type' => 'application/json',
                'X-RapidAPI-Host' => $host,
                'X-RapidAPI-Key' => $key,
                'Accept' => 'application/json',
            ];

            $triedWithoutLimit = false;
            $status = null; $raw = null; $decoded = null;
            // attempt request, if limit param causes 400, retry once without limit
            for ($attempt = 0; $attempt < 2; $attempt++) {
                try {
                    $resp = Http::withHeaders($headers)->get($endpoint, $params);
                    $status = $resp->status();
                    $raw = $resp->body();
                    try { $decoded = $resp->json(); } catch (\Exception $e) { $decoded = null; }
                } catch (\Exception $e) {
                    $status = 500; $raw = $e->getMessage(); $decoded = null;
                }

                $bodyLower = is_string($raw) ? strtolower($raw) : '';

                // detect limit-invalid responses specifically (do NOT set quota flag)
                $limitInvalid = (in_array($status, [400, 222], true) && (stripos($bodyLower, 'limit') !== false || stripos($bodyLower, 'invalid') !== false || stripos($bodyLower, 'unrecognized') !== false || stripos($bodyLower, 'unknown') !== false));
                if ($limitInvalid) {
                    // record clear debug and return empty without marking provider quota
                    $debugData = [
                        'endpoint' => $endpoint,
                        'params' => $params,
                        'http_status' => $status,
                        'response_keys' => is_array($decoded) ? array_keys($decoded) : null,
                        'response_preview' => is_string($raw) ? mb_substr($raw,0,1000) : null,
                        'extracted_path' => null,
                        'raw_count' => 0,
                        'debug_message' => 'Facebook limit invalid; provider max limit is 9.',
                        'target_limit' => $targetLimit,
                        'per_request_limit' => $perRequestLimit,
                        'request_limit' => $requestLimit,
                    ];
                    try { $this->fbDebugStore[$source->identifier ?? ''] = $debugData; } catch (\Exception $e) {}
                    \Log::warning('[social.facebook.limit_invalid]', ['identifier' => $source->identifier ?? null, 'status' => $status, 'request_limit' => $requestLimit]);
                    return collect([]);
                }

                // detect provider quota / subscription errors
                $quotaDetected = false;
                if (in_array($status, [429, 403], true)) $quotaDetected = true;
                if (stripos($bodyLower, 'quota') !== false || stripos($bodyLower, 'exceeded') !== false || stripos($bodyLower, 'not subscribed') !== false) $quotaDetected = true;
                if ($quotaDetected) {
                    try { Cache::put($quotaKey, true, now()->addHours(6)); } catch (\Exception $e) {}
                    \Log::warning('[social.facebook.quota_exceeded]', ['identifier' => $source->identifier ?? null, 'host' => $host, 'status' => $status]);
                    // record debug info and bail
                    $this->fbDebugStore[$source->identifier ?? ''] = [
                        'endpoint' => $endpoint,
                        'params' => $params,
                        'http_status' => $status,
                        'response_keys' => is_array($decoded) ? array_keys($decoded) : null,
                        'response_preview' => is_string($raw) ? mb_substr($raw,0,1000) : null,
                        'extracted_path' => null,
                        'raw_count' => 0,
                        'debug_message' => 'quota_or_subscription_error',
                        'target_limit' => $targetLimit,
                        'per_request_limit' => $perRequestLimit,
                        'request_limit' => $requestLimit,
                    ];
                    return collect([]);
                }

                // handle parameter error (limit not recognized) -> retry once without limit
                $limitError = ($status === 400) && (stripos($bodyLower, 'limit') !== false || stripos($bodyLower, 'unrecognized') !== false || stripos($bodyLower, 'unknown') !== false || stripos($bodyLower, 'invalid') !== false);
                if ($limitError && !$triedWithoutLimit && isset($params['limit'])) {
                    unset($params['limit']); $triedWithoutLimit = true; continue;
                }

                break;
            }

            // if non-200, record debug and return empty
            if ($status !== 200) {
                $this->fbDebugStore[$source->identifier ?? ''] = [
                    'endpoint' => $endpoint,
                    'params' => $params,
                    'http_status' => $status,
                    'response_keys' => is_array($decoded) ? array_keys($decoded) : null,
                    'response_preview' => is_string($raw) ? mb_substr($raw,0,1000) : null,
                    'extracted_path' => null,
                    'raw_count' => 0,
                    'debug_message' => 'non_200_response',
                    'target_limit' => $targetLimit,
                    'per_request_limit' => $perRequestLimit,
                    'request_limit' => $requestLimit,
                ];
                \Log::warning('[trending.fetchFacebookItems] provider request failed', ['status' => $status, 'source' => $source->identifier]);
                return collect([]);
            }

            $payload = $decoded ?? null;
            $paths = [
                'data.posts', 'data.items', 'data', 'posts', 'items', 'result.posts', 'result.items', 'response.posts', 'response.items'
            ];
            $extraction = ['items' => [], 'path' => null, 'raw' => $payload];
            if (is_array($payload)) $extraction = $this->extractItemsFromPayload($payload, $paths);

            $rawItems = $extraction['items'] ?? [];

            $responseKeys = is_array($payload) ? array_keys($payload) : null;
            $rawSamplePreview = is_array($rawItems) ? array_slice($rawItems, 0, 3) : null;
            $rawSampleKeys = (is_array($rawSamplePreview) && !empty($rawSamplePreview[0]) && is_array($rawSamplePreview[0])) ? array_keys((array)$rawSamplePreview[0]) : null;
            $responsePreviewStr = null;
            try { $rp = is_array($payload) ? json_encode($payload) : (is_string($payload) ? $payload : null); if ($rp !== null) $responsePreviewStr = mb_substr($rp,0,1000); } catch (\Exception $e) { $responsePreviewStr = null; }

            $debugData = [
                'endpoint' => $endpoint,
                'params' => $params,
                'http_status' => $status,
                'response_keys' => $responseKeys,
                'response_preview' => $responsePreviewStr,
                'extracted_path' => $extraction['path'] ?? null,
                'raw_count' => is_array($rawItems) ? count($rawItems) : 0,
                'raw_sample_keys' => $rawSampleKeys,
                'raw_sample_preview' => $rawSamplePreview,
                'debug_message' => null,
                'target_limit' => $targetLimit,
                'per_request_limit' => $perRequestLimit,
                'request_limit' => $requestLimit,
            ];

            \Log::info('[social.facebook.fetch_debug]', ['identifier' => $source->identifier, 'debug' => $debugData]);
            try { $this->fbDebugStore[$source->identifier ?? ''] = $debugData; } catch (\Exception $e) {}

            try { Cache::put($cacheKey, $rawItems, $ttl); } catch (\Exception $e) {}
            return collect($rawItems);
        } catch (\Exception $e) {
            \Log::warning('[trending.fetchFacebookItems] exception', ['error' => $e->getMessage(), 'source' => $source->identifier]);
            $cacheKey = 'social.facebook.' . ($source->identifier ?? 'unknown');
            $stale = Cache::get($cacheKey);
            if (!empty($stale)) {
                \Log::warning('[social.facebook.cache.fallback]', ['key' => $cacheKey, 'error' => $e->getMessage()]);
                return collect($stale);
            }
            return collect([]);
        }
    }

    // Fetch posts for an Instagram media source via RapidAPI provider
    private function fetchInstagramItems($source)
    {
        try {
            $username = trim((string)($source->identifier ?? ''));
            $cacheKey = 'social.instagram.full_posts.' . $username;
            $ttl = (int)(config('services.instagram.cache_ttl', 3600));

            // validate username
            if (empty($username) || preg_match('/\s+/', $username) || strpos($username, '@') !== false) {
                \Log::warning('Instagram identifier must be username without @ and without spaces.', ['identifier' => $source->identifier]);
                return collect([]);
            }

            // quota guard
            $host = config('services.instagram.host') ?: env('INSTAGRAM_API_HOST');
            $quotaKey = 'instagram_quota_exceeded.' . md5($host);
            if (Cache::get($quotaKey)) {
                \Log::warning('[social.instagram.quota_blocked]', ['username' => $username]);
                return collect([]);
            }

            // cache the raw API extraction to avoid repeated RapidAPI calls
            $cached = Cache::remember($cacheKey, $ttl, function() use ($username, $source) {
                $key = config('services.instagram.key') ?: config('services.rapidapi.key') ?: env('RAPIDAPI_KEY');
                $host = config('services.instagram.host') ?: env('INSTAGRAM_API_HOST');
                $base = config('services.instagram.base_url') ?: env('INSTAGRAM_API_BASE_URL');
                $endpointPath = config('services.instagram.full_posts_endpoint') ?: env('INSTAGRAM_FULL_POSTS_ENDPOINT', '/api/v1/full-posts');
                $limit = (int)(config('services.instagram.limit') ?: env('INSTAGRAM_FULL_POSTS_LIMIT', 20));

                if (empty($base) || empty($host) || empty($key)) {
                    return [];
                }

                $endpoint = rtrim($base, '/') . $endpointPath;
                $params = ['username' => $username, 'limit' => $limit];

                try {
                    $resp = Http::withHeaders([
                        'Content-Type' => 'application/json',
                        'X-RapidAPI-Host' => $host,
                        'X-RapidAPI-Key' => $key,
                        'Accept' => 'application/json',
                    ])->get($endpoint, $params);

                    $status = $resp->status();
                    $raw = $resp->body();
                    $decoded = null;
                    try { $decoded = $resp->json(); } catch (\Exception $e) { $decoded = null; }

                    // extract posts using helper early so we can log a small summary (avoid logging full body)
                    $paths = [
                        'data.items', 'data.posts', 'data', 'items', 'posts', 'result.items', 'response.items'
                    ];
                    $extraction = ['items' => [], 'path' => null, 'raw' => $decoded];
                    if (is_array($decoded)) $extraction = $this->extractItemsFromPayload($decoded, $paths);

                    $responseKeys = is_array($decoded) ? array_keys($decoded) : null;
                    $rawCount = is_array($extraction['items']) ? count($extraction['items']) : 0;
                    $rawSamplePreview = is_array($extraction['items']) ? array_slice($extraction['items'], 0, 3) : null;
                    $rawSampleKeys = (is_array($rawSamplePreview) && !empty($rawSamplePreview[0]) && is_array($rawSamplePreview[0])) ? array_keys((array)$rawSamplePreview[0]) : null;
                    $sampleTitle = null; $sampleCaption = null; $sampleViews = null;
                    if (is_array($rawSamplePreview) && !empty($rawSamplePreview[0])) {
                        $sp = (array)$rawSamplePreview[0];
                        $sampleCaption = data_get($sp, 'caption') ?? data_get($sp, 'caption.text') ?? data_get($sp, 'text') ?? data_get($sp, 'title') ?? null;
                        $sampleTitle = is_string($sampleCaption) ? (mb_substr($sampleCaption, 0, 120)) : null;
                        $sampleViews = data_get($sp, 'view_count') ?? data_get($sp, 'views') ?? data_get($sp, 'play_count') ?? data_get($sp, 'video_view_count') ?? data_get($sp, 'ig_play_count') ?? null;
                    }

                    \Log::info('[debug.instagram.response.summary]', [
                        'username' => $username,
                        'status' => $status,
                        'response_keys' => $responseKeys,
                        'raw_count' => $rawCount,
                        'extracted_path' => $extraction['path'] ?? null,
                        'sample_keys' => $rawSampleKeys,
                        'sample_title' => $sampleTitle,
                        'sample_caption' => is_string($sampleCaption) ? mb_substr($sampleCaption, 0, 200) : null,
                        'sample_views' => is_numeric($sampleViews) ? (int)$sampleViews : $sampleViews,
                    ]);

                    // detect quota
                    $bodyLower = is_string($raw) ? strtolower($raw) : '';
                    $quotaDetected = false;
                    if (in_array($status, [429, 403], true)) $quotaDetected = true;
                    if (stripos($bodyLower, 'quota') !== false || stripos($bodyLower, 'exceeded') !== false) $quotaDetected = true;
                    if (!$quotaDetected && is_array($decoded)) {
                        $flat = json_encode($decoded);
                        if ($flat && stripos($flat, 'quota') !== false) $quotaDetected = true;
                    }
                        if ($quotaDetected) {
                            try {
                                $quotaKey = 'instagram_quota_exceeded.' . md5($host);
                                Cache::put($quotaKey, true, now()->addHours(6));
                            } catch (\Exception $e) {}
                            \Log::warning('[social.instagram.quota_exceeded]', ['username' => $username, 'status' => $status]);
                            return [];
                        }

                    // extract posts using helper
                    $paths = [
                        'data.items', 'data.posts', 'data', 'items', 'posts', 'result.items', 'response.items'
                    ];
                    $extraction = ['items' => [], 'path' => null, 'raw' => $decoded];
                    if (is_array($decoded)) $extraction = $this->extractItemsFromPayload($decoded, $paths);

                    return is_array($extraction['items']) ? $extraction['items'] : [];
                } catch (\Exception $e) {
                    \Log::warning('[trending.fetchInstagramItems] exception', ['error' => $e->getMessage(), 'username' => $username]);
                    return [];
                }
            });

            return collect($cached ?? []);
        } catch (\Exception $e) {
            \Log::warning('[trending.fetchInstagramItems] exception', ['error' => $e->getMessage(), 'source' => $source->identifier]);
            return collect([]);
        }
    }
}
