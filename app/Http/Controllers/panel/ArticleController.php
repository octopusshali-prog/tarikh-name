<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::orderByDesc('id')->paginate(10);
        return view('panel.main.article.article.index', compact('articles'));
    }

    public function create(): View
    {
        return view('panel.main.article.article.create');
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

        $validated['image'] = $request->file('image')->store('articles', 'public');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['comments_enabled'] = $request->boolean('comments_enabled');

        Article::create($validated);

        return redirect()->route('panel.articles.index')
            ->with('status', 'مقاله جدید ساخته شد.');
    }

    public function show(Article $article): View
    {
        return view('panel.main.article.article.show', compact('article'));
    }

    public function edit(Article $article): View
    {
        return view('panel.main.article.article.edit', compact('article'));
    }

    public function update(Request $request, Article $article): RedirectResponse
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
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }
            $validated['image'] = $request->file('image')->store('articles', 'public');
        } else {
            unset($validated['image']);
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['comments_enabled'] = $request->boolean('comments_enabled');

        $article->update($validated);

        return redirect()->route('panel.articles.index')
            ->with('status', 'مقاله بروزرسانی شد.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();

        return redirect()->route('panel.articles.index')
            ->with('status', 'مقاله حذف شد.');
    }
}