<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutSectionController extends Controller
{
    public function index(): View
    {
        $sections = AboutSection::orderByDesc('id')->paginate(10);
        return view('panel.main.about.index', compact('sections'));
    }

    /**
     * فقط وقتی هیچ AboutSection وجود نداره اجازه ساخت بده.
     */
    public function create(): View|RedirectResponse
    {
        if (AboutSection::exists()) {
            return redirect()
                ->route('panel.about.index')
                ->with('error', 'بخش «درباره ما» قبلاً ساخته شده است. ابتدا آن را حذف کنید.');
        }

        return view('panel.main.about.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (AboutSection::exists()) {
            return redirect()
                ->route('panel.about.index')
                ->with('error', 'بخش «درباره ما» قبلاً ساخته شده است.');
        }

        $validated = $request->validate([
            'quote_eyebrow' => ['nullable', 'string', 'max:100'],
            'quote_title' => ['required', 'string', 'max:200'],
            'quote_text' => ['required', 'string'],
            'intro_title' => ['required', 'string', 'max:200'],
            'intro_text_1' => ['required', 'string'],
            'intro_text_2' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        AboutSection::create($validated);

        return redirect()
            ->route('panel.about.index')
            ->with('status', 'بخش «درباره ما» ساخته شد.');
    }

    public function show(AboutSection $about): View
    {
        return view('panel.main.about.show', ['section' => $about]);
    }

    public function edit(AboutSection $about): View
    {
        return view('panel.main.about.edit', ['section' => $about]);
    }

    public function update(Request $request, AboutSection $about): RedirectResponse
    {
        $validated = $request->validate([
            'quote_eyebrow' => ['nullable', 'string', 'max:100'],
            'quote_title' => ['required', 'string', 'max:200'],
            'quote_text' => ['required', 'string'],
            'intro_title' => ['required', 'string', 'max:200'],
            'intro_text_1' => ['required', 'string'],
            'intro_text_2' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $about->update($validated);

        return redirect()
            ->route('panel.about.index')
            ->with('status', 'بخش «درباره ما» بروزرسانی شد.');
    }

    public function destroy(AboutSection $about): RedirectResponse
    {
        $about->delete();

        return redirect()
            ->route('panel.about.index')
            ->with('status', 'بخش «درباره ما» حذف شد.');
    }
}