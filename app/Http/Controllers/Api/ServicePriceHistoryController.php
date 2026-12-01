<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServicePriceHistoryRequest;
use App\Http\Resources\ServicePriceHistoryResource;
use App\Models\ServicePriceHistory;

class ServicePriceHistoryController extends Controller
{
    public function index()
    {
        return ServicePriceHistoryResource::collection(ServicePriceHistory::all());
    }

    public function store(ServicePriceHistoryRequest $request)
    {
        return new ServicePriceHistoryResource(ServicePriceHistory::create($request->validated()));
    }

    public function show(ServicePriceHistory $servicePriceHistory)
    {
        return new ServicePriceHistoryResource($servicePriceHistory);
    }

    public function update(ServicePriceHistoryRequest $request, ServicePriceHistory $servicePriceHistory)
    {
        $servicePriceHistory->update($request->validated());

        return new ServicePriceHistoryResource($servicePriceHistory);
    }

    public function destroy(ServicePriceHistory $servicePriceHistory)
    {
        $servicePriceHistory->delete();

        return response()->json();
    }
}
