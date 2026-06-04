<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\RequestOptions;
use Illuminate\Support\Facades\Log;

class GravityZone
{
    private Client $client;

    public function __construct(HandlerStack $handler = null)
    {
        $this->client = new Client([
            'base_uri' => env('BITDEFENDER_API_URL'),
            'headers' => [
                'Authorization' => 'Basic ' . base64_encode(env('BITDEFENDER_API_KEY') . ':'),
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            'handler' => $handler,
            'verify' => false,
        ]);
    }

    private function executeJsonRpc(string $service, string $method, array $params = []): array
    {
        $json = [
            'id' => uniqid('gz_', true),
            'jsonrpc' => '2.0',
            'method' => $method,
            'params' => $params,
        ];

        Log::info('GravityZone JSON-RPC request', [
            'service' => $service,
            'method' => $method,
            'payload' => $json,
        ]);

        try {
            $response = $this->client->post($service, [
                RequestOptions::JSON => $json,
            ]);

            $decoded = $this->decodeGravityZoneResponse($response);

            Log::info('GravityZone JSON-RPC response', [
                'service' => $service,
                'method' => $method,
                'status' => $response->getStatusCode(),
                'response' => $decoded,
            ]);

            if (isset($decoded['error'])) {
                Log::error('GravityZone API returned an error.', [
                    'service' => $service,
                    'method' => $method,
                    'params' => $params,
                    'error' => $decoded['error'],
                ]);
            }

            return $decoded;
        } catch (\Exception|GuzzleException $e) {
            Log::error('GravityZone API request failed.', [
                'service' => $service,
                'method' => $method,
                'params' => $params,
                'message' => $e->getMessage(),
                'exception' => $e,
            ]);

            return [
                'id' => $json['id'],
                'jsonrpc' => '2.0',
                'error' => [
                    'message' => $e->getMessage(),
                ],
            ];
        }
    }

    private function decodeGravityZoneResponse($response): array
    {
        $body = $response->getBody()->getContents();
        $decoded = json_decode($body, true);

        if (!is_array($decoded) || empty($decoded)) {
            return [
                'error' => [
                    'message' => 'GravityZone gaf een lege of ongeldige response terug.',
                    'raw_body' => $body,
                ],
            ];
        }

        return $decoded;
    }

    public function getNetwork(): array
    {
        return $this->executeJsonRpc('network', 'getCompaniesList');
    }

    public function registerPush($events, $status = 1): array
    {
        $url = route('bitdefender.callback.handle');

        if (env('APP_ENV') === 'local') {
            $url = 'https://3e46-62-45-91-185.ngrok-free.app/api/bitdefender/callback';
        }

        $subscribeToEventTypes = [];

        foreach ($events as $event) {
            $subscribeToEventTypes[$event] = true;
        }

        return $this->executeJsonRpc('push', 'setPushEventSettings', [
            'status' => (int) $status,
            'serviceType' => 'jsonRPC',
            'serviceSettings' => [
                'url' => $url,
                'authorization' => 'X-GravityZone-Secret ' . env('CERT_PASSWORD'),
                'requireValidSslCertificate' => true,
            ],
            'subscribeToEventTypes' => $subscribeToEventTypes,
        ]);
    }

    public function getMonthlyUsage(string $companyId, int $month = null, int $year = null): array
    {
        if ($month === null) {
            $month = date('m', strtotime('-1 month'));
        }

        if ($year === null) {
            $year = date('Y', strtotime('-1 month'));
        }

        return $this->executeJsonRpc('licensing', 'getMonthlyUsage', [
            'targetMonth' => $month . '/' . $year,
            'companyId' => $companyId,
        ]);
    }

    public function quarantineFile(string $endpointId, string $filePath): array
    {
        return $this->executeJsonRpc('quarantine/computers', 'createAddFileToQuarantineTask', [
            'endpointIds' => [
                $endpointId,
            ],
            'filePath' => $filePath,
        ]);
    }

    public function getQuarantineItemsList(string $companyId, string $endpointId = null, string $filePath = null): array
    {
        $params = [
            'companyId' => $companyId,
        ];

        if ($endpointId) {
            $params['endpointId'] = $endpointId;
        }

        if ($filePath) {
            $params['filePath'] = $filePath;
        }

        return $this->executeJsonRpc('quarantine/computers', 'getQuarantineItemsList', $params);
    }

    public function removeQuarantineItems(array $quarantineItemIds): array
    {
        return $this->executeJsonRpc('quarantine/computers', 'createRemoveQuarantineItemTask', [
            'quarantineItemsIds' => $quarantineItemIds,
        ]);
    }

    public function createReconfigureClientTask(
        string $endpointId,
        array $modules = [],
        array $roles = [],
        int $scanModeType = 1,
        int $productType = 0
    ): array {
        $defaultModules = [
            'advancedThreatControl' => 1,
            'firewall' => 1,
            'contentControl' => 1,
            'deviceControl' => 1,
            'powerUser' => 1,
            'encryption' => 1,
            'advancedAntiExploit' => 1,
            'containerProtection' => 1,
            'edrSensor' => 1,
            'patchManagement' => 1,
            'networkAttackDefense' => 1,
            'integrityMonitoring' => 1,
        ];

        $defaultRoles = [
            'relay' => 0,
            'exchange' => 0,
        ];

        return $this->executeJsonRpc('network', 'createReconfigureClientTask', [
            'targetIds' => [
                $endpointId,
            ],
            'scheduler' => [
                'type' => 1,
            ],
            'modules' => array_merge($defaultModules, $modules),
            'scanMode' => [
                'type' => $scanModeType,
            ],
            'roles' => array_merge($defaultRoles, $roles),
            'productType' => $productType,
        ]);
    }

    public function uninstallEndpoint(string $endpointId): array
    {
        Log::warning('GravityZone uninstallEndpoint was called, but createReconfigureClientTask cannot uninstall agents.', [
            'endpoint_id' => $endpointId,
        ]);

        return [
            'error' => [
                'message' => 'Uninstall via createReconfigureClientTask wordt niet ondersteund. Gebruik deze methode alleen voor reconfigure taken.',
                'details' => 'createReconfigureClientTask accepteert geen uninstall/type parameter.',
            ],
        ];
    }

    public function getEndpointsList(array $params = []): array
    {
        return $this->executeJsonRpc('network', 'getEndpointsList', array_merge([
            'page' => 1,
            'perPage' => 100,
        ], $params));
    }

    public function getEndpointDetails(string $endpointId): array
    {
        return $this->executeJsonRpc('network', 'getEndpointDetails', [
            'endpointId' => $endpointId,
        ]);
    }

    public function getManagedEndpointDetails(string $endpointId): array
    {
        return $this->executeJsonRpc('network/computers', 'getManagedEndpointDetails', [
            'endpointId' => $endpointId,
        ]);
    }

    public function getNetworkInventoryItems(array $params = []): array
    {
        return $this->executeJsonRpc('network', 'getNetworkInventoryItems', array_merge([
            'page' => 1,
            'perPage' => 100,
        ], $params));
    }
}
