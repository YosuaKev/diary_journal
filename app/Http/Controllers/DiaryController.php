<?php

namespace App\Http\Controllers;

use App\Models\Diary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiaryController extends Controller
{
    public function index()
    {
        $diaries = Auth::user()->diaries()
            ->orderBy('date', 'desc')
            ->paginate(10);
        
        return view('diaries.index', compact('diaries'));
    }

    public function create()
    {
        return view('diaries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'date' => 'required|date',
            'mood' => 'nullable|string',
            'tags' => 'nullable|string',
            'is_private' => 'nullable|boolean'
        ]);

        $validated['user_id'] = Auth::id();
        $validated['is_private'] = $request->has('is_private');
        $validated['tags'] = $validated['tags'] 
            ? array_map('trim', explode(',', $validated['tags']))
            : [];

        Diary::create($validated);

        return redirect()->route('diaries.index')
            ->with('success', 'Diary entry created successfully!');
    }

    public function show(Diary $diary)
    {
        $this->authorize('view', $diary);
        return view('diaries.show', compact('diary'));
    }

    public function edit(Diary $diary)
    {
        $this->authorize('update', $diary);
        return view('diaries.edit', compact('diary'));
    }

    public function update(Request $request, Diary $diary)
    {
        $this->authorize('update', $diary);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'date' => 'required|date',
            'mood' => 'nullable|string',
            'tags' => 'nullable|string',
            'is_private' => 'nullable|boolean'
        ]);

        $validated['is_private'] = $request->has('is_private');
        $validated['tags'] = $validated['tags'] 
            ? array_map('trim', explode(',', $validated['tags']))
            : [];

        $diary->update($validated);

        return redirect()->route('diaries.show', $diary)
            ->with('success', 'Diary entry updated successfully!');
    }

    public function destroy(Diary $diary)
    {
        $this->authorize('delete', $diary);
        $diary->delete();

        return redirect()->route('diaries.index')
            ->with('success', 'Diary entry deleted successfully!');
    }
}