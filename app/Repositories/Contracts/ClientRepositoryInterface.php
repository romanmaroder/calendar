<?php

namespace App\Repositories\Contracts;

use App\Models\Client;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface ClientRepositoryInterface
{
    public function find(int $id): ?Client;

    public function create(array $data): Client;

    public function update(Client $client, array $data): Client;

    public function delete(Client $client): void;          // мягкое удаление

    public function forceDelete(Client $client): void;     // полное удаление

    public function restore(Client $client): void;

    public function bulkSoftDelete(array $ids): int;

    public function bulkForceDelete(array $ids): int;

    public function bulkRestore(array $ids): int;

    public function onlyTrashed(int $id): ?Client;

    public function listOnlyTrashed(int $perPage = 20): LengthAwarePaginator;

    public function countAll(): int;

    public function getBaseQuery(bool $includeTrashed = false): Builder;
}
