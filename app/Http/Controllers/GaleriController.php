<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Galeri;
use App\Models\MediaSource;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

class GaleriController extends Controller
{
    public function store(Request $request)
    {
        // relax URL validation to accept various formats (we'll normalize later)
        $request->validate([
            'judul' => 'required|string|max:255',
            'tipe' => 'required|in:foto,video',
            'thumbnail_type' => 'required|in:url,file',
            // allow relative storage paths or external URLs
            'thumbnail_url' => 'nullable|string',
            'link' => 'nullable|string',
            'link_url' => 'nullable|string',
            'videoUrl' => 'nullable|string',
            'video_url' => 'nullable|string',
            'thumbnail_file' => 'nullable|file|image|max:5120',
            'deskripsi' => 'nullable|string',
            'posting_date' => 'nullable|date',
        ]);

        // quick developer dump: pass ?debug=1 to see incoming payload
        if ($request->boolean('debug')) {
            dd($request->all());
        }

        $data = $request->only(['judul','deskripsi','tipe','posting_date','link','link_url']);
        $data['thumbnail_type'] = $request->input('thumbnail_type', 'url');

        if ($data['thumbnail_type'] === 'url') {
            $data['thumbnail_url'] = $request->input('thumbnail_url');
            $data['thumbnail_path'] = null;
        } else {
            $file = $request->file('thumbnail_file');
            if ($file) {
                $path = $file->store('galeri', 'public');
                $data['thumbnail_path'] = $path;
                $data['thumbnail_url'] = null;
            }
        }

        $data['user_id'] = Auth::id();

        // determine link: prefer explicit link, fallback to legacy link_url, then to videoUrl/video_url
        $link = $request->input('link') ?? $request->input('link_url') ?? $request->input('videoUrl') ?? $request->input('video_url') ?? null;
        if ($link) {
            // normalize scheme if missing
            if (!preg_match('/^https?:\/\//i', $link)) {
                $link = 'https://' . ltrim($link, '/');
            }
            $data['link'] = $link;

            // auto-detect YouTube links and force type to 'video'
            if (stripos($link, 'youtube.com') !== false || stripos($link, 'youtu.be') !== false) {
                $data['tipe'] = 'video';
            }
        } else {
            $data['link'] = null;
        }

        $item = Galeri::create($data);

        // build public thumbnail URL
        $publicThumb = null;
        if ($item->thumbnail_path) {
            $publicThumb = asset('storage/' . $item->thumbnail_path);
        } elseif ($item->thumbnail_url) {
            $publicThumb = $item->thumbnail_url;
        }

        $arr = $item->toArray();
        $arr['thumbnail'] = $publicThumb;
        $arr['link'] = $item->link ?? ($item->link_url ?? null);

        return response()->json(['success' => true, 'data' => $arr], 201);
    }

    public function update(Request $request, $id)
    {
        $item = Galeri::findOrFail($id);

        // relax validation to accept various URL formats; normalize later
        $request->validate([
            'judul' => 'required|string|max:255',
            'tipe' => 'required|in:foto,video',
            'thumbnail_type' => 'required|in:url,file',
            // allow relative storage paths or external URLs
            'thumbnail_url' => 'nullable|string',
            'link' => 'nullable|string',
            'link_url' => 'nullable|string',
            'videoUrl' => 'nullable|string',
            'video_url' => 'nullable|string',
            'thumbnail_file' => 'nullable|file|image|max:5120',
            'deskripsi' => 'nullable|string',
            'posting_date' => 'nullable|date',
        ]);

        $data = $request->only(['judul','deskripsi','tipe','posting_date','link','link_url']);
        $data['thumbnail_type'] = $request->input('thumbnail_type', 'url');

        if ($data['thumbnail_type'] === 'url') {
            $data['thumbnail_url'] = $request->input('thumbnail_url');
            // delete old file if existed
            if ($item->thumbnail_path) {
                Storage::disk('public')->delete($item->thumbnail_path);
                $data['thumbnail_path'] = null;
            }
        } else {
            $file = $request->file('thumbnail_file');
            if ($file) {
                // delete previous
                if ($item->thumbnail_path) {
                    Storage::disk('public')->delete($item->thumbnail_path);
                }
                $path = $file->store('galeri', 'public');
                $data['thumbnail_path'] = $path;
                $data['thumbnail_url'] = null;
            }
        }

        // developer debug: dump payload when ?debug=1 present
        if ($request->boolean('debug')) {
            dd($request->all());
        }

        // prefer explicit link fields, but accept videoUrl as input and normalize
        $link = $request->input('link') ?? $request->input('link_url') ?? $request->input('videoUrl') ?? $request->input('video_url') ?? null;
        if ($link) {
            if (!preg_match('/^https?:\/\//i', $link)) {
                $link = 'https://' . ltrim($link, '/');
            }
            $data['link'] = $link;

            // auto-detect YouTube links and force type to 'video'
            if (stripos($link, 'youtube.com') !== false || stripos($link, 'youtu.be') !== false) {
                $data['tipe'] = 'video';
            }
        }

        $item->update($data);

        // refresh model and build public thumbnail URL
        $item->refresh();
        $publicThumb = null;
        if ($item->thumbnail_path) {
            $publicThumb = asset('storage/' . $item->thumbnail_path);
        } elseif ($item->thumbnail_url) {
            $publicThumb = $item->thumbnail_url;
        }

        $arr = $item->toArray();
        $arr['thumbnail'] = $publicThumb;
        $arr['link'] = $item->link ?? ($item->link_url ?? null);

        return response()->json(['success' => true, 'data' => $arr]);
    }

    public function destroy($id)
    {
        $item = Galeri::findOrFail($id);
        if ($item->thumbnail_path) {
            Storage::disk('public')->delete($item->thumbnail_path);
        }
        $item->delete();
        return response()->json(['success' => true]);
    }

    // Return list of galeri items for frontend
    public function index(Request $request)
    {
        $items = Galeri::latest()->get()->map(function($it){
            $arr = $it->toArray();
            if ($it->thumbnail_path) {
                $arr['thumbnail'] = asset('storage/' . $it->thumbnail_path);
            } elseif ($it->thumbnail_url) {
                $arr['thumbnail'] = $it->thumbnail_url;
            } else {
                $arr['thumbnail'] = asset('images/placeholder.png');
            }
            // include link (fall back to legacy link_url)
            $arr['link'] = $it->link ?? ($it->link_url ?? null);
            // expose `type` for frontend (Alpine) convenience
            $arr['type'] = $it->tipe;
            return $arr;
        });
        return response()->json(['data' => $items]);
    }

    // Return live items collected from mediasources (RSS and YouTube feeds)
    public function live(Request $request)
    {
        $results = [];
        $sources = MediaSource::orderBy('platform')->get();

        foreach ($sources as $src) {
            $platform = strtolower($src->platform ?: 'rss');
            $identifier = $src->identifier ?: '';
            // If the mediasource identifier itself is an image URL (or data URI), include it
            if ($identifier && (preg_match('/\.(jpg|jpeg|png|gif|webp|bmp|svg)$/i', parse_url($identifier, PHP_URL_PATH) ?? '') || preg_match('/^data:image\//', $identifier))) {
                try {
                    $external_id = $identifier;
                    $is_added = Galeri::where('thumbnail_url', $identifier)->orWhere('judul', $src->name)->exists();
                    $results[] = [
                        'id' => 'msimg_' . $src->id . '_' . md5($identifier),
                        'title' => $src->name ?: 'Media Source Image',
                        'thumbnail' => $identifier,
                        'type' => 'foto',
                        'source' => $src->name ?: $src->identifier,
                        'source_identifier' => $src->identifier,
                        'media_source_id' => $src->id,
                        'published_at' => null,
                        'external_id' => $external_id,
                        'is_added' => $is_added,
                        'link' => $identifier,
                    ];
                } catch (\Exception $e) {
                    // ignore image fallback errors and continue processing feeds
                }
            }
            try {
                if ($platform === 'youtube' || stripos($identifier, 'UC') === 0) {
                    // YouTube channel feed (no API key) - use channel uploads feed
                    $feedUrl = 'https://www.youtube.com/feeds/videos.xml?channel_id=' . urlencode($identifier);
                    $raw = @file_get_contents($feedUrl);
                    if (!$raw) continue;
                    $xml = @simplexml_load_string($raw, 'SimpleXMLElement', LIBXML_NOCDATA);
                    if (!$xml) continue;
                    $ns = $xml->getNamespaces(true);
                    $count = 0;
                    foreach ($xml->entry as $entry) {
                        if ($count++ > 19) break;
                        $videoId = (string) ($entry->children('http://www.youtube.com/xml/schemas/2015')->videoId ?? '');
                        if (!$videoId) {
                            // try parsing id element
                            $idText = (string) $entry->id;
                            $parts = explode(':', $idText);
                            $videoId = end($parts);
                        }
                        $title = (string) $entry->title;
                        $published = (string) $entry->published ?? (string) $entry->children()->published;
                        $thumbnail = '';
                        // media:group -> media:thumbnail
                        if (isset($entry->children('http://search.yahoo.com/mrss/')->group->thumbnail)) {
                            $thumbnail = (string) $entry->children('http://search.yahoo.com/mrss/')->group->thumbnail->attributes()->url ?? '';
                        }
                        if (!$thumbnail && isset($entry->children('http://search.yahoo.com/mrss/')->thumbnail)) {
                            $thumbnail = (string) $entry->children('http://search.yahoo.com/mrss/')->thumbnail->attributes()->url ?? '';
                        }
                        if (!$thumbnail) {
                            $thumbnail = 'https://img.youtube.com/vi/' . $videoId . '/hqdefault.jpg';
                        }

                        $external_id = $videoId;
                        $is_added = Galeri::where('judul', $title)->orWhere('thumbnail_url', $thumbnail)->exists();

                        // ensure thumbnail is an image; otherwise fall back to source identifier favicon
                        if ($thumbnail && !preg_match('/\.(jpg|jpeg|png|gif|webp|bmp|svg)$/i', parse_url($thumbnail, PHP_URL_PATH) ?? '')) {
                            // keep youtube thumbnails as they are constructed above; others may not be images
                        }

                        $results[] = [
                            'id' => $platform . '_' . $src->id . '_' . $external_id,
                            'title' => $title,
                            'thumbnail' => $thumbnail,
                            'type' => 'video',
                            'source' => $src->name ?: $src->identifier,
                            'source_identifier' => $src->identifier,
                            'media_source_id' => $src->id,
                            'published_at' => $published,
                            'external_id' => $external_id,
                            'is_added' => $is_added,
                            'link' => 'https://www.youtube.com/watch?v=' . $videoId,
                        ];
                    }
                } else {
                    // treat as RSS
                    $feedUrl = $identifier;
                    $raw = @file_get_contents($feedUrl);
                    if (!$raw) continue;
                    $xml = @simplexml_load_string($raw, 'SimpleXMLElement', LIBXML_NOCDATA);
                    if (!$xml) continue;
                    $items = $xml->channel->item ?? $xml->entry ?? null;
                    if (!$items) continue;
                    $count = 0;

                    // limit scraping og:image per source to avoid excessive requests
                    $scrapeLimit = 12;
                    $scrapedCount = 0;

                    foreach ($items as $it) {
                        if ($count++ > 19) break;
                        $title = (string) ($it->title ?? '');
                        $link = (string) ($it->link ?? '');
                        $pub = (string) ($it->pubDate ?? $it->published ?? '');
                        $thumb = '';
                        // enclosure
                        if (isset($it->enclosure) && isset($it->enclosure->attributes()->url)) {
                            $thumb = (string) $it->enclosure->attributes()->url;
                        }
                        // media:thumbnail
                        $namespaces = $it->getNameSpaces(true);
                        if (isset($namespaces['media'])) {
                            $media = $it->children($namespaces['media']);
                            if (isset($media->thumbnail) && isset($media->thumbnail->attributes()->url)) {
                                $thumb = (string) $media->thumbnail->attributes()->url;
                            }
                        }

                        // try to extract image from description (img tag) if present
                        if (!$thumb) {
                            $desc = (string) ($it->description ?? $it->content ?? '');
                            if ($desc) {
                                if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $desc, $m)) {
                                    $thumb = $m[1];
                                }
                            }
                        }

                        // attempt og:image scraping for up to $scrapeLimit items per source
                        // follow priority: enclosure/media -> description <img> -> og:image (scraping)
                        if (!$thumb && $link) {
                            try {
                                $cacheKey = 'thumb_' . md5($link);
                                $ogThumb = null;

                                // if cached, use cached value (no network)
                                if (Cache::has($cacheKey)) {
                                    $ogThumb = Cache::get($cacheKey);
                                } else {
                                    // only perform network fetch when under scrape limit
                                    if ($scrapedCount < $scrapeLimit) {
                                        try {
                                            $ogThumb = Cache::remember($cacheKey, 3600, function() use ($link) {
                                                try {
                                                    $resp = Http::timeout(5)->get($link);
                                                    if ($resp->ok()) {
                                                        $html = $resp->body();
                                                        if (preg_match('/<meta[^>]+property=["\']og:image["\'][^>]*content=["\']([^"\']+)["\']/i', $html, $matches) || preg_match('/<meta[^>]*content=["\']([^"\']+)["\'][^>]*property=["\']og:image["\']/i', $html, $matches)) {
                                                            return $matches[1];
                                                        }
                                                    }
                                                } catch (\Throwable $e) {
                                                    // fallback to file_get_contents if Http facade fails
                                                    try {
                                                        $html = @file_get_contents($link);
                                                        if ($html && preg_match('/<meta[^>]+property=["\']og:image["\'][^>]*content=["\']([^"\']+)["\']/i', $html, $matches2)) {
                                                            return $matches2[1];
                                                        }
                                                    } catch (\Throwable $e) {
                                                        // ignore
                                                    }
                                                }
                                                return null;
                                            });
                                        } catch (\Throwable $e) {
                                            $ogThumb = null;
                                        }
                                        $scrapedCount++;
                                        // small polite delay after network scrape
                                        usleep(100000);
                                    }
                                }

                                if ($ogThumb) {
                                    $thumb = $ogThumb;
                                }
                            } catch (\Exception $e) {
                                // ignore scraping errors and continue
                            }
                        }

                        $external_id = $link ?: md5($title . $pub);
                        $is_added = Galeri::where('judul', $title)->orWhere('thumbnail_url', $thumb)->exists();

                        $results[] = [
                            'id' => 'rss_' . $src->id . '_' . md5($external_id),
                            'title' => $title,
                            'thumbnail' => $thumb,
                            'type' => 'foto',
                            'source' => $src->name ?: $src->identifier,
                            'source_identifier' => $src->identifier,
                            'media_source_id' => $src->id,
                            'published_at' => $pub,
                            'external_id' => $external_id,
                            'is_added' => $is_added,
                            'link' => $link,
                        ];
                    }
                }
            } catch (\Exception $e) {
                // ignore source errors, continue
                continue;
            }
        }

        return response()->json($results);
    }
}
