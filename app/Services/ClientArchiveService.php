<?php

namespace App\Services;

use App\Repositories\Contracts\ClientRepositoryInterface;
use App\Traits\PaginatesEntities;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Архив клиентов: удалённые записи (soft-delete).
 *
 * Поиск, сортировка и пагинация берутся из query-параметров
 * через трейт PaginatesEntities — тот же контракт, что и у основного списка.
 */
class ClientArchiveService
{
    use PaginatesEntities;

    public function __construct(
        private readonly ClientRepositoryInterface $repository,
    ) {}

    /**
     * Возвращает архив: только записи с deleted_at.
     * Сортировка по умолчанию — по дате удаления, свежие сверху.
     */
    public function archived(): LengthAwarePaginator
    {
        $query = $this->repository->getBaseQuery(includeTrashed: true)
            ->whereNotNull('deleted_at');

        return $this->paginateRequest(
            query: $query,
            sortableFields: ['deleted_at', 'name', 'id'],
            searchFields: ['name', 'phone'],
            defaultSortField: 'deleted_at',
            defaultSortOrder: 'desc',
        );
    }
}
