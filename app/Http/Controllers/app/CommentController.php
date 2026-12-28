<?php

namespace App\Http\Controllers\app;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    public function storeForArticle(Request $request, Article $article): RedirectResponse
    {
        return $this->store($request, $article, route('articles.show', $article->slug));
    }

    public function storeForNote(Request $request, Note $note): RedirectResponse
    {
        return $this->store($request, $note, route('notes.show', $note->slug));
    }

    private function store(Request $request, Article|Note $content, string $showUrl): RedirectResponse
    {
        if (!$content->is_active) {
            abort(404);
        }

        if (!$content->comments_enabled) {
            abort(403);
        }

        $validator = Validator::make($request->all(), [
            'author_name' => ['required', 'string', 'max:100'],
            'body'        => ['required', 'string', 'min:3', 'max:2000'],
        ], [
            'author_name.required' => 'لطفاً نام خود را وارد کنید.',
            'author_name.max'      => 'نام نباید بیشتر از ۱۰۰ کاراکتر باشد.',
            'body.required'        => 'لطفاً متن نظر را وارد کنید.',
            'body.min'             => 'متن نظر باید حداقل ۳ کاراکتر باشد.',
            'body.max'             => 'متن نظر نباید بیشتر از ۲۰۰۰ کاراکتر باشد.',
        ]);

        if ($validator->fails()) {
            return redirect($showUrl . '#comments')
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        $content->comments()->create([
            'author_name' => $validated['author_name'],
            'body'        => $validated['body'],
        ]);

        return redirect($showUrl . '#comments')
            ->with('comment_status', 'نظر شما با موفقیت ثبت شد.');
    }
}
