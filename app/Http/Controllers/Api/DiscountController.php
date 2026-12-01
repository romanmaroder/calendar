<?php

// app/Http/Controllers/Api/DiscountController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Discount\StoreDiscountRequest;
use App\Http\Requests\Discount\UpdateDiscountRequest;
use App\Http\Resources\DiscountResource;
use App\Services\DiscountService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DiscountController extends Controller
{
    public function __construct(
        private readonly DiscountService $discountService
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return DiscountResource::collection($this->discountService->list());
    }

    public function show(int $id): DiscountResource
    {
        return new DiscountResource($this->discountService->find($id));
    }

    public function store(StoreDiscountRequest $request): JsonResponse
    {
        $discount = $this->discountService->create($request->validated());

        return (new DiscountResource($discount))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateDiscountRequest $request, int $id): DiscountResource
    {
        $discount = $this->discountService->update($id, $request->validated());

        return new DiscountResource($discount);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->discountService->delete($id);

        return response()->json(['message' => 'Скидка удалена.'], 200);
    }
}
