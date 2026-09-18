<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class BlogController extends Controller
{
    /**
     * Fetch blogs dynamically from API with caching
     */
    public static function getBlogs(): array
    {
        $cached = Cache::get('digitalcoders_api_blogs_v2');
        if (is_array($cached) && ! empty($cached)) {
            return $cached;
        }

        try {
            $response = Http::timeout(8)
                ->withoutVerifying()
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36',
                    'Accept' => 'application/json',
                ])
                ->get('https://thedigicoders.com/api/blogs', [
                    'location' => 'digitalcoders',
                ]);

            if ($response->successful()) {
                $data = $response->json();
                if (is_array($data) && count($data) > 0) {
                    Cache::put('digitalcoders_api_blogs_v2', $data, 300);

                    return $data;
                }
            }
        } catch (\Throwable $e) {
            // Ignore API connection exceptions
        }

        return is_array($cached) ? $cached : [];
    }

    /**
     * Fetch latest N blogs
     */
    public static function getLatestBlogs(int $limit = 3): array
    {
        $blogs = static::getBlogs();

        return array_slice($blogs, 0, $limit);
    }

    /**
     * Blog listing page
     */
    public function index(Request $request)
    {
        $blogs = static::getBlogs();
        $search = $request->query('search');

        if ($search) {
            $blogs = collect($blogs)->filter(function ($b) use ($search) {
                return str_contains(strtolower($b['title'] ?? ''), strtolower($search)) ||
                    str_contains(strtolower($b['meta_description'] ?? ''), strtolower($search)) ||
                    str_contains(strtolower($b['keywords'] ?? ''), strtolower($search));
            })->values()->all();
        }

        return view('blogs.index', compact('blogs', 'search'));
    }

    /**
     * Blog details page
     */
    public function show(string $url)
    {
        $blogs = static::getBlogs();

        $blog = collect($blogs)->first(function ($b) use ($url) {
            return ($b['url'] ?? '') === $url || ($b['id'] ?? '') === $url;
        });

        // Fallback to first blog if not found by exact slug
        if (! $blog && count($blogs) > 0) {
            $blog = $blogs[0];
        }

        if (! $blog) {
            abort(404);
        }

        // Decode FAQs
        $faqs = [];
        if (! empty($blog['faqs'])) {
            if (is_array($blog['faqs'])) {
                $faqs = $blog['faqs'];
            } elseif (is_string($blog['faqs'])) {
                $faqs = json_decode($blog['faqs'], true) ?? [];
            }
        }

        // Get related / recent blogs excluding current
        $relatedBlogs = collect($blogs)->reject(function ($b) use ($blog) {
            return ($b['url'] ?? '') === ($blog['url'] ?? '');
        })->take(3);

        $allBlogs = $blogs;

        return view('blogs.show', compact('blog', 'faqs', 'relatedBlogs', 'allBlogs', 'blogs'));
    }
}
