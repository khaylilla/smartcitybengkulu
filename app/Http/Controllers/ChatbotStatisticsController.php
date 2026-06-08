<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChatbotStatisticsController extends Controller
{
    /**
     * GET /api/chatbot-statistics
     * Returns top_questions, top_users, weekly_usage, source_stats
     */
    public function index(Request $request)
    {
        // Top questions — aggregate from bot replies (use database source and knowledge_id)
        $topQuestions = DB::table('chat_logs')
            ->join('chatbot_knowledge', 'chatbot_knowledge.id', '=', 'chat_logs.knowledge_id')
            ->select('chat_logs.knowledge_id', 'chatbot_knowledge.question as message', DB::raw('COUNT(*) as total'))
            ->where('chat_logs.role', 'bot')
            ->where('chat_logs.source', 'database')
            ->whereNotNull('chat_logs.knowledge_id')
            ->groupBy('chat_logs.knowledge_id', 'chatbot_knowledge.question')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(fn($r) => ['knowledge_id' => $r->knowledge_id, 'message' => $r->message, 'total' => (int) $r->total])
            ->values();

        // Unknown questions: user messages without knowledge_id (top 5 by raw message)
        $unknownQuestions = DB::table('chat_logs')
            ->select('message', DB::raw('COUNT(*) as total'))
            ->where('role', 'user')
            ->whereNull('knowledge_id')
            ->groupBy('message')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(fn($r) => ['message' => $r->message, 'total' => (int) $r->total])
            ->values();

        // Top users (role = 'user') — include `users.username` and require user_id
        $topUsersQuery = DB::table('chat_logs')
            ->leftJoin('users', 'users.id', '=', 'chat_logs.user_id')
            ->select('chat_logs.user_id', DB::raw('COUNT(*) as total'), 'users.username')
            ->whereNotNull('chat_logs.user_id')
            ->where('chat_logs.role', 'user')
            ->groupBy('chat_logs.user_id', 'users.username')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $topUsers = $topUsersQuery->map(function ($r) {
            return [
                'user_id' => $r->user_id,
                'name' => $r->username,
                'total' => (int) $r->total,
            ];
        })->values();

        // Weekly usage (last 7 days, inclusive)
        $start = now()->subDays(6)->startOfDay();
        $rows = DB::table('chat_logs')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as total'))
            ->where('role', 'user')
            ->where('created_at', '>=', $start)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        // Prepare 7-day list and fill missing dates with zero
        $weekly = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i)->format('Y-m-d');
            $weekly[$d] = 0;
        }
        foreach ($rows as $r) {
            $weekly[$r->date] = (int) $r->total;
        }
        $weeklyUsage = collect($weekly)->map(fn($total, $date) => ['date' => $date, 'total' => $total])->values();

        // Source stats (role = 'bot')
        $sourceStatsRows = DB::table('chat_logs')
            ->select('source', DB::raw('COUNT(*) as total'))
            ->whereNotNull('source')
            ->where('role', 'bot')
            ->groupBy('source')
            ->get();

        $sourceStats = [];
        foreach ($sourceStatsRows as $s) {
            $sourceStats[$s->source] = (int) $s->total;
        }

        return response()->json([
            'top_questions' => $topQuestions,
            'unknown_questions' => $unknownQuestions,
            'top_users' => $topUsers,
            'weekly_usage' => $weeklyUsage,
            'source_stats' => $sourceStats,
        ]);
    }
}