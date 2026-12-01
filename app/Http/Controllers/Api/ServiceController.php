<?php

// app/Http/Controllers/Api/ServiceController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Service\StoreServiceRequest;
use App\Http\Requests\Service\UpdateServiceRequest;
use App\Http\Resources\ServicePriceHistoryResource;
use App\Http\Resources\ServiceResource;
use App\Http\Resources\ServiceWithMasterPriceResource;
use App\Services\ServiceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ServiceController extends Controller
{
    public function __construct(
        private readonly ServiceService $serviceService
    ) {}

    /**
     * Список услуг.
     * ?active=1 — только активные.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        if ($request->boolean('active')) {
            $services = $this->serviceService->listActive();
        } else {
            $services = $this->serviceService->list();
        }

        return ServiceResource::collection($services);
    }

    public function show(int $id): ServiceResource
    {
        return new ServiceResource($this->serviceService->find($id));
    }

    public function store(StoreServiceRequest $request): JsonResponse
    {
        $data = $request->validated();
        // Добавляем имя пользователя, изменившего цену (если авторизован)
        $data['changed_by'] = $request->user()?->name;

        $service = $this->serviceService->create($data);

        return (new ServiceResource($service))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateServiceRequest $request, int $id): ServiceResource
    {
        $data = $request->validated();
        $data['changed_by'] = $request->user()?->name;

        $service = $this->serviceService->update($id, $data);

        return new ServiceResource($service);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->serviceService->delete($id);

        return response()->json(['message' => 'Услуга удалена.'], 200);
    }

    /**
     * История изменения цен для услуги.
     */
    public function history(int $id): AnonymousResourceCollection
    {
        $history = $this->serviceService->getHistory($id);

        return ServicePriceHistoryResource::collection($history);
    }

    /**
     * GET /api/services/for-master/{userId}
     *
     * Возвращает все активные услуги с ценами конкретного мастера.
     * Для услуг без записи в user_master_services — показывает базовую цену
     * с пометкой has_custom_price = false.
     *
     * Пример ответа:
     * [
     *   {
     *     "id": 1,
     *     "name": "Маникюр классический",
     *     "group_name": "Маникюр",
     *     "base_price": 1500.0,
     *     "has_custom_price": false,       ← мастер работает по базовой
     *     "price_type": null,
     *     "price_value": null,
     *     "master_price": 1500.0,
     *     "master_service_id": null
     *   },
     *   {
     *     "id": 2,
     *     "name": "Маникюр с покрытием",
     *     "group_name": "Маникюр",
     *     "base_price": 2500.0,
     *     "has_custom_price": true,         ← своя цена
     *     "price_type": "fixed",
     *     "price_value": 3000.0,
     *     "master_price": 3000.0,
     *     "master_service_id": 17          ← ID записи для редактирования
     *   },
     *   {
     *     "id": 3,
     *     "name": "Педикюр классический",
     *     "group_name": "Педикюр",
     *     "base_price": 2000.0,
     *     "has_custom_price": true,
     *     "price_type": "percent",
     *     "price_value": 110.0,            ← наценка 10%
     *     "master_price": 2200.0,
     *     "master_service_id": 18
     *   }
     * ]
     */
    public function forMaster(int $userId): AnonymousResourceCollection
    {
        $services = $this->serviceService->listWithMasterPricing($userId);

        return ServiceWithMasterPriceResource::collection(collect($services));
    }
}
