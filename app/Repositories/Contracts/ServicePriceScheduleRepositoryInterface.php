<?php

namespace App\Repositories\Contracts;

use App\Models\ServicePriceSchedule;
use Illuminate\Database\Eloquent\Collection;

interface ServicePriceScheduleRepositoryInterface
{
    public function all(): Collection;

    public function getByService(int $serviceId): Collection;

    public function getDue(string $date): Collection;

    public function find(int $id): ServicePriceSchedule;

    public function create(array $data): ServicePriceSchedule;

    public function delete(int $id): void;

    public function markApplied(int $id): void;
}
