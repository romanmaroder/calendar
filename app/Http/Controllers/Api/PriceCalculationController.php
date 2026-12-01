<?php

// app/Http/Controllers/Api/PriceCalculationController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PriceCalculation\CalculatePriceRequest;
use App\Services\PriceCalculationService;
use Illuminate\Http\JsonResponse;

class PriceCalculationController extends Controller
{
    public function __construct(
        private readonly PriceCalculationService $priceService
    ) {}

    /**
     * POST /api/price/calculate
     *
     * Тело запроса:
     * {
     *   "service_id": 1,
     *   "user_id": 5,            // nullable — если null, берётся базовая цена
     *   "apply_discounts": true   // по умолчанию true
     * }
     *
     * Ответ:
     * {
     *   "base_price": 1500.00,
     *   "master_price": 1650.00,
     *   "discount_amount": 330.00,
     *   "final_price": 1320.00,
     *   "price_type": "percent",
     *   "discounts_details": [
     *     {
     *       "id": 3,
     *       "name": "Скидка 20% постоянным клиентам",
     *       "type": "percent",
     *       "value": 20,
     *       "calculated_amount": 330.00,
     *       "is_stackable": false
     *     }
     *   ]
     * }
     */
    public function calculate(CalculatePriceRequest $request): JsonResponse
    {
        $data = $request->validated();

        $result = $this->priceService->calculate(
            serviceId: $data['service_id'],
            userId: $data['user_id'] ?? null,
            applyDiscounts: $data['apply_discounts'] ?? true,
        );

        return response()->json($result);
    }
}
