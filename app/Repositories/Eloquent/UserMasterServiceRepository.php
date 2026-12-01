<?php

namespace App\Repositories\Eloquent;

use App\Models\UserMasterService;
use App\Repositories\Contracts\UserMasterServiceRepositoryInterface;

class UserMasterServiceRepository implements UserMasterServiceRepositoryInterface
{
    public function find(int $id)
    {
        return UserMasterService::with(['user', 'service'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return UserMasterService::create($data);
    }

    public function update(int $id, array $data)
    {
        $record = UserMasterService::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(int $id): void
    {
        UserMasterService::findOrFail($id)->delete();
    }

    public function getByUser(int $userId)
    {
        return UserMasterService::where('user_id', $userId)
            ->with('service.group')
            ->get();
    }

    public function getByUserAndService(int $userId, int $serviceId)
    {
        return UserMasterService::where('user_id', $userId)
            ->where('service_id', $serviceId)
            ->first();
    }

    public function getByService(int $serviceId)
    {
        return UserMasterService::where('service_id', $serviceId)
            ->with('user')
            ->get();
    }
}
