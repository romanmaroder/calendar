<?php

namespace App\Services;

use App\Models\Client;
use App\Repositories\Contracts\ClientRepositoryInterface;
use App\Traits\PaginatesEntities;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class ClientService
{
    use PaginatesEntities;

    public function __construct(
        private readonly ClientRepositoryInterface $repository,
    ) {}

    public function index(Request $request): LengthAwarePaginator
    {
        // Базовый запрос: только активные клиенты
        $query = $this->repository->getBaseQuery(includeTrashed: false);

        return $this->paginateRequest(
            query: $query,
            sortableFields: ['id', 'name', 'email', 'phone', 'discount', 'prepayment', 'created_at'],
            searchFields: ['id', 'name', 'surname', 'phone', 'email'], // Гибкие поля поиска
            defaultSortField: 'created_at',
            defaultSortOrder: 'desc',
        );
    }

    public function store(array $data): Client
    {
        $data['password'] = $data['password'] ?? '';

        return $this->repository->create($data);
    }

    public function update(Client $client, array $data): Client
    {
        $client->update($data);

        return $client->fresh();
    }

    public function softDelete(Client $client): void
    {
        $client->delete();
    }

    public function bulkSoftDelete(array $ids): int
    {
        return $this->repository->bulkSoftDelete($ids);
    }

    public function bulkForceDelete(array $ids): int
    {
        return $this->repository->bulkForceDelete($ids);
    }

    public function restore(Client $client): void
    {
        $client->restore();
    }

    public function forceDelete(Client $client): void
    {
        // Логика удаления файла аватара — тоже сюда или в отдельный AvatarService
        if ($client->avatar) {
            Storage::disk('public')->delete($client->avatar);
        }

        $client->forceDelete();
    }
}
