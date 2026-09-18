<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $latestBlogs = BlogController::getLatestBlogs(3);

    return view('home.index', compact('latestBlogs'));
});

Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blog/{url}', [BlogController::class, 'show'])->name('blogs.show');
Route::get('/terms-and-conditions', [LegalController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [LegalController::class, 'privacy'])->name('privacy');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', function () {
    $robots = "User-agent: *\nAllow: /\n\nSitemap: ".url('/sitemap.xml');

    return response($robots, 200)->header('Content-Type', 'text/plain');
});
Route::post('/submit-consultation', [ConsultationController::class, 'submit'])->name('consultation.submit');
