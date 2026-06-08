<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class UserBeritaController extends Controller
{
    /**
     * Display berita page with items loaded from database.
     */
    public function index(Request $request)
    {
        // Helper to convert YouTube URL to embed URL
        $toEmbed = function($url) {
            if (empty($url)) return null;
            $host = parse_url($url, PHP_URL_HOST) ?: '';
            if (str_contains($host, 'youtu')) {
                // Try to extract v param
                $query = parse_url($url, PHP_URL_QUERY);
                if ($query) {
                    parse_str($query, $parts);
                    if (!empty($parts['v'])) return 'https://www.youtube.com/embed/' . $parts['v'];
                }
                // Try path based id (youtu.be/ID or /embed/ID)
                $path = trim(parse_url($url, PHP_URL_PATH) ?? '', '/');
                if ($path) {
                    $segments = explode('/', $path);
                    $id = end($segments);
                    return 'https://www.youtube.com/embed/' . $id;
                }
            }
            return null;
        };

        $map = function(Berita $b) use ($toEmbed) {
            // Fields per requested schema: title, excerpt, category, img, author, date, url, views, tags
            $excerpt = $b->excerpt ?? Str::limit(strip_tags($b->content ?? ''), 150);
            // Normalize image: prefer local storage if present, otherwise use external URL
            if (!empty($b->img)) {
                if (Str::startsWith($b->img, ['http://', 'https://'])) {
                    $img = $b->img;
                } else {
                    // assume it's a storage path like 'berita/filename.jpg'
                    $img = Storage::disk('public')->exists($b->img) ? asset('storage/' . $b->img) : asset('images/placeholder.png');
                }
            } else {
                $img = asset('images/placeholder.png');
            }
            $url = $b->url ?? null;
            $embed = $toEmbed($url);
            // format date safely
            try {
                $date = $b->date ? Carbon::parse($b->date)->format('j M Y') : optional($b->created_at)->format('j M Y');
            } catch (\Exception $e) {
                $date = optional($b->created_at)->format('j M Y');
            }

            return [
                'id' => $b->id,
                'title' => $b->title ?? '',
                'excerpt' => $excerpt,
                'category' => $b->category ?? 'umum',
                'date' => $date,
                'author' => $b->author ?? 'Redaksi',
                'views' => (int) ($b->views ?? 0),
                'img' => $img,
                'url' => $url,
                'tags' => $b->tags ?? null,
                'embed' => $embed,
            ];
        };

        // Trending: show only latest 5 items from `beritas` table with category "TRENDING NEWS"
        if (Schema::hasColumn('beritas', 'category')) {
            $trending = Berita::where('category', 'TRENDING NEWS')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
                ->map($map)
                ->toArray();
        } else {
            // fallback: empty array if category column doesn't exist
            $trending = [];
        }

        // Top views: top 3 by views
        $topViews = Berita::orderBy('views', 'desc')->limit(3)->get()->map(function($b) use ($map) { return $map($b); })->toArray();

        // Categories: prefer `category` column, fall back to `kategori`, else empty
        if (Schema::hasColumn('beritas', 'category')) {
            $categories = Berita::whereNotNull('category')->pluck('category')->map(function($c){ return trim($c); })->filter()->unique()->values()->toArray();
        } elseif (Schema::hasColumn('beritas', 'kategori')) {
            $categories = Berita::whereNotNull('kategori')->pluck('kategori')->map(function($c){ return trim($c); })->filter()->unique()->values()->toArray();
        } else {
            $categories = [];
        }

        // All berita for main list (latest first)
        $beritaItems = Berita::orderBy('created_at','desc')->get()->map($map)->toArray();

        return view('pages.berita', [
            'beritaItems' => $beritaItems,
            'trending' => $trending,
            'topViews' => $topViews,
            'categories' => $categories,
        ]);
    }

    /**
     * Redirect to external berita URL while incrementing view count.
     */
    public function redirect($id)
    {
        $berita = Berita::findOrFail($id);
        if (empty($berita->url)) {
            abort(404);
        }

        // Increment views safely
        $berita->increment('views');

        return redirect()->away($berita->url);
    }
}
