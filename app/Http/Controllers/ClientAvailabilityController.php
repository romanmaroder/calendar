<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientAvailability\StoreClientAvailabilityRequest;
use App\Http\Requests\ClientAvailability\UpdateClientAvailabilityRequest;
use App\Services\ClientAvailabilityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

// Все CRUD-ответы — JSON вместо редиректов: редирект уводил Inertia
// на страницу Index, размонтируя открытые drawer'ы.
// store и update возвращают полный список расписания клиента —
// фронтенд обновляет таблицу без повторного GET-запроса
class ClientAvailabilityController extends Controller
{
    public function __construct(
        private readonly ClientAvailabilityService $availabilityService
    ) {
    }

    public function index(Request $request): Response
    {
        $clientId = $request->integer('client_id');

        // Если client_id передан — фильтруем, иначе — все записи (0 = без фильтра)
        $availabilities = $clientId
            ? $this->availabilityService->listByClient($clientId)
            : $this->availabilityService->list();

        return Inertia::render('clientAvailabilities/Index', [
            'availabilities' => $availabilities,
            'clientId' => $clientId,
        ]);
    }

    public function create(Request $request): Response
    {
        $request->validate([
                               'client_id' => 'required|integer',
                           ]);

        return Inertia::render('clientAvailabilities/Form', [
            'clientId' => $request->integer('client_id'),
        ]);
    }

    public function edit(int $id): Response
    {
        $availability = $this->availabilityService->find($id);

        return Inertia::render('clientAvailabilities/Form', [
            'availability' => $availability,
            'clientId' => $availability->client_id,
        ]);
    }

    public function store(StoreClientAvailabilityRequest $request): JsonResponse
    {
        // FIX: create() возвращает модель — используем её client_id
        // вместо повторного обращения к $validated
        $created = $this->availabilityService->create($request->validated());

        return response()->json([
                                    'success' => true,
                                    'message' => __('toast.has_been_created'),
                                    'data' => $this->availabilityService->listByClient($created->client_id),
                                ], 201);
    }

    public function update(UpdateClientAvailabilityRequest $request, int $id): JsonResponse
    {
        // FIX: сервис update() возвращает модель — повторный find() не нужен
        $availability = $this->availabilityService->update($id, $request->validated());

        return response()->json([
                                    'success' => true,
                                    'message' => __('toast.has_been_updated'),
                                    'data' => $this->availabilityService->listByClient($availability->client_id),
                                ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->availabilityService->delete($id);

        return response()->json([
                                    'success' => true,
                                    'message' => __('toast.has_been_deleted'),
                                ]);
    }

    public function bulkDestroy(Request $request): JsonResponse
    {
        $validated = $request->validate([
                                            'ids' => ['required', 'array', 'min:1'],
                                            'ids.*' => ['required', 'integer', 'exists:client_availabilities,id'],
                                        ]);

        $this->availabilityService->bulkDelete($validated['ids']);

        return response()->json([
                                    'success' => true,
                                    'message' => __('toast.has_been_deleted'),
                                    'count' => count($validated['ids']),
                                ]);
    }
}
