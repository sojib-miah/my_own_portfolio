<?php

use App\Http\Controllers\Admin\CacheController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;


Route::get('/', [UserController::class, 'home'])->name('home');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/blogs', [UserController::class, 'allBlogs'])->name('all.blogs');



Route::get('/storage-link', function () {
    Artisan::call('storage:link');
    return 'Storage link created';
});

// include route
require __DIR__ . '/admin.php';
require __DIR__ . '/user.php';
