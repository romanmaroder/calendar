<?php

namespace App\Services;

use App\Models\ServiceGroup;
use App\Repositories\Contracts\ServiceGroupRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ServiceGroupService
{
    public function __construct(private ServiceGroupRepositoryInterface $groupRepo)
    {
    }

    public function list(): Collection
    {
        return $this->groupRepo->all();
    }

    public function listWithServices(): Collection
    {
        return $this->groupRepo->getOrderedWithServices();
    }

    public function find(int $id): ServiceGroup
    {
        return $this->groupRepo->find($id);
    }

    public function create(array $data): ServiceGroup
    {
        return $this->groupRepo->create($data);
    }

    public function update(int $id, array $data): ServiceGroup
    {
        return $this->groupRepo->update($id, $data);
    }

    public function delete(int $id): void
    {
        $this->groupRepo->delete($id);
    }
}
