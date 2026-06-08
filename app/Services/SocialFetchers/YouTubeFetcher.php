<?php

namespace App\Services\SocialFetchers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class YouTubeFetcher
{
    protected $apiKey;

    public function __construct($apiKey = null)
    {
        $this->apiKey = $apiKey ?: env('YOUTUBE_API_KEY');
    }

    // Fetch recent videos for multiple channel identifiers (channelId or channel URL)
    public function fetchTrending(array $identifiers = [], ?string $keyword = null, $maxPerChannel = null)
    {
        $out = [];
        // debug: log whether apiKey is present (mask the key head)
        Log::info('[youtube.fetch] apiKey_debug', ['present' => !empty($this->apiKey), 'key_head' => $this->apiKey ? substr($this->apiKey,0,8) : null]);
        if (empty($this->apiKey)) {
            Log::warning('[youtube.fetch] missing api key');
            return $out;
        }
        if (empty($identifiers)) return $out;

        foreach ($identifiers as $ident) {
            Log::info('[youtube.fetch] processing identifier', ['ident' => $ident]);
            $channelId = $this->normalizeChannelId($ident);
            if (!$channelId) {
                // attempt best-effort resolution: try channels.list by forUsername
                $maybe = $this->attemptResolveChannel($ident);
                if ($maybe) {
                    $channelId = $maybe;
                    Log::info('[youtube.fetch] resolved channelId', ['ident' => $ident, 'channelId' => $channelId]);
                } else {
                    Log::warning('[youtube.fetch] could not normalize identifier', ['ident' => $ident]);
                    continue;
                }
            }

            $params = [
                'part' => 'snippet',
                'channelId' => $channelId,
                'order' => 'date',
                'type' => 'video',
                'key' => $this->apiKey,
            ];

            if (is_int($maxPerChannel) && $maxPerChannel > 0) {
                $params['maxResults'] = $maxPerChannel;
            } else {
                $params['maxResults'] = 50;
            }

            // caching per channel to reduce quota usage
            $cacheKey = 'youtube_trending_' . md5($channelId);
            $items = null;
            try {
                if (Cache::has($cacheKey)) {
                    $items = Cache::get($cacheKey);
                    Log::info('[youtube.fetch] cache hit', ['channelId' => $channelId, 'cached_items' => is_array($items) ? count($items) : 0]);
                } else {
                    $resp = Http::timeout(8)->get('https://www.googleapis.com/youtube/v3/search', $params);
                    if (!$resp->ok()) {
                        Log::warning('[youtube.fetch] non-ok response', ['channelId' => $channelId, 'status' => $resp->status(), 'body_snippet' => substr((string)$resp->body(),0,500)]);
                        continue;
                    }
                    $data = $resp->json();
                    $items = $data['items'] ?? [];
                    Log::info('[youtube.fetch] api items count', ['channelId' => $channelId, 'items' => count($items)]);
                    // cache items for 600 seconds
                    try {
                        Cache::put($cacheKey, $items, 600);
                        Log::info('[youtube.fetch] cached items', ['channelId' => $channelId, 'cached_items' => count($items), 'ttl' => 600]);
                    } catch (\Exception $e) {
                        Log::warning('[youtube.fetch] cache put failed', ['channelId' => $channelId, 'error' => $e->getMessage()]);
                    }
                }
            } catch (\Exception $e) {
                Log::error('[youtube.fetch] http or cache failed', ['channelId' => $channelId, 'error' => $e->getMessage()]);
                continue;
            }

            foreach ($items as $item) {
                $snippet = $item['snippet'] ?? [];
                $title = $snippet['title'] ?? '';
                if ($keyword && stripos($title, $keyword) === false) continue;

                $videoId = $item['id']['videoId'] ?? null;
                $videoUrl = $videoId ? "https://www.youtube.com/watch?v={$videoId}" : null;
                $thumb = $snippet['thumbnails']['high']['url'] ?? ($snippet['thumbnails']['default']['url'] ?? null);

                $out[] = [
                    'platform' => 'YouTube',
                    'caption' => $title,
                    'title' => $title,
                    'img' => $thumb,
                    'video' => $videoUrl,
                    'url' => $videoUrl,
                    'author' => $snippet['channelTitle'] ?? null,
                    'published_at' => $snippet['publishedAt'] ?? null,
                    'source' => $snippet['channelTitle'] ?? null,
                ];
            }
        }

        return $out;
    }

    protected function normalizeChannelId(string $ident)
    {
        $ident = trim($ident);
        // If looks like full channel URL containing /channel/ID
        if (preg_match('#channel/([A-Za-z0-9_-]{24,})#', $ident, $m)) return $m[1];
        // If already starts with UC (common channel id)
        if (strpos($ident, 'UC') === 0) return $ident;
        // If it's a full URL with /user/username or @handle, try to return null (requires extra lookup)
        // For simplicity, we don't attempt username->channelId resolution here.
        return null;
    }

    // Public helper to resolve an identifier to a channelId if possible
    public function resolveChannelId(string $ident)
    {
        $ident = trim($ident ?: '');
        if (empty($ident)) return null;

        // direct normalize
        $id = $this->normalizeChannelId($ident);
        if ($id) return $id;

        // attempt resolution via API (username or @handle)
        return $this->attemptResolveChannel($ident);
    }

    protected function attemptResolveChannel(string $ident)
    {
        // Try common patterns: /user/username or plain username or @handle
        $ident = trim($ident);
        if (preg_match('#/user/([A-Za-z0-9_-]+)#', $ident, $m)) {
            $username = $m[1];
        } elseif (preg_match('#@([A-Za-z0-9_-]+)#', $ident, $m)) {
            $username = $m[1];
        } else {
            // maybe plain username
            $username = (strpos($ident, 'youtube.com') === false && strpos($ident, 'http') === false) ? $ident : null;
        }

        if (empty($username)) return null;

        if (empty($this->apiKey)) return null;

        try {
            $resp = Http::timeout(8)->get('https://www.googleapis.com/youtube/v3/channels', [
                'part' => 'id',
                'forUsername' => $username,
                'key' => $this->apiKey,
            ]);
            if ($resp->ok()) {
                $d = $resp->json();
                if (!empty($d['items'][0]['id'])) return $d['items'][0]['id'];
            }
        } catch (\Exception $e) {
            Log::error('[youtube.fetch] channel resolve failed', ['username' => $username, 'error' => $e->getMessage()]);
        }

        return null;
    }
}
