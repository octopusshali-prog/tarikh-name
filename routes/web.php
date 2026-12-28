<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\panel\PanelController;
use App\Http\Controllers\panel\SliderController;
use App\Http\Controllers\panel\IntroController;
use App\Http\Controllers\panel\AboutSectionController;
use App\Http\Controllers\panel\FooterSettingController;
use App\Http\Controllers\panel\HeaderSettingController;
use App\Http\Controllers\panel\ArticleSettingController;
use App\Http\Controllers\panel\ArticleController;
use App\Http\Controllers\app\MainController;
use App\Http\Controllers\panel\NoteSettingController;
use App\Http\Controllers\panel\NoteController;
use App\Http\Controllers\panel\SeoSettingController;
use App\Http\Controllers\app\NoteController as AppNoteController;
use App\Http\Controllers\app\ArticleController as AppArticleController;
use App\Http\Controllers\app\CommentController;



Route::get('/', [MainController::class, 'home'])->name('home');
Route::get('/notes', [AppNoteController::class, 'index'])->name('notes.index');
Route::get('/notes/{note:slug}', [AppNoteController::class, 'show'])->name('notes.show');
Route::get('/articles', [AppArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article:slug}', [AppArticleController::class, 'show'])->name('articles.show');
Route::post('/articles/{article:slug}/comments', [CommentController::class, 'storeForArticle'])
    ->middleware('throttle:5,1')
    ->name('articles.comments.store');
Route::post('/notes/{note:slug}/comments', [CommentController::class, 'storeForNote'])
    ->middleware('throttle:5,1')
    ->name('notes.comments.store');


Route::prefix('admin')->middleware(['auth.404', 'is.admin'])->group(function () {
        Route::middleware('auth')->group(function () {
        
            Route::get('/profile/show', [ProfileController::class, 'show'])->name('profile.show');
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
            Route::patch('/profile/block/{user}', [ProfileController::class, 'blockUser'])->name('profile.block.user');
            Route::delete('/profile/delete/{user}', [ProfileController::class, 'deleteUser'])->name('profile.delete.user');
            Route::post('/profile/store', [ProfileController::class, 'store'])->name('profile.store');

        Route::get('/', [PanelController::class, 'index'])->name('admin.index');

Route::resource('sliders', SliderController::class)->names('panel.sliders');
Route::resource('intro', IntroController::class)->names('panel.intro');
Route::resource('about', AboutSectionController::class)->names('panel.about');
Route::resource('footer', FooterSettingController::class)->names('panel.footer');
Route::resource('header', HeaderSettingController::class)->names('panel.header');
Route::resource('note-settings', NoteSettingController::class)->names('panel.note-settings');
Route::resource('notes', NoteController::class)->names('panel.notes');
Route::resource('article-settings', ArticleSettingController::class)->names('panel.article-settings');
Route::resource('articles', ArticleController::class)->names('panel.articles');
Route::resource('seo-settings', SeoSettingController::class)->names('panel.seo-settings');
        Route::post('/logout-on-disconnect', function () {
            Auth::logout();
            Session::flush();
            return response()->json(['status' => 'logged out']);
        })->name('logout.on.disconnect');

    });

});

require __DIR__.'/auth.php';