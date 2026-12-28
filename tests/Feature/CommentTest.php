<?php

use App\Models\Article;
use App\Models\Comment;
use App\Models\Note;

function makeArticle(array $overrides = []): Article
{
    return Article::create(array_merge([
        'title'            => 'Test article',
        'slug'             => 'test-article',
        'excerpt'          => 'excerpt',
        'content'          => 'content',
        'is_active'        => true,
        'comments_enabled' => true,
    ], $overrides));
}

function makeNote(array $overrides = []): Note
{
    return Note::create(array_merge([
        'title'            => 'Test note',
        'slug'             => 'test-note',
        'excerpt'          => 'excerpt',
        'content'          => 'content',
        'is_active'        => true,
        'comments_enabled' => true,
    ], $overrides));
}

test('comment can be stored for an article with comments enabled', function () {
    $article = makeArticle();

    $this->post(route('articles.comments.store', $article->slug), [
        'author_name' => 'Ali',
        'body'        => 'Great article',
    ])->assertRedirect(route('articles.show', $article->slug) . '#comments');

    $this->assertDatabaseHas('comments', [
        'commentable_type' => Article::class,
        'commentable_id'   => $article->id,
        'author_name'      => 'Ali',
        'body'             => 'Great article',
    ]);
});

test('comment can be stored for a note with comments enabled', function () {
    $note = makeNote();

    $this->post(route('notes.comments.store', $note->slug), [
        'author_name' => 'Sara',
        'body'        => 'Nice note',
    ])->assertRedirect(route('notes.show', $note->slug) . '#comments');

    $this->assertDatabaseHas('comments', [
        'commentable_type' => Note::class,
        'commentable_id'   => $note->id,
        'author_name'      => 'Sara',
    ]);
});

test('comment is rejected on the server when comments are disabled', function () {
    $article = makeArticle(['comments_enabled' => false]);

    $this->post(route('articles.comments.store', $article->slug), [
        'author_name' => 'Ali',
        'body'        => 'Should not be saved',
    ])->assertForbidden();

    expect(Comment::count())->toBe(0);
});

test('comment is rejected for an inactive note', function () {
    $note = makeNote(['is_active' => false]);

    $this->post(route('notes.comments.store', $note->slug), [
        'author_name' => 'Ali',
        'body'        => 'Should not be saved',
    ])->assertNotFound();

    expect(Comment::count())->toBe(0);
});

test('comment is rejected for a missing article', function () {
    $this->post(route('articles.comments.store', 'does-not-exist'), [
        'author_name' => 'Ali',
        'body'        => 'Should not be saved',
    ])->assertNotFound();
});

test('comment requires name and body', function () {
    $article = makeArticle();

    $this->post(route('articles.comments.store', $article->slug), [
        'author_name' => '',
        'body'        => '',
    ])->assertSessionHasErrors(['author_name', 'body']);

    expect(Comment::count())->toBe(0);
});

test('comment settings are independent between contents', function () {
    $enabled = makeArticle(['slug' => 'enabled-article']);
    $disabled = makeArticle(['slug' => 'disabled-article', 'comments_enabled' => false]);
    $note = makeNote(['comments_enabled' => false]);

    expect($enabled->comments_enabled)->toBeTrue()
        ->and($disabled->comments_enabled)->toBeFalse()
        ->and($note->comments_enabled)->toBeFalse();
});

test('comments are shown only on the content they belong to', function () {
    $first = makeArticle(['slug' => 'first-article']);
    $second = makeArticle(['slug' => 'second-article']);

    $first->comments()->create(['author_name' => 'Ali', 'body' => 'only on first']);

    $this->get(route('articles.show', $first->slug))->assertOk()->assertSee('only on first');
    $this->get(route('articles.show', $second->slug))->assertOk()->assertDontSee('only on first');
});

test('comment form is hidden when comments are disabled', function () {
    $article = makeArticle(['comments_enabled' => false]);

    $this->get(route('articles.show', $article->slug))
        ->assertOk()
        ->assertDontSee('name="author_name"', false);
});

test('comment text is escaped to prevent xss', function () {
    $article = makeArticle();
    $article->comments()->create([
        'author_name' => 'Ali',
        'body'        => '<script>alert(1)</script>',
    ]);

    $this->get(route('articles.show', $article->slug))
        ->assertOk()
        ->assertDontSee('<script>alert(1)</script>', false);
});

test('unapproved comments are not shown to visitors', function () {
    $article = makeArticle();
    $article->comments()->create([
        'author_name' => 'Ali',
        'body'        => 'hidden comment',
        'is_approved' => false,
    ]);

    $this->get(route('articles.show', $article->slug))
        ->assertOk()
        ->assertDontSee('hidden comment');
});

test('deleting a content removes its comments', function () {
    $article = makeArticle();
    $article->comments()->create(['author_name' => 'Ali', 'body' => 'will be removed']);

    $article->delete();

    expect(Comment::count())->toBe(0);
});
