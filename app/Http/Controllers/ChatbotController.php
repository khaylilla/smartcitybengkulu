<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\ChatbotKnowledge;

class ChatbotController extends Controller
{
    // =========================================================================
    // CONFIG — sesuaikan jika perlu
    // =========================================================================

    /** Minimum similarity (%) untuk Tahap 2 similar_text() */
    private const SIMILARITY_THRESHOLD = 60.0;

    /**
     * Minimum hits Tahap 3 (per-kata).
     * Untuk input multi-token: dioverride oleh dynamic threshold (ceil(count/2)).
     * Constant ini dipakai hanya untuk input 1 token.
     */
    private const LIKE_MIN_HITS = 1;

    /** Minimum score Tahap 4 (keyword scoring): setara 1 kata utuh */
    private const SCORE_MIN = 2;
    /** Minimum jumlah kata cocok untuk mempertimbangkan DB sebagai sumber */
    private const MIN_MATCH_WORDS = 2;

    // =========================================================================
    // HELPER — normalize()
    //   1. Hapus karakter tak terlihat (BOM, zero-width, kontrol)
    //   2. Lowercase (UTF-8 safe)
    //   3. Ganti semua non-alphanumeric → spasi
    //   4. Kompres spasi ganda, trim tepi
    // =========================================================================
    private function normalize(string $text): string
    {
        // Hapus karakter kontrol & invisible
        $text = preg_replace(
            '/[\x{00}-\x{08}\x{0B}\x{0C}\x{0E}-\x{1F}\x{7F}\x{FEFF}]/u',
            '',
            $text
        );

        $text = mb_strtolower($text, 'UTF-8');

        // Pertahankan semua huruf unicode dan angka; buang simbol lain
        $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);
        // Kompres spasi berlebih
        $text = preg_replace('/\s+/', ' ', $text);

        return trim($text);
    }

    // =========================================================================
    // HELPER — tokenize()
    //   Pecah teks menjadi kata-kata >= 3 karakter
    // =========================================================================
    private function tokenize(string $text): array
    {
        $words = explode(' ', $this->normalize($text));

        return array_values(
            array_filter($words, fn($w) => mb_strlen($w, 'UTF-8') >= 3)
        );
    }

    // =========================================================================
    // MAIN — query()
    //
    //   Endpoint : POST /api/chatbot/query
    //   Request  : { "message": "string" }
    //   Response : { "answer": string|null, "source": "database"|"context" }
    //
    //   Pipeline:
    //     Tahap 1 → Exact match      (normalized string ==)
    //     Tahap 2 → Similarity match (similar_text >= 60%)
    //     Tahap 3 → Per-kata LIKE    (strpos per token)
    //     Tahap 4 → Keyword scoring  (full-word +2, prefix +1)
    //     Tahap 5 → Fallback         (null → frontend pakai context.txt)
    // =========================================================================
    public function query(Request $request)
    {
        $data = $request->validate([
            'message' => 'required|string|max:500',
        ]);

        $rawInput = trim($data['message']);
        $normalizedInput = $this->normalize($rawInput);
        $tokens = $this->tokenize($rawInput);

        Log::info('[CB] ════════════════════════════════════════════════════');
        Log::info('[CB] Input raw       : "' . $rawInput . '"');
        Log::info('[CB] Input normalized: "' . $normalizedInput . '"');
        Log::info('[CB] Tokens          : [' . implode('] [', $tokens) . '] (' . count($tokens) . ')');

        // Persist user message into chat_logs (minimal logging). user_id nullable if not authenticated.
        // Use insertGetId so we can later update this row with knowledge_id when a match is found.
        $userLogId = null;
        try {
            $userId = Auth::check() ? Auth::id() : null;
            $userLogId = DB::table('chat_logs')->insertGetId([
                'user_id' => $userId,
                'role' => 'user',
                'message' => $rawInput,
                'source' => null,
                'knowledge_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('[CB] gagal menyimpan user message: ' . $e->getMessage());
        }

        // ── Ambil seluruh data aktif (single query) ───────────────────────────
        $allData = ChatbotKnowledge::where('is_active', true)->get();
        $total = $allData->count();

        Log::info('[CB] DB rows aktif   : ' . $total);

        if ($total === 0) {
            Log::warning('[CB] ⚠ DB kosong / semua is_active=false → FALLBACK');
            return response()->json(['answer' => null, 'source' => 'none']);
        }

        // Pre-compute normalized versions of each row (reused across stages)
        $rows = $allData->map(function ($item) {
            return [
                'item' => $item,
                'qNorm' => $this->normalize($item->question ?? ''),
                'kNorm' => $this->normalize($item->keywords ?? ''),
                'combined' => $this->normalize(
                    ($item->question ?? '') . ' ' . ($item->keywords ?? '')
                ),
            ];
        })->all();

        // =====================================================================
        // PREFILTER — Hitung berapa token yang cocok per-row pada kolom `question`
        //  - gunakan pencocokan whole-word (regex '\btoken\b' unicode-aware)
        //  - jika tidak ada row dengan kecocokan >= MIN_MATCH_WORDS → FALLBACK
        //  - lalu filter rows ke yang memenuhi threshold untuk tahap selanjutnya
        // =====================================================================
        $minRequired = self::MIN_MATCH_WORDS;

        // Hitung matchCount pada qNorm
        foreach ($rows as &$r) {
            $count = 0;
            foreach ($tokens as $token) {
                if ($token === '') continue;
                $pattern = '/\b' . preg_quote($token, '/') . '\b/u';
                if (preg_match($pattern, $r['qNorm']) === 1) {
                    $count++;
                }
            }
            $r['matchCount'] = $count;
        }
        unset($r);

        $maxMatch = 0;
        foreach ($rows as $r) {
            $maxMatch = max($maxMatch, $r['matchCount'] ?? 0);
        }

        Log::info('[CB] Prefilter max token-match per-row: ' . $maxMatch . ' (required=' . $minRequired . ')');

        if ($maxMatch < $minRequired) {
            Log::info('[CB] ✦ PREFILTER FALLBACK — tidak ada row yang memenuhi min token matches');
            Log::info('[CB] ════════════════════════════════════════════════════');
            return response()->json(['answer' => null, 'source' => 'none']);
        }

        // Keep only rows that meet the minimum word-match requirement
        $rows = array_values(array_filter($rows, fn($r) => ($r['matchCount'] ?? 0) >= $minRequired));

        // =====================================================================
        // TAHAP 1 — EXACT MATCH (normalized)
        //   normalize(input) === normalize(question)
        // =====================================================================
        Log::info('[CB] ┌─ Tahap 1: Exact Match ─────────────────────────────');

        foreach ($rows as $r) {
            if ($r['qNorm'] === $normalizedInput) {
                $answer = trim($r['item']->answer ?? '');
                if ($answer !== '') {
                    Log::info('[CB] └─ ✔ MATCH id=' . $r['item']->id
                        . ' "' . $r['item']->question . '"');
                    // save bot reply to chat_logs
                    try {
                        // If we previously saved the user message, update its knowledge_id
                        if (!empty($userLogId)) {
                            try {
                                DB::table('chat_logs')
                                    ->where('id', $userLogId)
                                    ->update(['knowledge_id' => $r['item']->id, 'updated_at' => now()]);
                            } catch (\Throwable $e) {
                                Log::warning('[CB] gagal update user message knowledge_id: ' . $e->getMessage());
                            }
                        }

                        DB::table('chat_logs')->insert([
                            'user_id' => $userId ?? null,
                            'role' => 'bot',
                            'message' => $answer,
                            'source' => 'database',
                            'knowledge_id' => $r['item']->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } catch (\Throwable $e) {
                        Log::warning('[CB] gagal menyimpan bot reply: ' . $e->getMessage());
                    }
                    return response()->json(['answer' => $answer, 'source' => 'database']);
                }
            }
        }

        Log::info('[CB] └─ ✘ Tidak ada exact match');

        // =====================================================================
        // TAHAP 2 — SIMILARITY MATCH (similar_text)
        //   Bandingkan normalized input vs normalized question
        //   Threshold: SIMILARITY_THRESHOLD (default 60%)
        //   Ambil kandidat dengan % tertinggi
        // =====================================================================
        Log::info('[CB] ┌─ Tahap 2: Similarity Match (>=' . self::SIMILARITY_THRESHOLD . '%) ──');

        $simCandidates = [];

        foreach ($rows as $r) {
            $percent = 0.0;
            similar_text($normalizedInput, $r['qNorm'], $percent);

            Log::info(sprintf(
                '[CB] │  id=%-3d %5.1f%% | "%s"',
                $r['item']->id,
                $percent,
                $r['qNorm']
            ));

            if ($percent >= self::SIMILARITY_THRESHOLD) {
                $simCandidates[] = [
                    'percent' => $percent,
                    'row' => $r,
                ];
            }
        }

        if (!empty($simCandidates)) {
            // Ambil kandidat dengan similarity tertinggi
            usort($simCandidates, fn($a, $b) => $b['percent'] <=> $a['percent']);
            $best = $simCandidates[0];
            $answer = trim($best['row']['item']->answer ?? '');

            if ($answer !== '') {
                Log::info(sprintf(
                    '[CB] └─ ✔ MATCH id=%d "%.1f%%" → "%s"',
                    $best['row']['item']->id,
                    $best['percent'],
                    $best['row']['item']->question
                ));
                try {
                    if (!empty($userLogId)) {
                        try {
                            DB::table('chat_logs')
                                ->where('id', $userLogId)
                                ->update(['knowledge_id' => $best['row']['item']->id, 'updated_at' => now()]);
                        } catch (\Throwable $e) {
                            Log::warning('[CB] gagal update user message knowledge_id: ' . $e->getMessage());
                        }
                    }

                    DB::table('chat_logs')->insert([
                        'user_id' => $userId ?? null,
                        'role' => 'bot',
                        'message' => $answer,
                        'source' => 'database',
                        'knowledge_id' => $best['row']['item']->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } catch (\Throwable $e) {
                    Log::warning('[CB] gagal menyimpan bot reply: ' . $e->getMessage());
                }
                return response()->json(['answer' => $answer, 'source' => 'database']);
            }
        }

        Log::info('[CB] └─ ✘ Tidak ada similarity match >= ' . self::SIMILARITY_THRESHOLD . '%');

        // =====================================================================
        // TAHAP 3 — PER-KATA LIKE MATCH (strpos, in-memory)
        //   Setiap token dicari di: combined (question + keywords)
        //   Minimal LIKE_MIN_HITS kata harus cocok
        // =====================================================================
        Log::info('[CB] ┌─ Tahap 3: Per-Kata LIKE Match ─────────────────────');

        if (empty($tokens)) {
            Log::info('[CB] └─ ✘ Dilewati — tidak ada token valid');
        } else {
            $tokenCount = count($tokens);
            // Threshold dinamis: 1 token → min 1 hit; 2+ token → min ceil(n/2)
            $minHits = $tokenCount === 1 ? self::LIKE_MIN_HITS : (int) ceil($tokenCount / 2);
            $likeScores = [];

            foreach ($rows as $r) {
                $hits = 0;
                $details = [];

                foreach ($tokens as $token) {
                    $found = (mb_strpos($r['combined'], $token, 0, 'UTF-8') !== false);
                    $hits += $found ? 1 : 0;
                    $details[] = '"' . $token . '"→' . ($found ? 'Y' : 'N');
                }

                Log::info(sprintf(
                    '[CB] │  id=%-3d hits=%d/%d | %s',
                    $r['item']->id,
                    $hits,
                    $tokenCount,
                    implode(' ', $details)
                ));

                if ($hits >= $minHits) {
                    $likeScores[] = [
                        'hits' => $hits,
                        'row' => $r,
                        'qLen' => mb_strlen($r['item']->question ?? '', 'UTF-8'),
                    ];
                }
            }

            if (!empty($likeScores)) {
                // hits DESC → panjang question ASC (lebih spesifik)
                usort($likeScores, function ($a, $b) {
                    if ($b['hits'] !== $a['hits'])
                        return $b['hits'] - $a['hits'];
                    return $a['qLen'] - $b['qLen'];
                });

                $best = $likeScores[0];
                $answer = trim($best['row']['item']->answer ?? '');

                if ($answer !== '') {
                    Log::info(sprintf(
                        '[CB] └─ ✔ MATCH id=%d hits=%d/%d → "%s"',
                        $best['row']['item']->id,
                        $best['hits'],
                        $tokenCount,
                        $best['row']['item']->question
                    ));
                    try {
                        if (!empty($userLogId)) {
                            try {
                                DB::table('chat_logs')
                                    ->where('id', $userLogId)
                                    ->update(['knowledge_id' => $best['row']['item']->id, 'updated_at' => now()]);
                            } catch (\Throwable $e) {
                                Log::warning('[CB] gagal update user message knowledge_id: ' . $e->getMessage());
                            }
                        }

                        DB::table('chat_logs')->insert([
                            'user_id' => $userId ?? null,
                            'role' => 'bot',
                            'message' => $answer,
                            'source' => 'database',
                            'knowledge_id' => $best['row']['item']->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } catch (\Throwable $e) {
                        Log::warning('[CB] gagal menyimpan bot reply: ' . $e->getMessage());
                    }
                    return response()->json(['answer' => $answer, 'source' => 'database']);
                }
            }

            Log::info('[CB] └─ ✘ Tidak ada LIKE match (min hits=' . $minHits . ')');
        }

        // =====================================================================
        // TAHAP 4 — KEYWORD SCORING (prefix + substring)
        //   +2 : token ditemukan utuh di combined
        //   +1 : 4-char prefix ditemukan (variasi morfologi / imbuhan)
        //   Minimum score: SCORE_MIN (default 2)
        // =====================================================================
        Log::info('[CB] ┌─ Tahap 4: Keyword Scoring ──────────────────────────');

        if (empty($tokens)) {
            Log::info('[CB] └─ ✘ Dilewati — tidak ada token valid');
        } else {
            $scored = [];

            foreach ($rows as $r) {
                $score = 0;
                $details = [];

                foreach ($tokens as $token) {
                    if (mb_strpos($r['combined'], $token, 0, 'UTF-8') !== false) {
                        $score += 2;
                        $details[] = '"' . $token . '"→+2';
                    } elseif (mb_strlen($token, 'UTF-8') >= 4) {
                        $prefix = mb_substr($token, 0, 4, 'UTF-8');
                        if (mb_strpos($r['combined'], $prefix, 0, 'UTF-8') !== false) {
                            $score += 1;
                            $details[] = '"' . $token . '"→+1(pref:' . $prefix . ')';
                        } else {
                            $details[] = '"' . $token . '"→0';
                        }
                    } else {
                        $details[] = '"' . $token . '"→0';
                    }
                }

                Log::info(sprintf(
                    '[CB] │  id=%-3d score=%-3d | %s',
                    $r['item']->id,
                    $score,
                    implode(' ', $details)
                ));

                if ($score >= self::SCORE_MIN) {
                    $scored[] = ['score' => $score, 'row' => $r];
                }
            }

            if (!empty($scored)) {
                usort($scored, fn($a, $b) => $b['score'] <=> $a['score']);
                $best = $scored[0];
                $answer = trim($best['row']['item']->answer ?? '');

                if ($answer !== '') {
                    Log::info(sprintf(
                        '[CB] └─ ✔ MATCH id=%d score=%d → "%s"',
                        $best['row']['item']->id,
                        $best['score'],
                        $best['row']['item']->question
                    ));
                    try {
                        if (!empty($userLogId)) {
                            try {
                                DB::table('chat_logs')
                                    ->where('id', $userLogId)
                                    ->update(['knowledge_id' => $best['row']['item']->id, 'updated_at' => now()]);
                            } catch (\Throwable $e) {
                                Log::warning('[CB] gagal update user message knowledge_id: ' . $e->getMessage());
                            }
                        }

                        DB::table('chat_logs')->insert([
                            'user_id' => $userId ?? null,
                            'role' => 'bot',
                            'message' => $answer,
                            'source' => 'database',
                            'knowledge_id' => $best['row']['item']->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } catch (\Throwable $e) {
                        Log::warning('[CB] gagal menyimpan bot reply: ' . $e->getMessage());
                    }
                    return response()->json(['answer' => $answer, 'source' => 'database']);
                }
            }

            Log::info('[CB] └─ ✘ Tidak ada keyword match (min score=' . self::SCORE_MIN . ')');
        }

        // =====================================================================
        // TAHAP 5 — FALLBACK
        //   Semua tahap gagal → frontend pakai context.txt
        // =====================================================================
        Log::info('[CB] ✦ FALLBACK — tidak ada jawaban di DB');
        Log::info('[CB] ════════════════════════════════════════════════════');

        return response()->json(['answer' => null, 'source' => 'none']);
    }
}
