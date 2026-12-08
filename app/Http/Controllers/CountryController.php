<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;

class CountryController extends Controller
{
    public function index(): JsonResponse
    {
        $response = Http::withToken(
            (string) config('services.rest_countries.key')
        )->get('https://api.restcountries.com/countries/v5', [
            'limit' => 100,
            'response_fields' => 'names.common,capitals,region,flag.emoji',
        ]);

        if ($response->failed()) {
            return response()->json([
                'success' => false,
                'message' => 'External API request failed',
                'errors' => $response->json(),
            ], $response->status() ?: 502);
        }

        $apiData = $response->json();

        return response()->json([
            'success' => true,
            'data' => $apiData['data']['objects'] ?? [],
            'meta' => $apiData['data']['meta'] ?? null,
        ]);
    }
}
