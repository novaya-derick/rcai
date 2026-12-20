<?php

use App\Http\Controllers\SiteController;
use App\Livewire\Admin;
use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/* Public site */
Route::get('/', [SiteController::class, 'home'])->name('home');
foreach (['about', 'programs', 'governance', 'partner', 'contact'] as $pageSlug) {
    Route::get("/{$pageSlug}", [SiteController::class, 'page'])->defaults('slug', $pageSlug)->name($pageSlug);
}

/* Auth */
Route::get('/login', Login::class)->middleware('guest')->name('login');
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('home');
})->middleware('auth')->name('logout');

/* Dashboard (CMS) */
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', Admin\Dashboard::class)->name('admin.dashboard');
    Route::get('/settings', Admin\Settings::class)->middleware('can:manage settings')->name('admin.settings');
    Route::get('/pages', Admin\Pages::class)->middleware('can:manage content')->name('admin.pages');
    Route::get('/blocks', Admin\Blocks::class)->middleware('can:manage content')->name('admin.blocks');
    Route::get('/posts', Admin\Posts::class)->middleware('can:manage content')->name('admin.posts');
    Route::get('/media', Admin\MediaLibrary::class)->middleware('can:manage content')->name('admin.media');
    Route::get('/messages', Admin\Messages::class)->middleware('can:manage messages')->name('admin.messages');
    Route::get('/account', Admin\Account::class)->name('admin.account');
});

/* Blog and custom pages (keep last: the {slug} route is a catch-all) */
Route::get('/blog', [SiteController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [SiteController::class, 'post'])->name('blog.show');
Route::get('/{slug}', [SiteController::class, 'page'])->where('slug', '[a-z0-9\-]+')->name('page.show');
