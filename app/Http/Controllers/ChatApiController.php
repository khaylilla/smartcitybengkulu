<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ChatApiController extends Controller
{
    /**
     * Store a chat message using DB::table
     */
    public function sendMessage(Request $request)
    {
        $data = $request->validate([
            'message' => 'required|string',
        ]);

        $userId = Auth::check() ? Auth::id() : null;

        $ok = DB::table('chat_logs')->insert([
            'message' => $data['message'],
            'user_id' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['success' => (bool) $ok]);
    }

    /**
     * GET /api/chat-logs - simple listing for testing
     */
    public function index()
    {
        $rows = DB::table('chat_logs')
            ->select('id', 'message', 'user_id', 'created_at')
            ->orderByDesc('created_at')
            ->limit(200)
            ->get();

        return response()->json($rows);
    }
}
