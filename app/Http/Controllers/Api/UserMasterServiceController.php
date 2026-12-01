<?php

// app/Http/Controllers/Api/UserMasterServiceController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserMasterService\StoreUserMasterServiceRequest;
use App\Http\Requests\UserMasterService\UpdateUserMasterServiceRequest;
use App\Http\Resources\UserMasterServiceResource;
use App\Services\UserMasterServiceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserMasterServiceController extends Controller
{
    public function __construct(
        private readonly UserMasterServiceService $masterServiceService
    ) {}

    /**
     * ?user_id=X — услуги конкретного мастера.
     * ?service_id=X — мастера для конкретной услуги.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        if ($request->has('user_id')) {
            $records = $this->masterServiceService->listByUser($request->integer('user_id'));
        } elseif ($request->has('service_id')) {
            $records = $this->masterServiceService->listByService($request->integer('service_id'));
        } else {
            // Если не указан фильтр — вернём все записи
            // (можно добавить пагинацию для больших объёмов)
            $records = collect();
        }

        return UserMasterServiceResource::collection($records);
    }

    public function show(int $id): UserMasterServiceResource
    {
        return new UserMasterServiceResource($this->masterServiceService->find($id));
    }

    public function store(StoreUserMasterServiceRequest $request): JsonResponse
    {
        $record = $this->masterServiceService->create($request->validated());

        return (new UserMasterServiceResource($record))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateUserMasterServiceRequest $request, int $id): UserMasterServiceResource
    {
        $record = $this->masterServiceService->update($id, $request->validated());

        return new UserMasterServiceResource($record);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->masterServiceService->delete($id);

        return response()->json(['message' => 'Связь мастер-услуга удалена.'], 200);
    }
}
