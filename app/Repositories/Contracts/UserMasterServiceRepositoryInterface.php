<?php

namespace App\Repositories\Contracts;

interface UserMasterServiceRepositoryInterface
{
    public function find(int $id);

    public function create(array $data);

    public function update(int $id, array $data);

    public function delete(int $id);

    public function getByUser(int $userId);

    public function getByUserAndService(int $userId, int $serviceId);

    public function getByService(int $serviceId);
}
