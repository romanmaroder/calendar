<?php

namespace App\Services;

use App\Models\UserMasterService;
use App\Repositories\Contracts\UserMasterServiceRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

readonly class UserMasterServiceService
{
    public function __construct(
        private UserMasterServiceRepositoryInterface $masterServiceRepo
    ) {}

    public function listByUser(int $userId): Collection
    {
        return $this->masterServiceRepo->getByUser($userId);
    }

    public function listByService(int $serviceId): Collection
    {
        return $this->masterServiceRepo->getByService($serviceId);
    }

    public function find(int $id): UserMasterService
    {
        return $this->masterServiceRepo->find($id);
    }

    public function create(array $data): UserMasterService
    {
        return $this->masterServiceRepo->create($data);
    }

    public function update(int $id, array $data): UserMasterService
    {
        return $this->masterServiceRepo->update($id, $data);
    }

    public function delete(int $id): void
    {
        $this->masterServiceRepo->delete($id);
    }
}
