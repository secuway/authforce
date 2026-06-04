<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\HandlerStack;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class AlsoApi
{

    private Client $client;

    private string $token = '';

    public function __construct(HandlerStack $handler = null)
    {
        if (Cache::has('also_token')) {
            $this->token = Cache::get('also_token');
        } else {
            $this->token = $this->getToken();
        }

        $this->client =  new Client([
            'base_uri' => env('ALSO_API_URL'),
            'headers' => [
                'Acccept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authenticate' => 'CCPSessionId ' . $this->token,
            ],
            'handler' => $handler,
            'verify' => false,
        ]);


    }

    private function getToken(): string
    {
        try {

            $accessClient = new Client([
                'base_uri' => env('ALSO_API_URL'),
                'headers' => [
                    'Content-Type' => 'application/json',
                ],
                'verify' => false,
            ]);

            $response = $accessClient->request('POST', 'GetSessionToken', [
                RequestOptions::JSON => [
                    'username' => env('ALSO_USERNAME'),
                    'password' => env('ALSO_PASSWORD'),
                ]
            ]);

            $accessToken = json_decode($response->getBody()->getContents(), true);

            Cache::put('also_token', $accessToken, 45);

            return $accessToken;

        } catch (\Exception|GuzzleException $e) {
            return '';
        }
    }

    public function execute(string $path, string $method = 'GET', array $params = []): array
    {
        try {
            $response = $this->client->request($method, $path, $params);
            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception|GuzzleException $e) {
            // If not development, log the error to file
            if (env('APP_ENV') === 'local') {
                dd($e->getResponse()->getBody()->getContents());
            }
            Log::error('Also API Error: ' . $e->getMessage());

            return [];
        }
    }

}
