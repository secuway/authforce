<?php

namespace App\Http\Controllers;

use App\Models\BitdefenderSecurityEvent;
use App\Models\BitdefenderSecurityEventAction;
use App\Models\Company;
use App\Services\GravityZone;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class NotificationsController extends Controller
{
    public function index(): View
    {
        return view('notifications.index');
    }

    public function getNotifications(Request $request): JsonResponse
    {
        $pageSize = (int) $request->input('page_size', 10);
        $pageSize = max(5, min($pageSize, 100));

        $sortBy = $request->input('sort_by', 'created_at');
        $sortDir = strtolower($request->input('sort_dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $allowedSortColumns = [
            'company_name',
            'module',
            'computer_name',
            'status',
            'created_at',
        ];

        if (!in_array($sortBy, $allowedSortColumns, true)) {
            $sortBy = 'created_at';
        }

        $query = BitdefenderSecurityEvent::query()
            ->with([
                'company',
                'actions' => function ($query) {
                    $query->latest()->limit(10);
                },
            ]);

        $filters = $request->input('filter', []);

        if (!is_array($filters)) {
            $filters = [];
        }

        $this->applyFilters($query, $filters);

        if ($sortBy === 'company_name') {
            $query
                ->leftJoin('companies', 'companies.bitdefender_id', '=', 'bitdefender_security_events.bitdefender_id')
                ->select('bitdefender_security_events.*')
                ->orderBy('companies.name', $sortDir);
        } else {
            $query->orderBy($sortBy, $sortDir);
        }

        $paginator = $query->paginate($pageSize);

        $items = $paginator->getCollection()
            ->map(fn (BitdefenderSecurityEvent $notification) => $this->formatNotification($notification))
            ->values();

        return response()->json([
            'data' => $items,
            'total' => $paginator->total(),
            'page' => $paginator->currentPage(),
            'page_size' => $paginator->perPage(),
            'last_page' => $paginator->lastPage(),
        ]);
    }

    public function getFilterOptions(): JsonResponse
    {
        $usedBitdefenderIds = BitdefenderSecurityEvent::query()
            ->select('bitdefender_id')
            ->whereNotNull('bitdefender_id')
            ->where('bitdefender_id', '!=', '')
            ->distinct();

        $companies = Company::query()
            ->whereIn('bitdefender_id', $usedBitdefenderIds)
            ->orderBy('name')
            ->pluck('name')
            ->filter()
            ->values();

        $modules = BitdefenderSecurityEvent::query()
            ->select('module')
            ->whereNotNull('module')
            ->where('module', '!=', '')
            ->distinct()
            ->orderBy('module')
            ->pluck('module')
            ->filter()
            ->values();

        $statuses = BitdefenderSecurityEvent::query()
            ->select('status')
            ->whereNotNull('status')
            ->where('status', '!=', '')
            ->distinct()
            ->orderBy('status')
            ->pluck('status')
            ->filter()
            ->values();

        return response()->json([
            'companies' => $companies,
            'modules' => $modules,
            'statuses' => $statuses,
        ]);
    }

    public function quarantineFile(Request $request, BitdefenderSecurityEvent $notification): JsonResponse
    {
        $eventResponse = $this->normalizeEventResponse($notification->event_response);

        $endpointId = $request->input('endpoint_id')
            ?: $this->getEndpointIdFromEvent($eventResponse, $notification);

        $filePath = $request->input('file_path')
            ?: $this->getFilePathFromEvent($eventResponse);

        if (!$endpointId) {
            return response()->json([
                'message' => 'Geen endpoint ID gevonden voor deze melding.',
            ], 422);
        }

        if (!$filePath) {
            return response()->json([
                'message' => 'Geen bestandspad gevonden voor deze melding.',
            ], 422);
        }

        $requestPayload = [
            'endpoint_id' => $endpointId,
            'file_path' => $filePath,
        ];

        $action = BitdefenderSecurityEventAction::create([
            'bitdefender_security_event_id' => $notification->id,
            'type' => 'quarantine_file',
            'status' => 'pending',
            'endpoint_id' => $endpointId,
            'file_path' => $filePath,
            'request_payload' => $requestPayload,
            'requested_at' => now(),
        ]);

        try {
            $gravityZone = new GravityZone();

            $response = $gravityZone->quarantineFile(
                endpointId: $endpointId,
                filePath: $filePath
            );

            $succeeded = $this->gravityZoneActionSucceeded($response);
            $taskId = $this->getGravityZoneTaskId($response);

            $action->update([
                'status' => $succeeded ? 'success' : 'failed',
                'gravityzone_task_id' => $taskId,
                'response_payload' => $response,
                'error_message' => $succeeded ? null : $this->getGravityZoneErrorMessage($response),
                'completed_at' => now(),
            ]);

            if (!$succeeded) {
                return response()->json([
                    'message' => 'Quarantaine taak kon niet worden bevestigd.',
                    'action' => $this->formatAction($action->fresh()),
                    'response' => $response,
                ], 422);
            }

            return response()->json([
                'message' => 'Quarantaine taak is aangemaakt.',
                'action' => $this->formatAction($action->fresh()),
                'response' => $response,
            ]);
        } catch (Throwable $e) {
            Log::error('Failed to create Bitdefender quarantine task: ' . $e->getMessage(), [
                'notification_id' => $notification->id,
                'endpoint_id' => $endpointId,
                'file_path' => $filePath,
            ]);

            $action->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'completed_at' => now(),
            ]);

            return response()->json([
                'message' => 'Quarantaine taak kon niet worden aangemaakt.',
                'action' => $this->formatAction($action->fresh()),
            ], 500);
        }
    }

    public function uninstallEndpoint(Request $request, BitdefenderSecurityEvent $notification): JsonResponse
    {
        $eventResponse = $this->normalizeEventResponse($notification->event_response);

        $endpointId = $request->input('endpoint_id')
            ?: $this->getEndpointIdFromEvent($eventResponse, $notification);

        if (!$endpointId) {
            return response()->json([
                'message' => 'Geen endpoint ID gevonden voor deze melding.',
            ], 422);
        }

        $requestPayload = [
            'endpoint_id' => $endpointId,
        ];

        $action = BitdefenderSecurityEventAction::create([
            'bitdefender_security_event_id' => $notification->id,
            'type' => 'uninstall_endpoint',
            'status' => 'pending',
            'endpoint_id' => $endpointId,
            'request_payload' => $requestPayload,
            'requested_at' => now(),
        ]);

        try {
            $gravityZone = new GravityZone();
            $response = $gravityZone->uninstallEndpoint($endpointId);

            $succeeded = $this->gravityZoneActionSucceeded($response);
            $taskId = $this->getGravityZoneTaskId($response);

            $action->update([
                'status' => $succeeded ? 'success' : 'failed',
                'gravityzone_task_id' => $taskId,
                'response_payload' => $response,
                'error_message' => $succeeded ? null : $this->getGravityZoneErrorMessage($response),
                'completed_at' => now(),
            ]);

            if (!$succeeded) {
                return response()->json([
                    'message' => 'Uninstall taak kon niet worden bevestigd.',
                    'action' => $this->formatAction($action->fresh()),
                    'response' => $response,
                ], 422);
            }

            return response()->json([
                'message' => 'Uninstall taak is aangemaakt.',
                'action' => $this->formatAction($action->fresh()),
                'response' => $response,
            ]);
        } catch (Throwable $e) {
            Log::error('Failed to create Bitdefender uninstall task: ' . $e->getMessage(), [
                'notification_id' => $notification->id,
                'endpoint_id' => $endpointId,
            ]);

            $action->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'completed_at' => now(),
            ]);

            return response()->json([
                'message' => 'Uninstall taak kon niet worden aangemaakt.',
                'action' => $this->formatAction($action->fresh()),
            ], 500);
        }
    }

    public function getQuarantineItemsList(Request $request, BitdefenderSecurityEvent $notification): JsonResponse
    {
        $eventResponse = $this->normalizeEventResponse($notification->event_response);

        $companyId = $request->input('company_id')
            ?: Arr::get($eventResponse, 'companyId')
                ?: $notification->bitdefender_id;

        $endpointId = $request->input('endpoint_id')
            ?: $this->getEndpointIdFromEvent($eventResponse, $notification);

        $filePath = $request->input('file_path')
            ?: $this->getFilePathFromEvent($eventResponse);

        if (!$companyId) {
            return response()->json([
                'message' => 'Geen company ID gevonden voor deze melding.',
            ], 422);
        }

        $requestPayload = [
            'company_id' => $companyId,
            'endpoint_id' => $endpointId,
            'file_path' => $filePath,
        ];

        $action = BitdefenderSecurityEventAction::create([
            'bitdefender_security_event_id' => $notification->id,
            'type' => 'list_quarantine_items',
            'status' => 'pending',
            'endpoint_id' => $endpointId,
            'file_path' => $filePath,
            'request_payload' => $requestPayload,
            'requested_at' => now(),
        ]);

        try {
            $gravityZone = new GravityZone();
            $response = $gravityZone->getQuarantineItemsList($companyId, $endpointId, $filePath);

            $succeeded = $this->gravityZoneActionSucceeded($response);

            $action->update([
                'status' => $succeeded ? 'success' : 'failed',
                'response_payload' => $response,
                'error_message' => $succeeded ? null : $this->getGravityZoneErrorMessage($response),
                'completed_at' => now(),
            ]);

            if (!$succeeded) {
                return response()->json([
                    'message' => 'Quarantaine items konden niet worden opgehaald of niet worden bevestigd.',
                    'action' => $this->formatAction($action->fresh()),
                    'response' => $response,
                ], 422);
            }

            return response()->json([
                'message' => 'Quarantaine items zijn opgehaald.',
                'action' => $this->formatAction($action->fresh()),
                'items' => $this->extractQuarantineItems($response),
                'response' => $response,
            ]);
        } catch (Throwable $e) {
            Log::error('Failed to get Bitdefender quarantine items: ' . $e->getMessage(), [
                'notification_id' => $notification->id,
                'company_id' => $companyId,
                'endpoint_id' => $endpointId,
                'file_path' => $filePath,
            ]);

            $action->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'completed_at' => now(),
            ]);

            return response()->json([
                'message' => 'Quarantaine items konden niet worden opgehaald.',
                'action' => $this->formatAction($action->fresh()),
            ], 500);
        }
    }

    public function removeQuarantineItems(Request $request, BitdefenderSecurityEvent $notification): JsonResponse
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

        $eventResponse = $this->normalizeEventResponse($notification->event_response);

        $endpointId = $request->input('endpoint_id')
            ?: $this->getEndpointIdFromEvent($eventResponse, $notification);

        $filePath = $request->input('file_path')
            ?: $this->getFilePathFromEvent($eventResponse);

        $requestPayload = [
            'quarantine_item_ids' => $quarantineItemIds,
            'endpoint_id' => $endpointId,
            'file_path' => $filePath,
        ];

        $action = BitdefenderSecurityEventAction::create([
            'bitdefender_security_event_id' => $notification->id,
            'type' => 'remove_quarantine_items',
            'status' => 'pending',
            'endpoint_id' => $endpointId,
            'file_path' => $filePath,
            'request_payload' => $requestPayload,
            'requested_at' => now(),
        ]);

        try {
            $gravityZone = new GravityZone();
            $response = $gravityZone->removeQuarantineItems($quarantineItemIds);

            $succeeded = $this->gravityZoneActionSucceeded($response);
            $taskId = $this->getGravityZoneTaskId($response);

            $action->update([
                'status' => $succeeded ? 'success' : 'failed',
                'gravityzone_task_id' => $taskId,
                'response_payload' => $response,
                'error_message' => $succeeded ? null : $this->getGravityZoneErrorMessage($response),
                'completed_at' => now(),
            ]);

            if (!$succeeded) {
                return response()->json([
                    'message' => 'Verwijdertaak voor quarantaine item(s) kon niet worden bevestigd.',
                    'action' => $this->formatAction($action->fresh()),
                    'response' => $response,
                ], 422);
            }

            return response()->json([
                'message' => 'Verwijdertaak voor quarantaine item(s) is aangemaakt.',
                'action' => $this->formatAction($action->fresh()),
                'response' => $response,
            ]);
        } catch (Throwable $e) {
            Log::error('Failed to create Bitdefender remove quarantine item task: ' . $e->getMessage(), [
                'notification_id' => $notification->id,
                'quarantine_item_ids' => $quarantineItemIds,
            ]);

            $action->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'completed_at' => now(),
            ]);

            return response()->json([
                'message' => 'Verwijdertaak voor quarantaine item(s) kon niet worden aangemaakt.',
                'action' => $this->formatAction($action->fresh()),
            ], 500);
        }
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['company_name'])) {
            $companies = $this->normalizeMultiValueFilter($filters['company_name']);

            if (!empty($companies)) {
                $query->whereHas('company', function (Builder $companyQuery) use ($companies) {
                    $companyQuery->whereIn('name', $companies);
                });
            }
        }

        if (!empty($filters['module'])) {
            $modules = $this->normalizeMultiValueFilter($filters['module']);

            if (!empty($modules)) {
                $query->whereIn('module', $modules);
            }
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['computer_name'])) {
            $search = trim((string) $filters['computer_name']);

            if ($search !== '') {
                $query->where(function (Builder $searchQuery) use ($search) {
                    $searchQuery
                        ->where('computer_name', 'like', '%' . $search . '%')
                        ->orWhere('computer_ip', 'like', '%' . $search . '%')
                        ->orWhere('computer_id', 'like', '%' . $search . '%');
                });
            }
        }

        if (!empty($filters['created_at']) && is_array($filters['created_at'])) {
            if (!empty($filters['created_at']['from'])) {
                $query->whereDate('created_at', '>=', $filters['created_at']['from']);
            }

            if (!empty($filters['created_at']['to'])) {
                $query->whereDate('created_at', '<=', $filters['created_at']['to']);
            }
        }
    }

    private function normalizeMultiValueFilter($value): array
    {
        if (is_array($value)) {
            return collect($value)
                ->map(fn ($item) => trim((string) $item))
                ->filter()
                ->values()
                ->all();
        }

        return collect(explode(',', (string) $value))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }

    private function normalizeEventResponse($eventResponse): array
    {
        if (is_array($eventResponse)) {
            return $eventResponse;
        }

        if (is_string($eventResponse)) {
            $decoded = json_decode($eventResponse, true);

            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    private function getEndpointIdFromEvent(array $eventResponse, BitdefenderSecurityEvent $notification): ?string
    {
        return Arr::get($eventResponse, 'endpointId')
            ?: Arr::get($eventResponse, 'endpoint_id')
                ?: Arr::get($eventResponse, 'computer_id')
                    ?: $notification->computer_id;
    }

    private function getFilePathFromEvent(array $eventResponse): ?string
    {
        return Arr::get($eventResponse, 'file_path')
            ?: Arr::get($eventResponse, 'exploit_path')
                ?: Arr::get($eventResponse, 'process_path')
                    ?: Arr::get($eventResponse, 'details.file.path')
                        ?: Arr::get($eventResponse, 'details.name');
    }

    private function extractQuarantineItems(array $response): array
    {
        $items = Arr::get($response, 'result.items')
            ?: Arr::get($response, 'result.quarantineItems')
                ?: Arr::get($response, 'result');

        return is_array($items) ? $items : [];
    }

    private function formatNotification(BitdefenderSecurityEvent $notification): array
    {
        return [
            'id' => $notification->id,
            'bitdefender_id' => $notification->bitdefender_id,
            'company_name' => $notification->company_name,
            'module' => $notification->module,
            'computer_name' => $notification->computer_name,
            'computer_ip' => $notification->computer_ip,
            'computer_id' => $notification->computer_id,
            'status' => $notification->status,
            'mail_sent' => $notification->mail_sent,
            'event_response' => $notification->event_response,
            'actions' => $notification->relationLoaded('actions')
                ? $notification->actions->map(fn (BitdefenderSecurityEventAction $action) => $this->formatAction($action))->values()
                : [],
            'created_at' => $notification->created_at?->toDateTimeString(),
            'updated_at' => $notification->updated_at?->toDateTimeString(),
        ];
    }

    private function formatAction(BitdefenderSecurityEventAction $action): array
    {
        return [
            'id' => $action->id,
            'type' => $action->type,
            'status' => $action->status,
            'endpoint_id' => $action->endpoint_id,
            'file_path' => $action->file_path,
            'gravityzone_task_id' => $action->gravityzone_task_id,
            'request_payload' => $action->request_payload,
            'response_payload' => $action->response_payload,
            'error_message' => $action->error_message,
            'requested_at' => $action->requested_at?->toDateTimeString(),
            'completed_at' => $action->completed_at?->toDateTimeString(),
            'created_at' => $action->created_at?->toDateTimeString(),
            'updated_at' => $action->updated_at?->toDateTimeString(),
        ];
    }

    private function gravityZoneActionSucceeded(array $response): bool
    {
        if (empty($response)) {
            return false;
        }

        if (isset($response['error'])) {
            return false;
        }

        return array_key_exists('result', $response);
    }

    private function getGravityZoneErrorMessage(array $response): string
    {
        if (empty($response)) {
            return 'GravityZone gaf een lege response terug. De taak is niet bevestigd.';
        }

        if (isset($response['error']['data']['details'])) {
            return $response['error']['data']['details'];
        }

        if (isset($response['error']['message'])) {
            return $response['error']['message'];
        }

        return 'GravityZone taak kon niet worden bevestigd.';
    }

    private function getGravityZoneTaskId(array $response): ?string
    {
        $taskId = Arr::get($response, 'result.taskId')
            ?: Arr::get($response, 'result.task_id')
                ?: Arr::get($response, 'result.id')
                    ?: Arr::get($response, 'result');

        if (is_string($taskId) || is_numeric($taskId)) {
            return (string) $taskId;
        }

        return null;
    }
}
