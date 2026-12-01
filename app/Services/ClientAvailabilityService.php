<?php

namespace App\Services;

use App\Models\ClientAvailability;
use App\Repositories\Contracts\ClientAvailabilityRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

readonly class ClientAvailabilityService
{
    public function __construct(
        private ClientAvailabilityRepositoryInterface $availabilityRepo
    ) {}

    public function list(): Collection
    {
        return $this->availabilityRepo->all();
    }

    public function listByClient(int $clientId): Collection
    {
        return $this->availabilityRepo->getByClient($clientId);
    }

    public function find(int $id): ClientAvailability
    {
        return $this->availabilityRepo->find($id);
    }

    public function create(array $data): ClientAvailability
    {
        return $this->availabilityRepo->create($data);
    }

    public function update(int $id, array $data): ClientAvailability
    {
        return $this->availabilityRepo->update($id, $data);
    }

    public function delete(int $id): void
    {
        $this->availabilityRepo->delete($id);
    }

    public function bulkDelete(array $ids): void
    {
        $this->availabilityRepo->bulkDelete($ids);
    }
}
