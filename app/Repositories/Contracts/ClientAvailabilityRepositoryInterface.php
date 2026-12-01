<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface ClientAvailabilityRepositoryInterface
{
    public function all(): Collection;

    public function find(int $id);

    public function create(array $data);

    public function update(int $id, array $data);

    public function delete(int $id);

    public function getByClient(int $clientId);

    public function bulkDelete(array $ids): void;
}
