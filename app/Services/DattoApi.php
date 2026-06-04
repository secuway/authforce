<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\HandlerStack;

class DattoApi
{
    private Client $client;

    public function __construct(HandlerStack $handler = null)
    {
        $this->client =  new Client([
            'base_uri' => env('DATTO_API_URL'),
            'headers' => [
                'Authorization' => 'Basic ' . base64_encode(env('DATTO_PUBLIC_KEY') . ':' . env('DATTO_SECRET_KEY')),
                'Content-Type' => 'application/json',
            ],
            'handler' => $handler,
            'verify' => false,
        ]);
    }

    public function execute(string $path, string $method = 'GET', array $params = []): array
    {
        try {
            $response = $this->client->request($method, $path, $params);
            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception|GuzzleException $e) {
            return [];
        }
    }

}
