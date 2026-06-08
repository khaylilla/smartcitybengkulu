<?php

namespace App\Http\Controllers;

use App\Models\MediaSource;
use Illuminate\Http\Request;

class MediaSourceController extends Controller
{
    // return JSON list of media sources
    public function index()
    {
        return response()->json(MediaSource::orderBy('platform')->orderBy('name')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'platform' => 'required|string|in:YouTube,RSS,Facebook,Instagram|max:50',
            'identifier' => 'required|string|max:255',
            'name' => 'nullable|string|max:255',
            'verified' => 'nullable|boolean',
        ]);

        $data['verified'] = $data['verified'] ?? false;

        $ms = MediaSource::create($data);
        return response()->json(['success' => true, 'data' => $ms]);
    }

    public function update(Request $request, $id)
    {
        $ms = MediaSource::findOrFail($id);
        $data = $request->validate([
            'platform' => 'required|string|in:YouTube,RSS,Facebook,Instagram|max:50',
            'identifier' => 'required|string|max:255',
            'name' => 'nullable|string|max:255',
            'verified' => 'nullable|boolean',
        ]);
        $data['verified'] = $data['verified'] ?? false;
        $ms->update($data);
        return response()->json(['success' => true, 'data' => $ms]);
    }

    public function destroy($id)
    {
        $ms = MediaSource::findOrFail($id);
        $ms->delete();
        return response()->json(['success' => true]);
    }
}
