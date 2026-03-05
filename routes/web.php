<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Models\Site;

Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');
Route::get('/feed', [HomeController::class, 'feed'])->name('feed');
Route::get('/robots.txt', [HomeController::class, 'robots'])->name('robots');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/post/{slug}', [HomeController::class, 'show'])->name('post.show');
Route::post('/post/{slug}/comment', [HomeController::class, 'storeComment'])->name('post.comment');

// Simple test route
Route::get('/test-route', function() {
    return response()->json([
        'message' => 'Route working',
        'current_site' => app()->bound('currentSite') ? app('currentSite')->name : 'No site found'
    ]);
});