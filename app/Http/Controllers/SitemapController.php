<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate dynamic XML sitemap including homepage, blogs index, and dynamic blog detail URLs.
     */
    public function index(): Response
    {
        $blogs = BlogController::getBlogs();

        $content = view('sitemap', compact('blogs'))->render();

        return response($content, 200)
            ->header('Content-Type', 'text/xml; charset=utf-8');
    }
}
