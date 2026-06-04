<?php

namespace App\Http\Controllers;

use App\Models\BitdefenderEndpoint;
use App\Services\GravityZone;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class EndpointsController extends Controller
{
    public function index(): View
    {
        return view('endpoints.index');
    }

    public function getEndpoints(Request $request): JsonResponse
    {
        $pageSize = (int) $request->input('page_size', 25);
        $pageSize = max(5, min($pageSize, 100));

        $search = trim((string) $request->input('search', ''));
        $company = trim((string) $request->input('company', ''));
        $status = trim((string) $request->input('status', ''));
        $managed = trim((string) $request->input('managed', ''));
        $outdated = trim((string) $request->input('outdated', ''));
        $operatingSystem = trim((string) $request->input('operating_system', ''));
        $policy = trim((string) $request->input('policy', ''));

        $query = BitdefenderEndpoint::query();

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query
                    ->where('name', 'like', '%' . $search . '%')
                    ->orWhere('fqdn', 'like', '%' . $search . '%')
                    ->orWhere('ip', 'like', '%' . $search . '%')
                    ->orWhere('endpoint_id', 'like', '%' . $search . '%')
                    ->orWhere('company_name', 'like', '%' . $search . '%');
            });
        }

        if ($company !== '') {
            $query->where('company_name', $company);
        }

        if ($status === 'online') {
            $query->where('online', true);
        }

        if ($status === 'offline') {
            $query->where('online', false);
        }

        if ($status === 'unknown') {
            $query->whereNull('online');
        }

        if ($managed === 'managed') {
            $query->where('managed', true);
        }

        if ($managed === 'unmanaged') {
            $query->where('managed', false);
        }

        if ($outdated === 'outdated') {
            $query->where('product_outdated', true);
        }

        if ($outdated === 'current') {
            $query->where('product_outdated', false);
        }

        if ($operatingSystem !== '') {
            $query->where('operating_system', $operatingSystem);
        }

        if ($policy !== '') {
            $query->where('policy_name', $policy);
        }

        $paginator = $query
            ->orderBy('company_name')
            ->orderBy('name')
            ->paginate($pageSize);

        return response()->json([
            'data' => $paginator->getCollection()
                ->map(fn (BitdefenderEndpoint $endpoint) => $this->formatEndpoint($endpoint))
                ->values(),
            'total' => $paginator->total(),
            'page' => $paginator->currentPage(),
            'page_size' => $paginator->perPage(),
            'last_page' => $paginator->lastPage(),
        ]);
    }

    public function getEndpointDetails(Request $request, string $endpointId): JsonResponse
    {
        $endpoint = BitdefenderEndpoint::query()
            ->where('endpoint_id', $endpointId)
            ->firstOrFail();

        return response()->json([
            'data' => $this->formatEndpoint($endpoint),
        ]);
    }

    public function uninstallEndpoint(Request $request, string $endpointId): JsonResponse
    {
        try {
            $gravityZone = new GravityZone();
            $response = $gravityZone->uninstallEndpoint($endpointId);

            if (empty($response)) {
                return response()->json([
                    'message' => 'Uninstall taak kon niet worden bevestigd. GravityZone gaf een lege response terug.',
                    'response' => $response,
                ], 422);
            }

            if (isset($response['error'])) {
                return response()->json([
                    'message' => $response['error']['message'] ?? 'Uninstall taak kon niet worden aangemaakt.',
                    'response' => $response,
                ], 422);
            }

            $taskId = data_get($response, 'result.taskId')
                ?: data_get($response, 'result.id')
                    ?: data_get($response, 'result');

            return response()->json([
                'message' => $taskId
                    ? 'Uninstall taak is aangemaakt.'
                    : 'GravityZone heeft gereageerd, maar er is geen taak-ID gevonden.',
                'task_id' => is_string($taskId) ? $taskId : null,
                'response' => $response,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Uninstall taak kon niet worden aangemaakt.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getQuarantineItemsList(Request $request, string $endpointId): JsonResponse
    {
        $endpoint = BitdefenderEndpoint::query()
            ->where('endpoint_id', $endpointId)
            ->first();

        $companyId = $request->input('company_id') ?: $endpoint?->company_id;

        if (!$companyId) {
            return response()->json([
                'message' => 'Geen company ID gevonden.',
            ], 422);
        }

        try {
            $gravityZone = new GravityZone();
            $response = $gravityZone->getQuarantineItemsList($companyId, $endpointId);

            if (isset($response['error'])) {
                return response()->json([
                    'message' => $response['error']['message'] ?? 'Quarantaine items konden niet worden opgehaald.',
                    'response' => $response,
                ], 422);
            }

            $items = data_get($response, 'result.items')
                ?: data_get($response, 'result.quarantineItems')
                    ?: data_get($response, 'result')
                        ?: [];

            return response()->json([
                'message' => 'Quarantaine items zijn opgehaald.',
                'items' => is_array($items) ? $items : [],
                'response' => $response,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Quarantaine items konden niet worden opgehaald.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getFilterOptions(): JsonResponse
    {
        return response()->json([
            'companies' => BitdefenderEndpoint::query()
                ->whereNotNull('company_name')
                ->where('company_name', '!=', '')
                ->distinct()
                ->orderBy('company_name')
                ->pluck('company_name')
                ->values(),

            'operating_systems' => BitdefenderEndpoint::query()
                ->whereNotNull('operating_system')
                ->where('operating_system', '!=', '')
                ->distinct()
                ->orderBy('operating_system')
                ->pluck('operating_system')
                ->values(),

            'policies' => BitdefenderEndpoint::query()
                ->whereNotNull('policy_name')
                ->where('policy_name', '!=', '')
                ->distinct()
                ->orderBy('policy_name')
                ->pluck('policy_name')
                ->values(),
        ]);
    }

    public function removeQuarantineItems(Request $request, string $endpointId): JsonResponse
    {
        $quarantineItemIds = $request->input('quarantine_item_ids', []);

        if (is_string($quarantineItemIds)) {
            $quarantineItemIds = collect(explode(',', $quarantineItemIds))
                ->map(fn ($item) => trim($item))
                ->filter()
                ->values()
                ->all();
        }

        if (!is_array($quarantineItemIds) || empty($quarantineItemIds)) {
            return response()->json([
                'message' => 'Geen quarantaine item IDs opgegeven.',
            ], 422);
        }

        try {
            $gravityZone = new GravityZone();
            $response = $gravityZone->removeQuarantineItems($quarantineItemIds);

            if (isset($response['error'])) {
                return response()->json([
                    'message' => $response['error']['message'] ?? 'Verwijdertaak kon niet worden aangemaakt.',
                    'response' => $response,
                ], 422);
            }

            return response()->json([
                'message' => 'Verwijdertaak voor quarantaine item(s) is aangemaakt.',
                'response' => $response,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Verwijdertaak voor quarantaine item(s) kon niet worden aangemaakt.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    private function formatEndpoint(BitdefenderEndpoint $endpoint): array
    {
        return [
            'id' => $endpoint->endpoint_id,
            'name' => $endpoint->name,
            'label' => $endpoint->label,
            'fqdn' => $endpoint->fqdn,
            'ip' => $endpoint->ip,
            'company_id' => $endpoint->company_id,
            'company_name' => $endpoint->company_name,
            'parent_id' => $endpoint->parent_id,
            'group_id' => $endpoint->group_id,
            'type' => $endpoint->type,
            'managed' => $endpoint->managed,
            'managed_with_best' => $endpoint->managed_with_best,
            'online' => $endpoint->online,
            'machine_type' => $endpoint->machine_type,
            'operating_system' => $endpoint->operating_system,
            'product_outdated' => $endpoint->product_outdated,
            'last_seen' => $endpoint->last_seen?->toDateTimeString(),
            'synced_at' => $endpoint->synced_at?->toDateTimeString(),
            'last_scan_name' => $endpoint->last_scan_name,
            'policy_name' => $endpoint->policy_name,
            'macs' => $endpoint->macs,
            'inventory_path' => $endpoint->inventory_path,
            'raw' => $endpoint->raw,
            'synced_at' => $endpoint->synced_at?->toDateTimeString(),
        ];
    }
}
