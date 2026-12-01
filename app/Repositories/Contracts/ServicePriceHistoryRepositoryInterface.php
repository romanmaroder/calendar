<?php

namespace App\Repositories\Contracts;

interface ServicePriceHistoryRepositoryInterface
{
    public function create(array $data);

    public function getByService(int $serviceId, int $limit = 50);
}
