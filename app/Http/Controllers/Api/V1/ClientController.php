<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\PhoneMetaAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\AvatarClientRequest;
use App\Http\Requests\Client\StoreClientRequest;
use App\Http\Requests\Client\UpdateClientRequest;
use App\Http\Resources\Client\ClientResource;
use App\Models\Client;
use App\Services\ClientArchiveService;
use App\Services\ClientAvailabilityService;
use App\Services\ClientService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    public function __construct(
        private readonly ClientService $clientService,
        private readonly ClientArchiveService $archiveService,
        private readonly ClientAvailabilityService $availabilityService,
    ) {

    }

    /**
     * Список клиентов (с пагинацией и фильтрами из ClientService).
     * GET /api/clients
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $clients = $this->clientService->index($request);

        return ClientResource::collection($clients);
    }

    /**
     * Один клиент. Если в архиве — отдаём с флагом, чтобы приложение
     * показало соответствующий экран.
     * GET /api/clients/{client}
     */
    public function show(Client $client): JsonResponse
    {
        return response()->json([
                                    'success' => true,
                                    'data' => new ClientResource($client->load('availabilities')),
                                    'isDeleted' => $client->trashed(),
                                ]);
    }

    /**
     * Создание клиента.
     * POST /api/clients
     */
    public function store(StoreClientRequest $request): JsonResponse
    {
        if (!$request->user()->can('clients.create')) {
            return $this->forbidden();
        }

        $data = $request->validated();
        // Гарантируем ключ 'password', даже если поле не пришло из формы
        $data['password'] = $data['password'] ?? '';

        $client = Client::create($data);

        return response()->json([
                                    'success' => true,
                                    'data' => new ClientResource($client),
                                    'message' => __('toast.has_been_created'),
                                ], 201);
    }

    /**
     * Обновление клиента.
     * PUT/PATCH /api/clients/{client}
     */
    public function update(UpdateClientRequest $request, Client $client): JsonResponse
    {
        if (!$request->user()->can('clients.edit')) {
            return $this->forbidden();
        }

        $client->update($request->validated());

        return response()->json([
                                    'success' => true,
                                    'data' => new ClientResource($client->fresh()),
                                ]);
    }

    /**
     * Загрузка / замена аватара.
     * POST /api/clients/{client}/avatar  (multipart/form-data, поле avatar)
     */
    public function uploadAvatar(AvatarClientRequest $request, Client $client): JsonResponse
    {
        $path = $request->file('avatar')->store('avatars', 'public');

        // Удаляем старый файл, чтобы диск не засорялся
        $this->deleteAvatarFile($client->avatar);

        $client->update(['avatar' => $path]);

        return response()->json([
                                    'success' => true,
                                    'data' => ['avatar_url' => Storage::disk('public')->url($path)],
                                ]);
    }

    /**
     * Удаление аватара.
     * DELETE /api/clients/{client}/avatar
     */
    public function deleteAvatar(Client $client): JsonResponse
    {
        if ($client->avatar) {
            $this->deleteAvatarFile($client->avatar);
            $client->update(['avatar' => null]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Мягкое удаление одного клиента.
     * DELETE /api/clients/{client}
     */
    public function destroy(Client $client): JsonResponse
    {
        $client->delete();

        return $this->ok(__('toast.has_been_deleted'));
    }

    /**
     * Мягкое удаление пачки.
     * DELETE /api/clients/bulk  { ids: [...] }
     */
    public function bulkDestroy(Request $request): JsonResponse
    {
        $ids = $request->input('ids', []);

        Client::whereIn('id', $ids)->delete();

        return $this->ok(__('toast.move_to_the_basket'), ['count' => count($ids)]);
    }

    /**
     * Восстановление из архива.
     * PATCH /api/clients/{id}/restore
     */
    public function restore(string $id): JsonResponse
    {
        $client = Client::onlyTrashed()->findOrFail($id);
        $client->restore();

        return $this->ok(__('toast.has_been_restored'), ['data' => new ClientResource($client)]);
    }

    public function bulkRestore(Request $request): JsonResponse
    {
        $ids = $request->input('ids', []);

        Client::onlyTrashed()->whereIn('id', $ids)->restore();

        return $this->ok(__('toast.has_been_restored'), ['count' => count($ids)]);
    }

    /**
     * Полное удаление вместе с файлом аватара.
     * DELETE /api/clients/{id}/force
     */
    public function forceDestroy(string $id): JsonResponse
    {
        $client = Client::withTrashed()->findOrFail($id);

        $this->deleteAvatarFile($client->avatar);
        $client->forceDelete();

        return $this->ok(__('toast.has_been_deleted'));
    }

    public function bulkForceDestroy(Request $request): JsonResponse
    {
        $ids = $request->input('ids', []);
        $clients = Client::withTrashed()->whereIn('id', $ids)->get();

        foreach ($clients as $client) {
            $this->deleteAvatarFile($client->avatar);
        }

        Client::withTrashed()->whereIn('id', $ids)->forceDelete();

        return $this->ok(__('toast.has_been_deleted'), ['count' => count($ids)]);
    }

    /**
     * Архив (только удалённые), пагинация.
     * GET /api/clients/archived
     */
    public function archived(Request $request): AnonymousResourceCollection
    {
        return ClientResource::collection($this->archiveService->archived($request));
    }

    /**
     * Метаданные формы (маски телефонов и т.п.).
     * GET /api/clients/form-meta
     */
    public function formMeta(): JsonResponse
    {
        try {
            return response()->json([
                                        'success' => true,
                                        'data' => PhoneMetaAction::getForClient(),
                                    ]);
        } catch (Exception $e) {
            return response()->json([
                                        'success' => false,
                                        'message' => $e->getMessage(),
                                    ], 400);
        }
    }

    /**
     * Доступность клиента по дням.
     * GET /api/clients/{client}/availabilities
     */
    public function availabilities(Client $client): JsonResponse
    {
        return response()->json([
                                    'success' => true,
                                    'data' => $this->availabilityService->listByClient($client->id),
                                ]);
    }

    /* -----------------------------------------------------------------
     | Хелперы
     ----------------------------------------------------------------- */

    /**
     * Безопасное удаление файла аватара: не падает, если avatar пустой
     * или файл уже отсутствует.
     */
    private function deleteAvatarFile(?string $avatarPath): void
    {
        if (!$avatarPath) {
            return;
        }

        // Храним только путь на диске ("avatars/xxx.jpg"), без домена в БД
        Storage::disk('public')->delete($avatarPath);
    }

    private function ok(string $message, array $extra = []): JsonResponse
    {
        return response()->json(array_merge(['success' => true, 'message' => $message], $extra));
    }

    private function forbidden(): JsonResponse
    {
        return response()->json([
                                    'success' => false,
                                    'message' => 'Недостаточно прав',
                                ], 403);
    }
}