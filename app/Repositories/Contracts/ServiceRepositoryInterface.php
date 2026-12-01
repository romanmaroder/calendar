<?php

namespace App\Repositories\Contracts;

interface ServiceRepositoryInterface
{
    public function all();

    public function find(int $id);

    public function create(array $data);

    public function update(int $id, array $data);

    public function delete(int $id);

    public function getByGroup(int $groupId);

    public function getActive();

    public function getActiveOrdered();
}
