<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\RegisterController;
use App\Http\Controllers\Admin\Auth\ResetPasswordController;
use App\Http\Controllers\Admin\CacheController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/admin', function () {
    return redirect()->route('admin.dashboard');
});

Route::prefix('admin')->group(function () {
    // Register
    Route::get('/register', [RegisterController::class, 'show'])->name('admin.register');
    Route::post('/register', [RegisterController::class, 'store']);

    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'Adminlogin'])->middleware('throttle:10,1');

    // logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('admin.logout');

    // forget password
    Route::get('/forgetpassword', [ForgotPasswordController::class, 'create'])->name('admin.forgetpassword');
    Route::post('/forgetpassword', [ForgotPasswordController::class, 'store'])->middleware('throttle:3,60');

    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'store']);
});

// middle ware route
Route::middleware(['auth', 'role:admin,sales,sup_admin,sub_admin'])->group(function () {
    Route::prefix('admin')->group(function () {
        // dashboard
        Route::get('/dashboard', [AdminController::class, 'adminDashboard'])->name('admin.dashboard');

        // role and permission
        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');

        Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
        Route::post('/permissions', [PermissionController::class, 'store'])->name('permissions.store');
        Route::put('/permissions/{permission}', [PermissionController::class, 'update'])->name('permissions.update');
        Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])->name('permissions.destroy');

        // menu
        Route::get('/menus', [MenuController::class, 'index'])->name('menu.index');
        Route::post('/menus', [MenuController::class, 'store'])->name('menus.store');
        Route::put('/menus/{menu}', [MenuController::class, 'update'])->name('menus.update');
        Route::delete('/menus/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy');

        // users
        Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::match(['post', 'put'], 'users/{user?}', [UserController::class, 'store'])->name('admin.users.store');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');

        // profile
        Route::get('/profile', [ProfileController::class, 'edit'])->name('admin.profile');
        Route::post('/profile', [ProfileController::class, 'update'])->name('admin.profile.update');

        // Site Setting
        Route::get('/sitesettings', [SiteSettingController::class, 'edit'])->name('admin.sitesetting');
        Route::post('/sitesetting/update', [SiteSettingController::class, 'update'])->name('admin.sitesetting.update');

        Route::get('/notifications', [AdminController::class, 'notifications'])->name('notifications.index');
        Route::post('/clear-cache', [CacheController::class, 'clear'])->name('clear-cache');

        // portfolio content
        Route::middleware('can:portfolio.manage')->prefix('portfolio')->name('portfolio.')->group(function () {
            Route::redirect('/', '/admin/portfolio/profile');
            Route::post('/github', [PortfolioController::class, 'github'])->middleware('throttle:6,1')->name('github');
            Route::get('/profile', [PortfolioController::class, 'profile'])->name('profile');
            Route::post('/profile', [PortfolioController::class, 'updateProfile'])->name('profile.update');
            Route::get('/{resource}', [PortfolioController::class, 'index'])->name('index');
            Route::post('/{resource}/{id?}', [PortfolioController::class, 'save'])->whereNumber('id')->name('save');
            Route::delete('/{resource}/{id}', [PortfolioController::class, 'destroy'])->whereNumber('id')->name('destroy');
        });

        // contact
        Route::put('/contact/{contact}', [AdminController::class, 'readContact'])->name('admin.contact.read');
        Route::delete('/contact/{contact}', [AdminController::class, 'destroyContact'])->name('admin.contact.destroy');
    });
});

// multi language route
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');
