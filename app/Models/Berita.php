<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Berita extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'excerpt',
        'img',
        'author',
        'date',
        'url',
        'status',
        'views',
        'tags'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // Tag constants
    public const TAG_TRENDING = 'trending';
    public const TAG_KATEGORI = 'kategori';
    public const MAX_TRENDING = 5;

    /**
     * Detect category keyword from a title string.
     * Returns a normalized category slug.
     */
    public static function detectKategori(string $judul): string
    {
        $s = mb_strtolower($judul);

        $mapping = [
            'pemerintahan' => ['wali kota', 'pemkot', 'walikota', 'wali-kota', 'walikota'],
            'bencana' => ['banjir', 'bencana', 'tanah longsor', 'gempa'],
            'infrastruktur' => ['jalan', 'infrastruktur', 'jembatan', 'drainase'],
            'ekonomi' => ['umkm', 'ekonomi', 'usaha', 'koperasi'],
        ];

        foreach ($mapping as $kategori => $keywords) {
            foreach ($keywords as $kw) {
                if (mb_strpos($s, $kw) !== false) return $kategori;
            }
        }

        return 'umum';
    }

    /**
     * Return a full image URL for this model (local storage asset or external URL)
     */
    public function getImgUrlAttribute()
    {
        if (empty($this->img)) {
            return asset('images/placeholder.png');
        }

        if (Str::startsWith($this->img, ['http://', 'https://'])) {
            return $this->img;
        }

        if (Storage::disk('public')->exists($this->img)) {
            return asset('storage/' . $this->img);
        }

        return asset('images/placeholder.png');
    }

    /**
     * Ensure at most MAX_TRENDING items keep the trending tag.
     * Demote older trending items to kategori and set their category.
     */
    public static function normalizeTrending(): void
    {
        $table = (new self)->getTable();

        // get IDs to keep (highest views MAX_TRENDING)
        $keepIds = \DB::table($table)
            ->where('tags', 'like', '%' . self::TAG_TRENDING . '%')
            ->orderBy('views', 'desc')
            ->limit(self::MAX_TRENDING)
            ->pluck('id')
            ->map(fn($v) => (int) $v)
            ->toArray();

        // find demote rows (those with trending tag but not in keep list)
        $demote = \DB::table($table)
            ->where('tags', 'like', '%' . self::TAG_TRENDING . '%')
            ->when(!empty($keepIds), fn($q) => $q->whereNotIn('id', $keepIds))
            ->get(['id','title','tags']);

        if ($demote->isEmpty()) return;

        // prepare CASE expressions for bulk update
        $ids = [];
        $caseCategory = '';
        $caseTags = '';

        foreach ($demote as $row) {
            $ids[] = (int) $row->id;
            $judul = $row->title ?? '';
            $kategori = self::detectKategori($judul ?: '');

            // prepare tags: remove trending, add kategori tag
            $tagsArr = [];
            if (!empty($row->tags)) {
                $tagsArr = array_filter(array_map('trim', explode(',', $row->tags)));
                $tagsArr = array_map('strtolower', $tagsArr);
                $tagsArr = array_values(array_unique($tagsArr));
            }
            $tagsArr = array_filter($tagsArr, fn($t) => $t !== self::TAG_TRENDING);
            if (!in_array(self::TAG_KATEGORI, $tagsArr)) $tagsArr[] = self::TAG_KATEGORI;
            $newTags = implode(',', $tagsArr);

            $caseCategory .= " WHEN " . (int)$row->id . " THEN '" . addslashes($kategori) . "'";
            $caseTags .= " WHEN " . (int)$row->id . " THEN '" . addslashes($newTags) . "'";
        }

        $idsList = implode(',', $ids);

        // run a single bulk update using CASE WHEN on id
        $categorySql = "CASE id" . $caseCategory . " ELSE category END";
        $tagsSql = "CASE id" . $caseTags . " ELSE tags END";

        \DB::transaction(function() use ($table, $idsList, $categorySql, $tagsSql) {
            \DB::statement("UPDATE {$table} SET category = {$categorySql}, tags = {$tagsSql} WHERE id IN ({$idsList})");
        });
    }
}
