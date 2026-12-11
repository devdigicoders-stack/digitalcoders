<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class ClientController extends Controller
{
    private const API_URL = 'https://digicoders.in/api/clients';

    /**
     * Fetch clients from the DigiCoders API with caching.
     *
     * @return array{clients: array<int, array<string, mixed>>, total: int}
     */
    public static function fetchClients(?int $limit = null): array
    {
        $payload = Cache::remember('digicoders_clients_list', 3600, function (): array {
            try {
                $response = Http::acceptJson()
                    ->timeout(10)
                    ->get(self::API_URL);

                if ($response->successful()) {
                    $json = $response->json();

                    if (is_array($json) && ($json['status'] ?? false) === true && is_array($json['data'] ?? null)) {
                        return [
                            'clients' => $json['data'],
                            'total' => (int) ($json['total'] ?? count($json['data'])),
                        ];
                    }
                }
            } catch (Throwable $e) {
                Log::warning('Failed to fetch clients from API: '.$e->getMessage());
            }

            return [
                'clients' => [],
                'total' => 0,
            ];
        });

        $clients = $payload['clients'];

        if ($limit !== null) {
            $clients = array_slice($clients, 0, $limit);
        }

        return [
            'clients' => $clients,
            'total' => $payload['total'],
        ];
    }

    /**
     * Display all clients with their logos and names.
     */
    public function index(): View
    {
        $result = self::fetchClients();

        return view('clients.index', [
            'clients' => $result['clients'],
            'totalClients' => $result['total'],
        ]);
    }
}
