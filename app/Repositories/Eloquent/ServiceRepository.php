<?php

namespace App\Repositories\Eloquent;

use App\Models\Service;
use App\Repositories\Contracts\ServiceRepositoryInterface;

class ServiceRepository implements ServiceRepositoryInterface
{
    public function all()
    {
        return Service::ordered()->with('group')->get();
    }

    public function find(int $id)
    {
        return Service::with(['group', 'priceHistories' => function ($q) {
            $q->orderBy('changed_at', 'desc');
        }])->findOrFail($id);
    }

    public function create(array $data)
    {
        return Service::create($data);
    }

    public function update(int $id, array $data)
    {
        $service = Service::findOrFail($id);
        $service->update($data);

        return $service->fresh();
    }

    public function delete(int $id): void
    {
        Service::findOrFail($id)->delete();
    }

    public function getByGroup(int $groupId)
    {
        return Service::where('group_id', $groupId)->ordered()->get();
    }

    public function getActive()
    {
        return Service::active()->ordered()->get();
    }

    public function getActiveOrdered()
    {
        return Service::active()
            ->ordered()
            ->with('group')
            ->get();
    }
}
