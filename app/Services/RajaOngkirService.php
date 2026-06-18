<?php

namespace App\Services;

class RajaOngkirService
{
    protected string $baseUrl;

    protected string $apiKey;

    public function __construct(?string $baseUrl = null, ?string $apiKey = null)
    {
        $this->baseUrl = rtrim((string) ($baseUrl ?? env('RAJAONGKIR_BASE_URL', 'https://rajaongkir.komerce.id/api/v1')), '/');
        $this->apiKey = trim((string) ($apiKey ?? env('RAJAONGKIR_API_KEY', '')));
    }

    public function getDestination(string $search = 'semarang', int $limit = 50): array
    {
        try {
            $response = $this->client()->get('destination/domestic-destination', [
                'query' => [
                    'search' => $search,
                    'limit'  => $limit,
                ],
            ]);

            return $this->normalizeResponse($response->getBody());
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'data'    => [],
                'raw'     => null,
            ];
        }
    }

    public function getCost(int|string $origin, int|string $destination, int|string $weight, string $courier = 'jne'): array
    {
        try {
            $response = $this->client([
                'Content-Type' => 'application/x-www-form-urlencoded',
            ])->post('calculate/domestic-cost', [
                'body' => http_build_query([
                    'origin'      => $origin,
                    'destination' => $destination,
                    'weight'      => $weight,
                    'courier'     => $courier,
                ]),
            ]);

            return $this->normalizeResponse($response->getBody());
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'data'    => [],
                'raw'     => null,
            ];
        }
    }

    protected function client(array $extraHeaders = [])
    {
        return service('curlrequest', [
            'baseURI' => $this->baseUrl . '/',
            'timeout'      => 30,
            'http_errors'  => false,
            'headers' => array_merge([
                'Accept' => 'application/json',
                'key'    => $this->apiKey,
            ], $extraHeaders),
        ], null, null, false);
    }

    protected function normalizeResponse(string $body): array
    {
        $decoded = json_decode($body, true);

        if (! is_array($decoded)) {
            return [
                'success' => false,
                'message' => 'Response JSON tidak valid.',
                'data'    => [],
                'raw'     => $body,
            ];
        }

        return [
            'success' => true,
            'message' => $decoded['message'] ?? 'OK',
            'data'    => $decoded['data'] ?? $decoded,
            'raw'     => $decoded,
        ];
    }
}
