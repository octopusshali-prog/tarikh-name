<?php

namespace App\Http\Controllers\app;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleSetting;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $settings = ArticleSetting::active()->first();
        $articles = Article::published()->paginate(9);

        return view('app.articles.index', compact('settings', 'articles'));
    }

    public function show(Article $article): View
    {
        if (!$article->is_active) {
            abort(404);
        }

        $comments = $article->comments_enabled
            ? $article->comments()->approved()->latest()->latest('id')->get()
            : collect();

        return view('app.articles.show', compact('article', 'comments'));
    }
}