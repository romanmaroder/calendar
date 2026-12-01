<?php

namespace App\Services;


use App\Models\ServicePriceSchedule;
use App\Repositories\Contracts\ServicePriceScheduleRepositoryInterface;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

readonly class ServicePriceScheduleService
{
    public function __construct(
        private ServicePriceScheduleRepositoryInterface $scheduleRepo,
        private ServiceRepositoryInterface $serviceRepo,
    ) {}

    public function listByService(int $serviceId): Collection
    {
        return $this->scheduleRepo->getByService($serviceId);
    }

    public function create(array $data): ServicePriceSchedule
    {
        return $this->scheduleRepo->create($data);
    }

    public function delete(int $id): void
    {
        $this->scheduleRepo->delete($id);
    }

    public function applyDue(): int
    {
        $today = now()->toDateString();
        $due = $this->scheduleRepo->getDue($today);

        DB::transaction(function () use ($due) {
            foreach ($due as $schedule) {
                $this->serviceRepo->update($schedule->service_id, [
                    'price' => $schedule->price,
                ]);
                $this->scheduleRepo->markApplied($schedule->id);
            }
        });

        return $due->count();
    }
}
