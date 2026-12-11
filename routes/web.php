<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $latestBlogs = BlogController::getLatestBlogs(3);
    $clientsData = ClientController::fetchClients(16);
    $projects = ProjectController::fetchProjects(null, 6);

    return view('home.index', [
        'latestBlogs' => $latestBlogs,
        'clients' => $clientsData['clients'],
        'totalClients' => $clientsData['total'],
        'projects' => $projects,
    ]);
});

Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');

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
