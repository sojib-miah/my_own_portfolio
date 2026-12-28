<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\SiteController;
use App\Http\Middleware\ServerTiming;
use Illuminate\Support\Facades\Route;

Route::middleware(ServerTiming::class)->group(function () {
    Route::get('/', [SiteController::class, 'home'])->name('home');
    Route::get('/projects', [SiteController::class, 'projects'])->name('projects');
    Route::get('/about', [SiteController::class, 'about'])->name('about');
    Route::get('/work/{slug}', [SiteController::class, 'work'])->name('work');
    Route::get('/blog', [SiteController::class, 'blog'])->name('blog');
    Route::get('/blog/{slug}', [SiteController::class, 'post'])->name('post');
});

Route::permanentRedirect('/blogs', '/blog');
Route::get('/search.json', [SiteController::class, 'search']);
Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SiteController::class, 'robots']);
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

require __DIR__.'/admin.php';

// Unknown addresses still pass through the web middleware, so the error page speaks the visitor's language.
Route::fallback(fn () => abort(404));
