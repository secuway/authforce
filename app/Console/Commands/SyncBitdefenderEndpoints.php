<?php

namespace App\Console\Commands;

use App\Models\BitdefenderEndpoint;
use App\Models\Company;
use App\Services\GravityZone;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Throwable;

class SyncBitdefenderEndpoints extends Command
{
    protected $signature = 'app:sync-bitdefender-endpoints
        {--fresh : Soft delete endpoints that are not returned by GravityZone}
        {--force-fresh : Allow fresh sync to delete even when returned endpoint count looks low}
        {--debug : Show extra output while syncing}
        {--debug-raw : Save raw Bitdefender responses to storage/logs}
        {--debug-limit=3 : Number of raw responses/endpoints to save}
        {--managed-details : Enrich managed endpoints with getManagedEndpointDetails}
        {--managed-details-limit=0 : Limit managed endpoint detail calls, 0 means no limit}
        {--endpoint-list-details : Enrich endpoints using getEndpointsList with scan/update options}';

    protected $description = 'Sync Bitdefender GravityZone endpoints into the local database';

    private int $debugRawResponseCount = 0;

    private int $debugRawEndpointCount = 0;

    private int $managedDetailsCount = 0;

    public function handle(): int
    {
        $this->info('Starting Bitdefender endpoint sync...');

        try {
            $gravityZone = new GravityZone();

            $companyLookup = $this->buildCompanyLookup();
            $companyNameLookup = $this->buildCompanyNameLookup();

            $this->debugLine('Company lookup count: ' . count($companyLookup));
            $this->debugLine('Company name lookup count: ' . count($companyNameLookup));
            $this->debugLine('Current local endpoint count before sync: ' . BitdefenderEndpoint::query()->count());

            $endpoints = $this->fetchInventoryTreeEndpoints(
                gravityZone: $gravityZone,
                companyLookup: $companyLookup,
                companyNameLookup: $companyNameLookup
            );

            $this->info('Fetched ' . count($endpoints) . ' endpoint(s) from GravityZone inventory.');

            $endpointListLookup = [];

            if ($this->option('endpoint-list-details')) {
                $endpointListLookup = $this->fetchEndpointsListLookup($gravityZone);
                $this->info('Fetched ' . count($endpointListLookup) . ' endpoint(s) from getEndpointsList.');

                $endpoints = $this->mergeEndpointListIntoInventoryEndpoints(
                    endpoints: $endpoints,
                    endpointListLookup: $endpointListLookup
                );

                $this->info('Total endpoint(s) after merge: ' . count($endpoints));
            }

            $this->debugCompanyCoverage($endpoints);

            $syncedAt = now();
            $seenEndpointIds = [];

            $bar = $this->output->createProgressBar(count($endpoints));
            $bar->start();

            foreach ($endpoints as $endpoint) {
                if ($this->isDeletedFolderEndpoint($endpoint)) {
                    $this->debugLine('Skipped deleted folder endpoint before save: ' . ($endpoint['id'] ?? 'unknown'));
                    $bar->advance();
                    continue;
                }

                $endpointId = $endpoint['id'] ?? null;

                if ($endpointId && isset($endpointListLookup[$endpointId])) {
                    $endpoint['endpointListDetails'] = $endpointListLookup[$endpointId];
                }

                $endpoint = $this->enrichEndpointWithManagedDetails($gravityZone, $endpoint);

                $formatted = $this->formatEndpoint($endpoint, $syncedAt);

                if (!empty($formatted['company_id']) && isset($companyLookup[$formatted['company_id']])) {
                    $formatted['company_name'] = $companyLookup[$formatted['company_id']]['name'];
                }

                if (!$formatted['endpoint_id']) {
                    $bar->advance();
                    continue;
                }

                $seenEndpointIds[] = $formatted['endpoint_id'];

                BitdefenderEndpoint::withTrashed()->updateOrCreate(
                    [
                        'endpoint_id' => $formatted['endpoint_id'],
                    ],
                    array_merge($formatted, [
                        'deleted_at' => null,
                    ])
                );

                $bar->advance();
            }

            $bar->finish();
            $this->newLine();

            if ($this->option('fresh')) {
                $seenEndpointIds = array_values(array_unique(array_filter($seenEndpointIds)));

                $localEndpointCount = BitdefenderEndpoint::query()->count();
                $seenEndpointCount = count($seenEndpointIds);
                $forceFresh = (bool) $this->option('force-fresh');

                if ($seenEndpointCount === 0 && !$forceFresh) {
                    $this->error('Fresh sync aborted: GravityZone returned 0 endpoint IDs. No endpoints were soft deleted.');
                } elseif (!$forceFresh && $localEndpointCount > 0 && $seenEndpointCount < ($localEndpointCount * 0.75)) {
                    $this->error(
                        "Fresh sync aborted: GravityZone returned {$seenEndpointCount} endpoint(s), " .
                        "but local database has {$localEndpointCount}. This looks like a partial sync. " .
                        "Use --force-fresh if you really want to delete missing endpoints."
                    );
                } else {
                    $deletedCount = BitdefenderEndpoint::query()
                        ->whereNotIn('endpoint_id', $seenEndpointIds)
                        ->where('synced_at', '<', $syncedAt)
                        ->delete();

                    $this->warn("Soft deleted {$deletedCount} endpoint(s) that were not returned by GravityZone.");
                }
            }

            if ($this->option('managed-details')) {
                $this->info('Managed endpoint detail calls: ' . $this->managedDetailsCount);
            }

            $this->info('Current local endpoint count after sync: ' . BitdefenderEndpoint::query()->count());

            $coveredCompanies = BitdefenderEndpoint::query()
                ->whereNotNull('company_id')
                ->where('company_id', '!=', '')
                ->distinct()
                ->count('company_id');

            $this->info('Companies with active synced endpoints: ' . $coveredCompanies);
            $this->info('Bitdefender endpoint sync completed.');

            if ($this->option('debug-raw')) {
                $this->warn('Raw debug files were saved to: ' . storage_path('logs'));
            }

            return self::SUCCESS;
        } catch (Throwable $e) {
            Log::error('Bitdefender endpoint sync failed: ' . $e->getMessage(), [
                'exception' => $e,
            ]);

            $this->error('Sync failed: ' . $e->getMessage());

            return self::FAILURE;
        }
    }

    private function buildCompanyLookup(): array
    {
        return Company::query()
            ->whereNotNull('bitdefender_id')
            ->where('bitdefender_id', '!=', '')
            ->get()
            ->mapWithKeys(fn (Company $company) => [
                $company->bitdefender_id => [
                    'id' => $company->bitdefender_id,
                    'name' => $company->name,
                ],
            ])
            ->all();
    }

    private function buildCompanyNameLookup(): array
    {
        return Company::query()
            ->whereNotNull('name')
            ->get()
            ->mapWithKeys(fn (Company $company) => [
                mb_strtolower($company->name) => [
                    'id' => $company->bitdefender_id,
                    'name' => $company->name,
                ],
            ])
            ->all();
    }

    private function fetchInventoryTreeEndpoints(
        GravityZone $gravityZone,
        array $companyLookup = [],
        array $companyNameLookup = []
    ): array {
        $endpointTypes = [5, 6, 7];

        $queue = [
            [
                'parent_id' => null,
                'company_id' => null,
                'company_name' => null,
                'path' => [],
            ],
        ];

        $visited = [];
        $endpoints = [];

        while (!empty($queue)) {
            $current = array_shift($queue);

            $parentId = $current['parent_id'];
            $visitKey = $parentId ?: 'root';

            if (isset($visited[$visitKey])) {
                continue;
            }

            $visited[$visitKey] = true;

            $this->debugLine('');
            $this->debugLine('Reading parent: ' . $visitKey);
            $this->debugLine('Queue remaining: ' . count($queue));
            $this->debugLine('Visited count: ' . count($visited));

            $items = $this->fetchInventoryPageItems($gravityZone, $parentId);

            $this->debugLine('Items returned for parent ' . $visitKey . ': ' . count($items));

            foreach ($items as $item) {
                $type = (int) ($item['type'] ?? 0);
                $id = $item['id'] ?? null;
                $name = $item['name'] ?? null;

                $contextCompanyId = $current['company_id'];
                $contextCompanyName = $current['company_name'];

                if (!empty($item['companyId']) && isset($companyLookup[$item['companyId']])) {
                    $contextCompanyId = $companyLookup[$item['companyId']]['id'];
                    $contextCompanyName = $companyLookup[$item['companyId']]['name'];
                }

                if ($id && isset($companyLookup[$id])) {
                    $contextCompanyId = $companyLookup[$id]['id'];
                    $contextCompanyName = $companyLookup[$id]['name'];
                }

                if ($name) {
                    $normalizedName = mb_strtolower($name);

                    if (isset($companyNameLookup[$normalizedName])) {
                        $contextCompanyId = $companyNameLookup[$normalizedName]['id'];
                        $contextCompanyName = $companyNameLookup[$normalizedName]['name'];
                    }
                }

                $path = [
                    ...$current['path'],
                    $name,
                ];

                if (in_array($type, $endpointTypes, true)) {
                    if (!$id) {
                        $this->debugLine('Skipped endpoint-like item without ID.');
                        continue;
                    }

                    if (isset($endpoints[$id])) {
                        $this->debugLine('Skipped duplicate endpoint: ' . $id);
                        continue;
                    }

                    $item['companyId'] = $item['companyId'] ?? $contextCompanyId;
                    $item['companyName'] = $item['companyName'] ?? $contextCompanyName;
                    $item['inventoryPath'] = array_values(array_filter($path));

                    if ($this->isDeletedFolderEndpoint($item)) {
                        $this->debugLine('Skipped endpoint in Deleted folder: ' . $id);
                        continue;
                    }

                    $this->debugEndpointFields($item);
                    $this->debugRawEndpoint($item);

                    $endpoints[$id] = $item;
                    continue;
                }

                if ($id) {
                    $queue[] = [
                        'parent_id' => $id,
                        'company_id' => $contextCompanyId,
                        'company_name' => $contextCompanyName,
                        'path' => $path,
                    ];
                }
            }
        }

        return array_values($endpoints);
    }

    private function fetchInventoryPageItems(GravityZone $gravityZone, ?string $parentId = null): array
    {
        $page = 1;
        $perPage = 100;
        $items = [];

        do {
            $params = [
                'page' => $page,
                'perPage' => $perPage,
                'options' => [
                    'endpoints' => [
                        'returnProductOutdated' => true,
                        'includeScanLogs' => true,
                    ],
                ],
            ];

            if ($parentId) {
                $params['parentId'] = $parentId;
            }

            if ($this->option('debug')) {
                $this->line('');
                $this->line('GravityZone getNetworkInventoryItems params:');
                $this->line(json_encode($params, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
            }

            $response = $gravityZone->getNetworkInventoryItems($params);

            $this->debugRawResponse('network-inventory-response', [
                'parent_id' => $parentId,
                'params' => $params,
                'response' => $response,
            ]);

            if (isset($response['error'])) {
                $this->error('GravityZone error response:');
                $this->line(json_encode($response['error'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

                throw new \RuntimeException(
                    $response['error']['message'] ?? 'GravityZone fout bij ophalen network inventory.'
                );
            }

            $resultItems = data_get($response, 'result.items', []);

            if ($this->option('debug')) {
                $this->line(sprintf(
                    'Returned items: %d | total: %s | page: %s/%s',
                    count($resultItems),
                    data_get($response, 'result.total', '-'),
                    data_get($response, 'result.page', $page),
                    data_get($response, 'result.pagesCount', '-')
                ));

                $types = collect($resultItems)
                    ->countBy(fn ($item) => (string) ($item['type'] ?? 'unknown'))
                    ->all();

                $this->line('Returned item types: ' . json_encode($types));
            }

            foreach ($resultItems as $item) {
                $items[] = $item;
            }

            $pagesCount = $this->resolvePagesCount($response, $perPage);
            $hasMoreRecords = (bool) data_get($response, 'result.hasMoreRecords', false);

            $this->debugLine(sprintf(
                'Pagination debug: requested page=%s, response page=%s, perPage=%s, total=%s, pagesCount=%s, hasMoreRecords=%s',
                $page,
                data_get($response, 'result.page', '-'),
                data_get($response, 'result.perPage', '-'),
                data_get($response, 'result.total', '-'),
                $pagesCount,
                $hasMoreRecords ? 'true' : 'false'
            ));

            $page++;
        } while ($hasMoreRecords || $page <= max(1, $pagesCount));

        return $items;
    }

    private function fetchEndpointsListLookup(GravityZone $gravityZone): array
    {
        $page = 1;
        $perPage = 100;
        $lookup = [];

        do {
            $params = [
                'page' => $page,
                'perPage' => $perPage,
                'filters' => [
                    'depth' => [
                        'allItemsRecursively' => true,
                    ],
                ],
                'options' => [
                    'returnProductOutdated' => true,
                    'includeScanLogs' => true,
                ],
            ];

            if ($this->option('debug')) {
                $this->line('');
                $this->line('GravityZone getEndpointsList params:');
                $this->line(json_encode($params, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
            }

            $response = $gravityZone->getEndpointsList($params);

            $this->debugRawResponse('endpoints-list-response', [
                'params' => $params,
                'response' => $response,
            ]);

            if (isset($response['error'])) {
                $this->debugLine('getEndpointsList error: ' . ($response['error']['message'] ?? 'Unknown error'));
                break;
            }

            $items = data_get($response, 'result.items', []);

            if ($this->option('debug')) {
                $this->line(sprintf(
                    'getEndpointsList returned items: %d | total: %s | page: %s/%s',
                    count($items),
                    data_get($response, 'result.total', '-'),
                    data_get($response, 'result.page', $page),
                    data_get($response, 'result.pagesCount', '-')
                ));
            }

            foreach ($items as $item) {
                $id = $item['id'] ?? null;

                if (!$id) {
                    continue;
                }

                $this->debugEndpointListFields($item);

                $lookup[$id] = $item;
            }

            $pagesCount = $this->resolvePagesCount($response, $perPage);
            $hasMoreRecords = (bool) data_get($response, 'result.hasMoreRecords', false);

            $this->debugLine(sprintf(
                'Pagination debug: requested page=%s, response page=%s, perPage=%s, total=%s, pagesCount=%s, hasMoreRecords=%s',
                $page,
                data_get($response, 'result.page', '-'),
                data_get($response, 'result.perPage', '-'),
                data_get($response, 'result.total', '-'),
                $pagesCount,
                $hasMoreRecords ? 'true' : 'false'
            ));

            $page++;
        } while ($hasMoreRecords || $page <= max(1, $pagesCount));

        return $lookup;
    }

    private function enrichEndpointWithManagedDetails(GravityZone $gravityZone, array $endpoint): array
    {
        if (!$this->option('managed-details')) {
            return $endpoint;
        }

        $endpointId = $endpoint['id'] ?? null;
        $details = $endpoint['details'] ?? [];
        $isManaged = (bool) ($details['isManaged'] ?? $endpoint['isManaged'] ?? false);
        $managedWithBest = (bool) ($details['managedWithBest'] ?? $endpoint['managedWithBest'] ?? false);

        if (!$endpointId || !$isManaged || !$managedWithBest) {
            return $endpoint;
        }

        $limit = (int) $this->option('managed-details-limit');

        if ($limit > 0 && $this->managedDetailsCount >= $limit) {
            return $endpoint;
        }

        $this->managedDetailsCount++;

        $this->debugLine('Fetching managed endpoint details for: ' . $endpointId);

        try {
            $response = $gravityZone->getManagedEndpointDetails($endpointId);

            $this->debugRawResponse('managed-endpoint-details-response', [
                'endpoint_id' => $endpointId,
                'response' => $response,
            ]);

            if (isset($response['error'])) {
                $this->debugLine('Managed endpoint details error for ' . $endpointId . ': ' . ($response['error']['message'] ?? 'Unknown error'));

                return $endpoint;
            }

            $managedDetails = $response['result'] ?? [];

            if (!is_array($managedDetails)) {
                return $endpoint;
            }

            $endpoint['managedDetails'] = $managedDetails;

            $this->debugManagedEndpointFields($endpointId, $managedDetails);

            return $endpoint;
        } catch (Throwable $e) {
            $this->debugLine('Managed endpoint details exception for ' . $endpointId . ': ' . $e->getMessage());

            return $endpoint;
        }
    }

    private function formatEndpoint(array $endpoint, Carbon $syncedAt): array
    {
        $details = $endpoint['details'] ?? [];
        $managedDetails = $endpoint['managedDetails'] ?? [];
        $endpointListDetails = $endpoint['endpointListDetails'] ?? [];
        $endpointListDetailsDetails = $endpointListDetails['details'] ?? [];

        $lastSeen = $this->findFirstDate([
            data_get($details, 'lastSeen'),
            data_get($details, 'lastSeenDate'),
            data_get($details, 'lastSuccessfulScan.date'),
            data_get($details, 'lastSuccessfulScan.endDate'),
            data_get($details, 'lastSuccessfulScan.startDate'),
            data_get($details, 'scanLogs.0.date'),
            data_get($details, 'scanLogs.0.endDate'),
            data_get($details, 'scanLogs.0.startDate'),
            data_get($details, 'lastUpdate'),
            data_get($details, 'lastUpdateDate'),
            data_get($details, 'lastCommunication'),
            data_get($details, 'lastCommunicationDate'),

            data_get($endpointListDetails, 'lastSeen'),
            data_get($endpointListDetails, 'lastSeenDate'),
            data_get($endpointListDetails, 'lastSuccessfulScan.date'),
            data_get($endpointListDetails, 'lastSuccessfulScan.endDate'),
            data_get($endpointListDetails, 'lastSuccessfulScan.startDate'),
            data_get($endpointListDetails, 'scanLogs.0.date'),
            data_get($endpointListDetails, 'scanLogs.0.endDate'),
            data_get($endpointListDetails, 'scanLogs.0.startDate'),
            data_get($endpointListDetails, 'lastUpdate'),
            data_get($endpointListDetails, 'lastUpdateDate'),
            data_get($endpointListDetails, 'lastCommunication'),
            data_get($endpointListDetails, 'lastCommunicationDate'),

            data_get($endpointListDetailsDetails, 'lastSeen'),
            data_get($endpointListDetailsDetails, 'lastSeenDate'),
            data_get($endpointListDetailsDetails, 'lastSuccessfulScan.date'),
            data_get($endpointListDetailsDetails, 'lastSuccessfulScan.endDate'),
            data_get($endpointListDetailsDetails, 'lastSuccessfulScan.startDate'),
            data_get($endpointListDetailsDetails, 'scanLogs.0.date'),
            data_get($endpointListDetailsDetails, 'scanLogs.0.endDate'),
            data_get($endpointListDetailsDetails, 'scanLogs.0.startDate'),
            data_get($endpointListDetailsDetails, 'lastUpdate'),
            data_get($endpointListDetailsDetails, 'lastUpdateDate'),
            data_get($endpointListDetailsDetails, 'lastCommunication'),
            data_get($endpointListDetailsDetails, 'lastCommunicationDate'),

            data_get($managedDetails, 'lastSeen'),
            data_get($managedDetails, 'lastSeenDate'),
            data_get($managedDetails, 'lastSuccessfulScan.date'),
            data_get($managedDetails, 'lastSuccessfulScan.endDate'),
            data_get($managedDetails, 'lastSuccessfulScan.startDate'),
            data_get($managedDetails, 'scanLogs.0.date'),
            data_get($managedDetails, 'scanLogs.0.endDate'),
            data_get($managedDetails, 'scanLogs.0.startDate'),
            data_get($managedDetails, 'lastUpdate'),
            data_get($managedDetails, 'lastUpdateDate'),
            data_get($managedDetails, 'lastCommunication'),
            data_get($managedDetails, 'lastCommunicationDate'),

            data_get($endpoint, 'lastSeen'),
            data_get($endpoint, 'lastSeenDate'),
            data_get($endpoint, 'lastSuccessfulScan.date'),
            data_get($endpoint, 'lastUpdate'),
            data_get($endpoint, 'lastCommunication'),
        ]);

        return [
            'endpoint_id' => $endpoint['id'] ?? null,
            'name' => $this->firstAvailable(
                data_get($endpoint, 'name'),
                data_get($details, 'name'),
                data_get($endpointListDetails, 'name'),
                data_get($endpointListDetailsDetails, 'name'),
                data_get($managedDetails, 'name')
            ),
            'label' => $this->firstAvailable(
                data_get($details, 'label'),
                data_get($endpointListDetailsDetails, 'label'),
                data_get($managedDetails, 'label')
            ),
            'fqdn' => $this->firstAvailable(
                data_get($details, 'fqdn'),
                data_get($endpointListDetails, 'fqdn'),
                data_get($endpointListDetailsDetails, 'fqdn'),
                data_get($managedDetails, 'fqdn'),
                data_get($endpoint, 'fqdn')
            ),
            'ip' => $this->firstAvailable(
                data_get($details, 'ip'),
                data_get($endpointListDetails, 'ip'),
                data_get($endpointListDetailsDetails, 'ip'),
                data_get($managedDetails, 'ip'),
                data_get($endpoint, 'ip')
            ),

            'company_id' => $this->firstAvailable(
                data_get($endpoint, 'companyId'),
                data_get($details, 'companyId'),
                data_get($endpointListDetails, 'companyId'),
                data_get($endpointListDetailsDetails, 'companyId'),
                data_get($managedDetails, 'companyId')
            ),
            'company_name' => $this->firstAvailable(
                data_get($endpoint, 'companyName'),
                data_get($details, 'companyName'),
                data_get($endpointListDetails, 'companyName'),
                data_get($endpointListDetailsDetails, 'companyName'),
                data_get($managedDetails, 'companyName')
            ),

            'parent_id' => $endpoint['parentId'] ?? null,
            'group_id' => $this->firstAvailable(
                data_get($details, 'groupId'),
                data_get($endpointListDetailsDetails, 'groupId'),
                data_get($managedDetails, 'groupId'),
                data_get($endpoint, 'parentId')
            ),
            'type' => $endpoint['type'] ?? null,

            'managed' => $this->firstAvailable(
                data_get($details, 'isManaged'),
                data_get($endpointListDetails, 'isManaged'),
                data_get($endpointListDetailsDetails, 'isManaged'),
                data_get($managedDetails, 'isManaged'),
                data_get($endpoint, 'isManaged')
            ),
            'managed_with_best' => $this->firstAvailable(
                data_get($details, 'managedWithBest'),
                data_get($endpointListDetails, 'managedWithBest'),
                data_get($endpointListDetailsDetails, 'managedWithBest'),
                data_get($managedDetails, 'managedWithBest'),
                data_get($endpoint, 'managedWithBest')
            ),
            'online' => $this->firstAvailable(
                data_get($details, 'online'),
                data_get($endpointListDetails, 'online'),
                data_get($endpointListDetailsDetails, 'online'),
                data_get($managedDetails, 'online'),
                data_get($managedDetails, 'status.online'),
                data_get($endpoint, 'online')
            ),

            'machine_type' => $this->firstAvailable(
                data_get($details, 'machineType'),
                data_get($endpointListDetailsDetails, 'machineType'),
                data_get($managedDetails, 'machineType')
            ),
            'operating_system' => $this->firstAvailable(
                data_get($details, 'operatingSystemVersion'),
                data_get($endpointListDetails, 'operatingSystemVersion'),
                data_get($endpointListDetailsDetails, 'operatingSystemVersion'),
                data_get($managedDetails, 'operatingSystemVersion'),
                data_get($managedDetails, 'operatingSystem'),
                data_get($endpoint, 'operatingSystemVersion')
            ),
            'product_outdated' => $this->firstAvailable(
                data_get($details, 'productOutdated'),
                data_get($endpointListDetails, 'productOutdated'),
                data_get($endpointListDetailsDetails, 'productOutdated'),
                data_get($managedDetails, 'productOutdated')
            ),

            'last_seen' => $this->parseDate($lastSeen),
            'last_scan_name' => $this->firstAvailable(
                data_get($details, 'lastSuccessfulScan.name'),
                data_get($endpointListDetails, 'lastSuccessfulScan.name'),
                data_get($endpointListDetailsDetails, 'lastSuccessfulScan.name'),
                data_get($managedDetails, 'lastSuccessfulScan.name')
            ),
            'policy_name' => $this->firstAvailable(
                data_get($details, 'policy.name'),
                data_get($endpointListDetails, 'policy.name'),
                data_get($endpointListDetailsDetails, 'policy.name'),
                data_get($managedDetails, 'policy.name')
            ),

            'macs' => $this->firstAvailable(
                data_get($details, 'macs'),
                data_get($endpointListDetailsDetails, 'macs'),
                data_get($managedDetails, 'macs'),
                []
            ),
            'inventory_path' => $endpoint['inventoryPath'] ?? [],
            'raw' => $endpoint,

            'synced_at' => $syncedAt,
        ];
    }

    private function resolvePagesCount(array $response, int $fallbackPerPage = 100): int
    {
        $pagesCount = (int) data_get($response, 'result.pagesCount', 0);

        if ($pagesCount > 0) {
            return $pagesCount;
        }

        $total = (int) data_get($response, 'result.total', 0);
        $perPage = (int) data_get($response, 'result.perPage', $fallbackPerPage);

        if ($total <= 0 || $perPage <= 0) {
            return 1;
        }

        return (int) ceil($total / $perPage);
    }

    private function debugCompanyCoverage(array $endpoints): void
    {
        $expectedCompanies = Company::query()
            ->whereNotNull('bitdefender_id')
            ->where('bitdefender_id', '!=', '')
            ->orderBy('name')
            ->get(['name', 'bitdefender_id']);

        $endpointCompanyIds = collect($endpoints)
            ->map(fn (array $endpoint) => $this->firstAvailable(
                data_get($endpoint, 'companyId'),
                data_get($endpoint, 'details.companyId'),
                data_get($endpoint, 'endpointListDetails.companyId'),
                data_get($endpoint, 'endpointListDetails.details.companyId')
            ))
            ->filter()
            ->unique()
            ->values();

        $this->info('Bitdefender companies in local database: ' . $expectedCompanies->count());
        $this->info('Companies found in synced endpoint data: ' . $endpointCompanyIds->count());

        $missingCompanies = $expectedCompanies
            ->filter(fn (Company $company) => !$endpointCompanyIds->contains($company->bitdefender_id))
            ->values();

        if ($missingCompanies->isEmpty()) {
            $this->info('All local Bitdefender companies have at least one endpoint in the synced data.');
            return;
        }

        $this->warn('Companies with bitdefender_id but no endpoint returned by this sync:');

        foreach ($missingCompanies as $company) {
            $this->warn(" - {$company->name} ({$company->bitdefender_id})");
        }
    }

    private function debugLine(string $message): void
    {
        if (!$this->option('debug')) {
            return;
        }

        $this->line($message);
    }

    private function debugRawResponse(string $name, array $payload): void
    {
        if (!$this->option('debug-raw')) {
            return;
        }

        $limit = max(1, (int) $this->option('debug-limit'));

        if ($this->debugRawResponseCount >= $limit) {
            return;
        }

        $this->debugRawResponseCount++;

        $file = storage_path(
            'logs/bitdefender-' . $name . '-' . now()->format('Ymd-His') . '-' . $this->debugRawResponseCount . '.json'
        );

        file_put_contents(
            $file,
            json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        );

        $this->warn('Saved raw Bitdefender response: ' . $file);
    }

    private function debugRawEndpoint(array $endpoint): void
    {
        if (!$this->option('debug-raw')) {
            return;
        }

        $limit = max(1, (int) $this->option('debug-limit'));

        if ($this->debugRawEndpointCount >= $limit) {
            return;
        }

        $this->debugRawEndpointCount++;

        $file = storage_path(
            'logs/bitdefender-endpoint-sample-' . now()->format('Ymd-His') . '-' . $this->debugRawEndpointCount . '.json'
        );

        file_put_contents(
            $file,
            json_encode($endpoint, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        );

        $this->warn('Saved raw endpoint sample: ' . $file);
    }

    private function debugEndpointFields(array $endpoint): void
    {
        if (!$this->option('debug')) {
            return;
        }

        $details = $endpoint['details'] ?? [];

        $this->line('');
        $this->line('Endpoint sample fields:');
        $this->line('Top level keys: ' . implode(', ', array_keys($endpoint)));

        if (is_array($details)) {
            $this->line('Details keys: ' . implode(', ', array_keys($details)));
        }

        $interesting = [
            'id' => data_get($endpoint, 'id'),
            'name' => data_get($endpoint, 'name'),
            'type' => data_get($endpoint, 'type'),
            'companyId' => data_get($endpoint, 'companyId'),
            'companyName' => data_get($endpoint, 'companyName'),
            'details.fqdn' => data_get($endpoint, 'details.fqdn'),
            'details.ip' => data_get($endpoint, 'details.ip'),
            'details.isManaged' => data_get($endpoint, 'details.isManaged'),
            'details.managedWithBest' => data_get($endpoint, 'details.managedWithBest'),
            'details.online' => data_get($endpoint, 'details.online'),
            'details.productOutdated' => data_get($endpoint, 'details.productOutdated'),
            'details.operatingSystemVersion' => data_get($endpoint, 'details.operatingSystemVersion'),
            'details.lastSuccessfulScan' => data_get($endpoint, 'details.lastSuccessfulScan'),
            'details.scanLogs' => data_get($endpoint, 'details.scanLogs'),
            'details.lastSeen' => data_get($endpoint, 'details.lastSeen'),
            'details.lastCommunication' => data_get($endpoint, 'details.lastCommunication'),
            'details.lastUpdate' => data_get($endpoint, 'details.lastUpdate'),
            'inventoryPath' => data_get($endpoint, 'inventoryPath'),
        ];

        $this->line(json_encode($interesting, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }

    private function debugEndpointListFields(array $endpoint): void
    {
        if (!$this->option('debug')) {
            return;
        }

        $details = $endpoint['details'] ?? [];

        $this->line('');
        $this->line('Endpoint list fields:');
        $this->line('Top level keys: ' . implode(', ', array_keys($endpoint)));

        if (is_array($details)) {
            $this->line('Details keys: ' . implode(', ', array_keys($details)));
        }

        $interesting = [
            'id' => data_get($endpoint, 'id'),
            'name' => data_get($endpoint, 'name'),
            'companyId' => data_get($endpoint, 'companyId'),
            'companyName' => data_get($endpoint, 'companyName'),
            'online' => data_get($endpoint, 'online'),
            'productOutdated' => data_get($endpoint, 'productOutdated'),
            'operatingSystemVersion' => data_get($endpoint, 'operatingSystemVersion'),
            'lastSuccessfulScan' => data_get($endpoint, 'lastSuccessfulScan'),
            'scanLogs' => data_get($endpoint, 'scanLogs'),
            'details.online' => data_get($endpoint, 'details.online'),
            'details.productOutdated' => data_get($endpoint, 'details.productOutdated'),
            'details.operatingSystemVersion' => data_get($endpoint, 'details.operatingSystemVersion'),
            'details.lastSuccessfulScan' => data_get($endpoint, 'details.lastSuccessfulScan'),
            'details.scanLogs' => data_get($endpoint, 'details.scanLogs'),
        ];

        $this->line(json_encode($interesting, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }

    private function debugManagedEndpointFields(string $endpointId, array $managedDetails): void
    {
        if (!$this->option('debug')) {
            return;
        }

        $this->line('');
        $this->line('Managed endpoint detail fields for: ' . $endpointId);
        $this->line('Managed details keys: ' . implode(', ', array_keys($managedDetails)));

        $interesting = [
            'online' => data_get($managedDetails, 'online'),
            'status.online' => data_get($managedDetails, 'status.online'),
            'productOutdated' => data_get($managedDetails, 'productOutdated'),
            'operatingSystemVersion' => data_get($managedDetails, 'operatingSystemVersion'),
            'operatingSystem' => data_get($managedDetails, 'operatingSystem'),
            'lastSuccessfulScan' => data_get($managedDetails, 'lastSuccessfulScan'),
            'scanLogs' => data_get($managedDetails, 'scanLogs'),
            'lastSeen' => data_get($managedDetails, 'lastSeen'),
            'lastSeenDate' => data_get($managedDetails, 'lastSeenDate'),
            'lastCommunication' => data_get($managedDetails, 'lastCommunication'),
            'lastCommunicationDate' => data_get($managedDetails, 'lastCommunicationDate'),
            'lastUpdate' => data_get($managedDetails, 'lastUpdate'),
            'lastUpdateDate' => data_get($managedDetails, 'lastUpdateDate'),
            'policy.name' => data_get($managedDetails, 'policy.name'),
        ];

        $this->line(json_encode($interesting, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }

    private function findFirstDate(array $values): mixed
    {
        foreach ($values as $value) {
            if ($value !== null && $value !== '') {
                return $value;
            }
        }

        return null;
    }

    private function firstAvailable(...$values): mixed
    {
        foreach ($values as $value) {
            if ($value !== null && $value !== '') {
                return $value;
            }
        }

        return null;
    }

    private function mergeEndpointListIntoInventoryEndpoints(array $endpoints, array $endpointListLookup): array
    {
        $merged = [];

        foreach ($endpoints as $endpoint) {
            $endpointId = $endpoint['id'] ?? null;

            if (!$endpointId) {
                continue;
            }

            if (isset($endpointListLookup[$endpointId])) {
                $endpoint['endpointListDetails'] = $endpointListLookup[$endpointId];
            }

            $merged[$endpointId] = $endpoint;
        }

        foreach ($endpointListLookup as $endpointId => $endpointListItem) {
            if (!$endpointId || isset($merged[$endpointId])) {
                continue;
            }

            $endpointListItem['endpointListDetails'] = $endpointListItem;

            if (!isset($endpointListItem['details']) && isset($endpointListItem['endpointListDetails']['details'])) {
                $endpointListItem['details'] = $endpointListItem['endpointListDetails']['details'];
            }

            if ($this->isDeletedFolderEndpoint($endpointListItem)) {
                $this->debugLine('Skipped endpoint-list item in Deleted folder: ' . $endpointId);
                continue;
            }

            $merged[$endpointId] = $endpointListItem;
        }

        return array_values($merged);
    }

    private function isDeletedFolderEndpoint(array $endpoint): bool
    {
        $path = $endpoint['inventoryPath']
            ?? data_get($endpoint, 'details.inventoryPath')
            ?? data_get($endpoint, 'endpointListDetails.inventoryPath')
            ?? data_get($endpoint, 'endpointListDetails.details.inventoryPath')
            ?? [];

        if (is_string($path)) {
            $path = explode('/', $path);
        }

        if (!is_array($path)) {
            return false;
        }

        foreach ($path as $pathPart) {
            $normalized = mb_strtolower(trim((string) $pathPart));

            if ($normalized === 'deleted') {
                return true;
            }
        }

        return false;
    }

    private function parseDate($value): ?Carbon
    {
        if (!$value) {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (Throwable) {
            return null;
        }
    }
}
