<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function index(): View
    {
        $notes = Note::orderByDesc('id')->paginate(10);
        return view('panel.main.note.note.index', compact('notes'));
    }

    public function create(): View
    {
        return view('panel.main.note.note.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'     => ['required', 'string', 'max:200'],
            'excerpt'   => ['required', 'string', 'max:500'],
            'content'   => ['required', 'string'],
            'image'     => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_active' => ['nullable', 'boolean'],
            'comments_enabled' => ['nullable', 'boolean'],
        ]);

        $validated['image'] = $request->file('image')->store('notes', 'public');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['comments_enabled'] = $request->boolean('comments_enabled');

        Note::create($validated);

        return redirect()->route('panel.notes.index')
            ->with('status', 'یادداشت جدید ساخته شد.');
    }

    public function show(Note $note): View
    {
        return view('panel.main.note.note.show', compact('note'));
    }

    public function edit(Note $note): View
    {
        return view('panel.main.note.note.edit', compact('note'));
    }

    public function update(Request $request, Note $note): RedirectResponse
    {
        $validated = $request->validate([
            'title'     => ['required', 'string', 'max:200'],
            'excerpt'   => ['required', 'string', 'max:500'],
            'content'   => ['required', 'string'],
            'image'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_active' => ['nullable', 'boolean'],
            'comments_enabled' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            if ($note->image) {
                Storage::disk('public')->delete($note->image);
            }
            $validated['image'] = $request->file('image')->store('notes', 'public');
        } else {
            unset($validated['image']);
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['comments_enabled'] = $request->boolean('comments_enabled');

        $note->update($validated);

        return redirect()->route('panel.notes.index')
            ->with('status', 'یادداشت بروزرسانی شد.');
    }

    public function destroy(Note $note): RedirectResponse
    {
        if ($note->image) {
            Storage::disk('public')->delete($note->image);
        }

        $note->delete();

        return redirect()->route('panel.notes.index')
            ->with('status', 'یادداشت حذف شد.');
    }
}