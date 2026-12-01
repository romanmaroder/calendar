<?php

namespace App\Repositories\Eloquent;

use App\Models\ClientAvailability;
use App\Repositories\Contracts\ClientAvailabilityRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ClientAvailabilityRepository implements ClientAvailabilityRepositoryInterface
{
    public function all(): Collection
    {
        return ClientAvailability::with('client')
            ->orderBy('client_id')
            ->orderBy('day_of_week')
            ->get();
    }
    public function find(int $id)
    {
        return ClientAvailability::findOrFail($id);
    }

    public function create(array $data)
    {
        return ClientAvailability::create($data);
    }

    public function update(int $id, array $data)
    {
        $record = ClientAvailability::findOrFail($id);
        $record->update($data);
        return $record->fresh();
    }

    public function delete(int $id): void
    {
        ClientAvailability::findOrFail($id)->delete();
    }

    public function bulkDelete(array $ids): void
    {
        ClientAvailability::whereIn('id', $ids)->delete();
    }

    public function getByClient(int $clientId)
    {
        return ClientAvailability::with([
                                            'client' => fn($q) => $q->select('id', 'name', 'surname')
                                        ])->where('client_id', $clientId)
            ->orderBy('day_of_week')
            ->get();
    }
}