<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChatbotKnowledge;

class ChatbotKnowledgeController extends Controller
{
    /**
     * GET /api/chatbot-knowledge
     * Menampilkan semua data FAQ.
     */
    public function index()
    {
        $data = ChatbotKnowledge::orderBy('updated_at', 'desc')->get();

        return response()->json($data);
    }

    /**
     * POST /api/chatbot-knowledge
     * Tambah FAQ baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'question'  => 'required|string|max:1000',
            'answer'    => 'required|string|max:5000',
            'keywords'  => 'nullable|string|max:1000',
            'is_active' => 'nullable|boolean',
        ]);

        $knowledge = ChatbotKnowledge::create([
            'question'  => $validated['question'],
            'answer'    => $validated['answer'],
            'keywords'  => $validated['keywords'] ?? $validated['question'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return response()->json($knowledge, 201);
    }

    /**
     * PUT /api/chatbot-knowledge/{id}
     * Update FAQ yang sudah ada.
     */
    public function update(Request $request, $id)
    {
        $knowledge = ChatbotKnowledge::findOrFail($id);

        $validated = $request->validate([
            'question'  => 'sometimes|required|string|max:1000',
            'answer'    => 'sometimes|required|string|max:5000',
            'keywords'  => 'nullable|string|max:1000',
            'is_active' => 'nullable|boolean',
        ]);

        $knowledge->update($validated);

        return response()->json($knowledge);
    }

    /**
     * DELETE /api/chatbot-knowledge/{id}
     * Hapus FAQ.
     */
    public function destroy($id)
    {
        $knowledge = ChatbotKnowledge::findOrFail($id);
        $knowledge->delete();

        return response()->json(['message' => 'FAQ berhasil dihapus']);
    }
}
