<?php

namespace App\Http\Controllers;

use App\Services\ChatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    protected ChatService $svc;

    public function __construct(ChatService $svc)
    {
        $this->middleware('auth');
        $this->svc = $svc;
    }

    public function index()
    {
        return view('chat');
    }

    public function history(Request $request)
    {
        $user = Auth::user();
        $history = $this->svc->getHistory($user->id);

        return response()->json(['history' => $history]);
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $user = Auth::user();
        $msg = trim($data['message']);

        // save user message
        $this->svc->saveMessage($user->id, 'user', $msg);

        // generate bot reply
        $reply = $this->svc->generateBotReply($msg);

        // save bot reply
        $this->svc->saveMessage($user->id, 'bot', $reply);

        return response()->json(['reply' => $reply]);
    }

    /**
     * Append message to user's chat history without generating a reply.
     * POST /chat/save
     */
    public function save(Request $request)
    {
        $data = $request->validate([
            'message' => 'required|string|max:2000',
            'role' => 'required|string|in:user,bot',
        ]);

        $user = Auth::user();
        $msg = trim($data['message']);

        $this->svc->saveMessage($user->id, $data['role'], $msg);

        return response()->json(['saved' => true]);
    }
}
