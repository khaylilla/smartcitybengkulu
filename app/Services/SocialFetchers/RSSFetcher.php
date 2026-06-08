<?php

namespace App\Services\SocialFetchers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RSSFetcher
{
    // $feeds: array of ['url' => '...', 'name' => '...'] or plain url strings
    public function fetchFeeds(array $feeds = [], ?string $keyword = null, $maxItemsPerFeed = null)
    {
        $out = [];
        Log::info('[rss.fetch] start', ['feeds_count' => count($feeds), 'keyword' => $keyword, 'maxItemsPerFeed' => $maxItemsPerFeed]);
        foreach ($feeds as $f) {
            $url = is_array($f) ? ($f['url'] ?? null) : $f;
            $sourceName = is_array($f) ? ($f['name'] ?? null) : null;
            if (!$url) continue;

            try {
                $resp = Http::timeout(10)->get($url);
                if (!$resp->ok()) {
                    Log::warning('[rss.fetch] http error', ['url' => $url, 'status' => $resp->status()]);
                    continue;
                }

                $body = (string)$resp->body();
                if (trim($body) === '') {
                    Log::warning('[rss.fetch] empty body', ['url' => $url]);
                    continue;
                }

                try {
                    $xml = simplexml_load_string($body, 'SimpleXMLElement', LIBXML_NOCDATA);
                } catch (\Exception $e) {
                    Log::error('[rss.fetch] xml parse failed', ['url' => $url, 'error' => $e->getMessage(), 'snippet' => substr($body,0,500)]);
                    continue;
                }
                if (!$xml) {
                    Log::warning('[rss.fetch] xml empty after parse', ['url' => $url, 'snippet' => substr($body,0,500)]);
                    continue;
                }

                $items = [];
                if (isset($xml->channel->item)) {
                    $items = $xml->channel->item;
                } elseif (isset($xml->entry)) {
                    $items = $xml->entry; // atom
                }

                $count = 0;
                foreach ($items as $it) {
                    // if a positive maxItemsPerFeed is provided, enforce it; otherwise iterate all items
                    if (is_int($maxItemsPerFeed) && $maxItemsPerFeed > 0 && $count >= $maxItemsPerFeed) break;
                    $title = (string)($it->title ?? $it->children('http://www.w3.org/2005/Atom')->title ?? '');
                    if ($keyword && stripos($title, $keyword) === false) continue;

                    $link = '';
                    if (isset($it->link)) {
                        $linkAttr = $it->link->attributes();
                        $link = (string)($linkAttr->href ?? $it->link);
                    }
                    if (!$link && isset($it->guid)) $link = (string)$it->guid;
                    if (!$link) $link = (string)($it->link ?? '');

                    $description = (string)($it->description ?? $it->children('http://www.w3.org/2005/Atom')->summary ?? '');

                    // try find image from enclosure or media:content or inline img
                    $img = null;
                    if (isset($it->enclosure) && $it->enclosure->attributes()) {
                        $img = (string)$it->enclosure->attributes()->url;
                    }
                    if (!$img && isset($it->children('http://search.yahoo.com/mrss/')->content)) {
                        $mc = $it->children('http://search.yahoo.com/mrss/')->content;
                        $img = (string)$mc->attributes()->url;
                    }
                    if (!$img) {
                        if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $description, $m)) {
                            $img = $m[1];
                        }
                        // try to scrape og:image from the article page when not available in feed
                        if (!$img && $link) {
                            try {
                                $pg = Http::timeout(6)->get($link);
                                if ($pg->ok()) {
                                    $html = (string)$pg->body();
                                    if (preg_match('/<meta\s+property=["\']og:image["\']\s+content=["\']([^"\']+)["\']/i', $html, $mm)) {
                                        $img = $mm[1];
                                        Log::info('[rss.fetch] scraped og:image', ['page' => $link, 'img' => $img]);
                                    }
                                }
                            } catch (\Exception $e) {
                                Log::warning('[rss.fetch] og:image scrape failed', ['page' => $link, 'error' => $e->getMessage()]);
                            }
                        }
                    }

                    $pub = null;
                    if (isset($it->pubDate)) {
                        $pub = (string)$it->pubDate;
                    } elseif (isset($it->children('http://www.w3.org/2005/Atom')->updated)) {
                        $pub = (string)$it->children('http://www.w3.org/2005/Atom')->updated;
                    }

                    $out[] = [
                        'platform' => 'RSS',
                        'caption' => $title,
                        'title' => $title,
                        'img' => $img,
                        'video' => null,
                        'url' => $link,
                        'author' => $sourceName ?: (string)($xml->channel->title ?? ''),
                        'published_at' => $pub,
                        'source' => $sourceName ?: (string)($xml->channel->title ?? ''),
                    ];

                    $count++;
                }
                Log::info('[rss.fetch] feed items parsed', ['url' => $url, 'name' => $sourceName, 'items' => $count]);
            } catch (\Exception $e) {
                Log::error('[rss.fetch] exception', ['url' => $url, 'error' => $e->getMessage()]);
                continue;
            }
        }

        Log::info('[rss.fetch] finished', ['total_items' => count($out)]);
        return $out;
    }
}
