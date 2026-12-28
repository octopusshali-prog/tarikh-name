<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\ArticleSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleSettingController extends Controller
{
    public function index(): View
    {
        $settings = ArticleSetting::orderByDesc('id')->paginate(10);
        return view('panel.main.article.settings.index', compact('settings'));
    }

    public function create(): View|RedirectResponse
    {
        if (ArticleSetting::exists()) {
            return redirect()->route('panel.article-settings.index')
                ->with('error', 'تنظیمات مقاله قبلاً ساخته شده است.');
        }
        return view('panel.main.article.settings.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (ArticleSetting::exists()) {
            return redirect()->route('panel.article-settings.index')
                ->with('error', 'تنظیمات مقاله قبلاً ساخته شده است.');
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

        ArticleSetting::create($validated);

        return redirect()->route('panel.article-settings.index')
            ->with('status', 'تنظیمات مقاله ساخته شد.');
    }

    public function show(ArticleSetting $article_setting): View
    {
        return view('panel.main.article.settings.show', ['setting' => $article_setting]);
    }

    public function edit(ArticleSetting $article_setting): View
    {
        return view('panel.main.article.settings.edit', ['setting' => $article_setting]);
    }

    public function update(Request $request, ArticleSetting $article_setting): RedirectResponse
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

        $article_setting->update($validated);

        return redirect()->route('panel.article-settings.index')
            ->with('status', 'تنظیمات مقاله بروزرسانی شد.');
    }

    public function destroy(ArticleSetting $article_setting): RedirectResponse
    {
        $article_setting->delete();
        return redirect()->route('panel.article-settings.index')
            ->with('status', 'تنظیمات مقاله حذف شد.');
    }
}