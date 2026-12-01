<?php

namespace App\Repositories\Eloquent;

use App\Models\ServicePriceSchedule;
use App\Repositories\Contracts\ServicePriceScheduleRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ServicePriceScheduleRepository implements ServicePriceScheduleRepositoryInterface
{

    public function all(): Collection
    {
        return ServicePriceSchedule::with('service')->get();
    }

    public function getByService(int $serviceId): Collection
    {
        return ServicePriceSchedule::where('service_id', $serviceId)
            ->orderBy('effective_from', 'asc')
            ->get();
    }

    public function getDue(string $date): Collection
    {
        return ServicePriceSchedule::where('applied', false)
            ->where('effective_from', '<=', $date)
            ->with('service')
            ->get();
    }

    public function find(int $id): ServicePriceSchedule
    {
        return ServicePriceSchedule::findOrFail($id);
    }

    public function create(array $data): ServicePriceSchedule
    {
        return ServicePriceSchedule::create($data);
    }

    public function delete(int $id): void
    {
        ServicePriceSchedule::destroy($id);
    }

    public function markApplied(int $id): void
    {
        ServicePriceSchedule::where('id', $id)->update(['applied' => true]);
    }
}