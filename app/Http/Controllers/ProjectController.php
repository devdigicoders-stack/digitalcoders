<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class ProjectController extends Controller
{
    private const API_URL = 'https://digicoders.in/api/projects';

    /**
     * Fetch active projects from the DigiCoders API with caching.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function fetchProjects(?string $type = null, ?int $limit = null): array
    {
        $normalizedType = ($type !== null && $type !== '' && strtolower($type) !== 'all') ? $type : 'all';
        $cacheKey = 'digicoders_projects_'.md5($normalizedType.'_'.($limit ?? 'all'));

        return Cache::remember($cacheKey, 1800, function () use ($normalizedType, $limit): array {
            try {
                $query = array_filter([
                    'type' => $normalizedType !== 'all' ? $normalizedType : null,
                    'limit' => $limit,
                ], static fn ($value): bool => $value !== null);

                $response = Http::withoutVerifying()
                    ->timeout(5)
                    ->withHeaders(['Accept' => 'application/json'])
                    ->get(self::API_URL, $query);

                if ($response->successful()) {
                    $json = $response->json();

                    if (! empty($json['status']) && ! empty($json['data']) && is_array($json['data'])) {
                        $projects = array_values(array_filter($json['data'], static function ($item): bool {
                            $status = $item['status'] ?? false;

                            return $status === true || $status === 'true' || $status === 1 || $status === '1';
                        }));

                        if ($limit !== null) {
                            $projects = array_slice($projects, 0, $limit);
                        }

                        return $projects;
                    }
                }
            } catch (Throwable $e) {
                Log::warning('Failed to fetch projects from API: '.$e->getMessage());
            }

            return [];
        });
    }

    /**
     * Display all active projects with category filtering.
     */
    public function index(Request $request): View
    {
        $activeType = $request->query('type', 'all');
        if (! in_array($activeType, ['all', 'Website', 'Mobile App', 'Software'], true)) {
            $activeType = 'all';
        }

        $allProjects = self::fetchProjects($activeType);
        $perPage = 12;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = array_slice($allProjects, ($currentPage - 1) * $perPage, $perPage);

        $projects = (new LengthAwarePaginator(
            $currentItems,
            count($allProjects),
            $perPage,
            $currentPage,
            ['path' => $request->url()]
        ))->withQueryString();

        return view('projects.index', [
            'projects' => $projects,
            'activeType' => $activeType,
        ]);
    }
}
