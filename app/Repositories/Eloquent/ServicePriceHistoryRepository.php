<?php

namespace App\Repositories\Eloquent;

use App\Models\ServicePriceHistory;
use App\Repositories\Contracts\ServicePriceHistoryRepositoryInterface;

class ServicePriceHistoryRepository implements ServicePriceHistoryRepositoryInterface
{
    public function create(array $data)
    {
        return ServicePriceHistory::create($data);
    }

    public function getByService(int $serviceId, int $limit = 50)
    {
        return ServicePriceHistory::where('service_id', $serviceId)
            ->orderBy('changed_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
