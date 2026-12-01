<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Серверная пагинация, поиск и сортировка по запросу клиента.
 *
 * Параметры запроса согласованы с композаблом useServerPagination:
 * q (поиск), per_page (число или 'all'), sort_field, sort_order.
 */
trait PaginatesEntities
{
    /** Разрешённые размеры страницы. Всё, что вне списка, — дефолт */
    private const ALLOWED_PER_PAGE = [1, 2, 5, 10, 20, 50];

    /**
     * Пагинирует запрос с поиском, сортировкой и поддержкой «показать все».
     *
     * @param Builder $query            Базовый запрос (уже с with(), where() и т.д.)
     * @param array   $sortableFields   Белый список полей для сортировки —
     *                                  защита от инъекции в orderBy
     * @param array   $searchFields     Поля поиска. Простой столбец — 'name',
     *                                  связь через точку — 'client.name' (orWhereHas)
     * @param string  $defaultSortField Поле сортировки по умолчанию
     * @param string  $defaultSortOrder Порядок по умолчанию: 'asc' или 'desc'
     * @param int|null $allLimit        Лимит строк при per_page=all —
     *                                  страховка от гигантского ответа; null — без лимита
     */
    protected function paginateRequest(
        Builder $query,
        array $sortableFields,
        array $searchFields,
        string $defaultSortField = 'id',
        string $defaultSortOrder = 'desc',
        ?int $allLimit = 1000,
    ): LengthAwarePaginator {
        $request = request();

        $this->applySearch($query, $searchFields);
        $this->applySort($query, $sortableFields, $defaultSortField, $defaultSortOrder);

        // «Показать все»: per_page=all — отдаём без нарезки на страницы
        if ($request->input('per_page') === 'all') {
            $total = $query->toBase()->getCountForPagination();

            return $query->paginate($allLimit !== null ? min($total, $allLimit) : $total);
        }

        // Обычная пагинация с валидацией per_page
        return $query->paginate($this->resolvePerPage());
    }

    /**
     * Поиск по списку полей: OR-условие по каждому полю.
     *
     * Список полей — константы кода, а не пользовательский ввод,
     * поэтому защита здесь не нужна. Пользовательская часть ($search)
     * уходит в запрос как binding через query builder.
     */
    private function applySearch(Builder $query, array $searchFields): void
    {
        $search = $this->extractSearchTerm();

        if ($search === null || $searchFields === []) {
            return;
        }

        $searchTerm = "%$search%";

        $query->where(function (Builder $q) use ($searchTerm, $search, $searchFields) {
            foreach ($searchFields as $field) {
                if (str_contains($field, '.')) {
                    // Поиск по полю связи: 'client.name' → orWhereHas('client', ...)
                    [$relation, $column] = explode('.', $field, 2);

                    $q->orWhereHas($relation, function (Builder $r) use ($column, $search, $searchTerm) {
                        $this->addSearchCondition($r, $column, $search, $searchTerm, orWhere: true);
                    });
                } else {
                    $this->addSearchCondition($q, $field, $search, $searchTerm, orWhere: true);
                }
            }
        });
    }

    /**
     * Извлекает поисковый запрос из ?q=.
     * Возвращает строку или null: пустая строка и не-строка
     * (например, ?q[]=1&q[]=2) поиск не запускают.
     */
    private function extractSearchTerm(): ?string
    {
        $search = request()->input('q');

        if (!is_string($search)) {
            return null;
        }

        $search = trim($search); // случайный пробел не сузит выдачу

        return $search === '' ? null : $search;
    }

    /**
     * Сортировка: поле строго из белого списка, порядок — только asc/desc.
     * При снятии сортировки (removable-sort) клиент шлёт sort_field=undefined —
     * оба параметра не пройдут проверку, и сработают дефолты из аргументов метода.
     */
    private function applySort(
        Builder $query,
        array $sortableFields,
        string $defaultSortField,
        string $defaultSortOrder,
    ): void {
        $sortField = request()->input('sort_field');

        // Защита от массивов: ?sort_field[]=name не должен упасть на in_array
        $sortField = is_string($sortField) ? $sortField : $defaultSortField;

        $safeSortField = in_array($sortField, $sortableFields, true)
            ? $sortField
            : $defaultSortField;

        $query->orderBy($safeSortField, request()->input('sort_order') === 'desc' ? 'desc' : 'asc');
    }

    /**
     * Добавляет условие поиска по одному полю.
     * Числовому запросу — точное совпадение ('15' не найдёт '1505'),
     * остальному — LIKE по вхождению.
     */
    private function addSearchCondition(
        Builder $q,
        string $field,
        string $search,
        string $searchTerm,
        bool $orWhere = false,
    ): void {
        $method = $orWhere ? 'orWhere' : 'where';

        if (is_numeric($search)) {
            $q->{$method}($field, '=', $search);
        } else {
            $q->{$method}($field, 'like', $searchTerm);
        }
    }

    /**
     * Размер страницы: только значения из белого списка, иначе — дефолт.
     * Дефолт должен совпадать с defaultPerPage в композабле на фронте.
     */
    private function resolvePerPage(int $defaultPerPage = 20): int
    {
        $perPage = request()->input('per_page');

        return in_array((int) $perPage, self::ALLOWED_PER_PAGE, true)
            ? (int) $perPage
            : $defaultPerPage;
    }
}
