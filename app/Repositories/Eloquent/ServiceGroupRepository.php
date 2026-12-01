<?php

namespace App\Repositories\Eloquent;

use App\Models\ServiceGroup;
use App\Repositories\Contracts\ServiceGroupRepositoryInterface;

class ServiceGroupRepository implements ServiceGroupRepositoryInterface
{
    public function all()
    {
        return ServiceGroup::ordered()->get();
    }

    public function find(int $id)
    {
        return ServiceGroup::findOrFail($id);
    }

    public function create(array $data)
    {
        return ServiceGroup::create($data);
    }

    public function update(int $id, array $data)
    {
        $group = ServiceGroup::findOrFail($id);
        $group->update($data);

        return $group->fresh();
    }

    public function delete(int $id)
    {
        ServiceGroup::findOrFail($id)->delete();
    }

    /**
     * Группы с предзагруженными услугами — для вывода всего прайса
     * одним запросом (жадная загрузка, tránh N+1).
     */
    public function getOrderedWithServices()
    {
        return ServiceGroup::ordered()
            ->with(['services' => function ($q) {
                $q->ordered();
            }])
            ->get();
    }
}
