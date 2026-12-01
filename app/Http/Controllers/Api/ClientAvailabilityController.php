<?php

// app/Http/Controllers/Api/ClientAvailabilityController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClientAvailability\StoreClientAvailabilityRequest;
use App\Http\Requests\ClientAvailability\UpdateClientAvailabilityRequest;
use App\Http\Resources\ClientAvailabilityResource;
use App\Services\ClientAvailabilityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ClientAvailabilityController extends Controller
{
    public function __construct(
        private readonly ClientAvailabilityService $availabilityService
    ) {}

    /**
     * ?client_id=X — расписание конкретного клиента (обязательный параметр).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate(['client_id' => 'required|integer|exists:clients,id']);

        $records = $this->availabilityService->listByClient($request->integer('client_id'));

        return ClientAvailabilityResource::collection($records);
    }

    public function show(int $id): ClientAvailabilityResource
    {
        return new ClientAvailabilityResource($this->availabilityService->find($id));
    }

    public function store(StoreClientAvailabilityRequest $request): JsonResponse
    {
        $record = $this->availabilityService->create($request->validated());

        return (new ClientAvailabilityResource($record))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateClientAvailabilityRequest $request, int $id): ClientAvailabilityResource
    {
        $record = $this->availabilityService->update($id, $request->validated());

        return new ClientAvailabilityResource($record);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->availabilityService->delete($id);

        return response()->json(['message' => 'Запись доступности удалена.'], 200);
    }
}
