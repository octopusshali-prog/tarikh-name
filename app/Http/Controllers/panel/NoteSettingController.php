<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\NoteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoteSettingController extends Controller
{
    public function index(): View
    {
        $settings = NoteSetting::orderByDesc('id')->paginate(10);
        return view('panel.main.note.settings.index', compact('settings'));
    }

    public function create(): View|RedirectResponse
    {
        if (NoteSetting::exists()) {
            return redirect()
                ->route('panel.note-settings.index')
                ->with('error', 'تنظیمات یادداشت قبلاً ساخته شده است.');
        }
        return view('panel.main.note.settings.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (NoteSetting::exists()) {
            return redirect()->route('panel.note-settings.index')
                ->with('error', 'تنظیمات یادداشت قبلاً ساخته شده است.');
        }

        $validated = $request->validate([
            'banner_eyebrow' => ['nullable', 'string', 'max:150'],
            'banner_title' => ['required', 'string', 'max:150'],
            'banner_description' => ['nullable', 'string'],
            'sidebar_title' => ['nullable', 'string', 'max:150'],
            'sidebar_text' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        NoteSetting::create($validated);

        return redirect()->route('panel.note-settings.index')
            ->with('status', 'تنظیمات یادداشت ساخته شد.');
    }

    public function show(NoteSetting $note_setting): View
    {
        return view('panel.main.note.settings.show', ['setting' => $note_setting]);
    }

    public function edit(NoteSetting $note_setting): View
    {
        return view('panel.main.note.settings.edit', ['setting' => $note_setting]);
    }

    public function update(Request $request, NoteSetting $note_setting): RedirectResponse
    {
        $validated = $request->validate([
            'banner_eyebrow' => ['nullable', 'string', 'max:150'],
            'banner_title' => ['required', 'string', 'max:150'],
            'banner_description' => ['nullable', 'string'],
            'sidebar_title' => ['nullable', 'string', 'max:150'],
            'sidebar_text' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $note_setting->update($validated);

        return redirect()->route('panel.note-settings.index')
            ->with('status', 'تنظیمات یادداشت بروزرسانی شد.');
    }

    public function destroy(NoteSetting $note_setting): RedirectResponse
    {
        $note_setting->delete();
        return redirect()->route('panel.note-settings.index')
            ->with('status', 'تنظیمات یادداشت حذف شد.');
    }
}