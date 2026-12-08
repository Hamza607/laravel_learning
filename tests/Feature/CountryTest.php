<?php

use Illuminate\Support\Facades\Http;

test('countries endpoint returns formatted external api data', function () {
    config()->set('services.rest_countries.key', 'test-api-key');

    Http::fake([
        'https://api.restcountries.com/countries/v5*' => Http::response([
            'data' => [
                'objects' => [
                    [
                        'names' => ['common' => 'Canada'],
                        'capitals' => [['name' => 'Ottawa']],
                        'region' => 'Americas',
                        'flag' => ['emoji' => '🇨🇦'],
                    ],
                ],
                'meta' => ['total' => 1],
            ],
        ], 200),
    ]);

    $response = $this->getJson('/api/countries');

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'data' => [
                [
                    'names' => ['common' => 'Canada'],
                    'region' => 'Americas',
                ],
            ],
            'meta' => ['total' => 1],
        ]);
});

test('countries endpoint returns error payload when external api fails', function () {
    config()->set('services.rest_countries.key', 'test-api-key');

    Http::fake([
        'https://api.restcountries.com/countries/v5*' => Http::response([
            'message' => 'Unauthorized',
        ], 401),
    ]);

    $response = $this->getJson('/api/countries');

    $response->assertStatus(401)
        ->assertJson([
            'success' => false,
            'message' => 'External API request failed',
            'errors' => ['message' => 'Unauthorized'],
        ]);
});
