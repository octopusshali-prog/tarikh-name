<?php

namespace App\Http\Controllers\app;

use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Models\NoteSetting;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function index(): View
    {
        $settings = NoteSetting::active()->first();
        $notes = Note::published()->paginate(9);

        return view('app.notes.index', compact('settings', 'notes'));
    }

    public function show(Note $note): View
    {
        if (!$note->is_active) {
            abort(404);
        }

        $comments = $note->comments_enabled
            ? $note->comments()->approved()->latest()->latest('id')->get()
            : collect();

        return view('app.notes.show', compact('note', 'comments'));
    }
}