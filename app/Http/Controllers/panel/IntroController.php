<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\Intro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IntroController extends Controller
{
    public function index(): View
    {
        $intros = Intro::orderByDesc('id')->paginate(10);
        return view('panel.main.intro.index', compact('intros'));
    }

    /**
     * فقط وقتی هیچ Intro وجود نداره اجازه ساخت بده.
     */
    public function create(): View|RedirectResponse
    {
        if (Intro::exists()) {
            return redirect()
                ->route('panel.intro.index')
                ->with('error', 'بخش معرفی قبلاً ساخته شده است. ابتدا آن را حذف کنید.');
        }

        return view('panel.main.intro.create');
    }

    public function store(Request $request): RedirectResponse
    {
        // جلوگیری از ساخت دومی (حتی اگر کاربر دستی POST بزنه)
        if (Intro::exists()) {
            return redirect()
                ->route('panel.intro.index')
                ->with('error', 'بخش معرفی قبلاً ساخته شده است.');
        }

        $validated = $request->validate([
            'intro_title' => ['required', 'string', 'max:200'],
            'intro_text' => ['required', 'string'],
            'quote_title' => ['required', 'string', 'max:200'],
            'quote_text' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Intro::create($validated);

        return redirect()
            ->route('panel.intro.index')
            ->with('status', 'بخش معرفی ساخته شد.');
    }

    public function show(Intro $intro): View
    {
        return view('panel.main.intro.show', compact('intro'));
    }

    public function edit(Intro $intro): View
    {
        return view('panel.main.intro.edit', compact('intro'));
    }

    public function update(Request $request, Intro $intro): RedirectResponse
    {
        $validated = $request->validate([
            'intro_title' => ['required', 'string', 'max:200'],
            'intro_text' => ['required', 'string'],
            'quote_title' => ['required', 'string', 'max:200'],
            'quote_text' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $intro->update($validated);

        return redirect()
            ->route('panel.intro.index')
            ->with('status', 'بخش معرفی بروزرسانی شد.');
    }

    public function destroy(Intro $intro): RedirectResponse
    {
        $intro->delete();

        return redirect()
            ->route('panel.intro.index')
            ->with('status', 'بخش معرفی حذف شد.');
    }
}