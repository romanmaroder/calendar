<?php

namespace App\Repositories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentClientRepository implements Contracts\ClientRepositoryInterface
{

    public function find(int $id): ?Client
    {
        return Client::findOrFail($id);
    }

    public function create(array $data): Client
    {
        return Client::create($data);
    }

    public function update(Client $client, array $data): Client
    {
        $client->update($data);

        return $client->fresh();
    }

    public function delete(Client $client): void
    {
        $client->delete();
    }

    public function forceDelete(Client $client): void
    {
        $client->forceDelete();
    }

    public function restore(Client $client): void
    {
        $client->restore();
    }

    public function bulkSoftDelete(array $ids): int
    {
        return Client::whereIn('id', $ids)->delete();
    }

    public function bulkForceDelete(array $ids): int
    {
        return Client::withTrashed()->whereIn('id', $ids)->forceDelete();
    }

    public function bulkRestore(array $ids): int
    {
        return Client::onlyTrashed()->whereIn('id', $ids)->restore();
    }

    public function onlyTrashed(int $id): ?Client
    {
        return Client::onlyTrashed()->findOrFail($id);
    }

    public function listOnlyTrashed(int $perPage = 20): LengthAwarePaginator
    {
        return Client::onlyTrashed()->latest('created_at')->paginate($perPage);
    }

    public function countAll(): int
    {
        return Client::count();
    }

    public function getBaseQuery(bool $includeTrashed = false): Builder
    {
        $query = Client::query()->with('availabilities');

        if ($includeTrashed) {
            return $query->withTrashed();
        }

        return $query;
    }
}