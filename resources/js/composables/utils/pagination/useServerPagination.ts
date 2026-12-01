import { router, usePage } from '@inertiajs/vue3';
import type { DataTablePageEvent, DataTableSortEvent } from 'primevue/datatable';
import { ref, watch } from 'vue';

interface Options {
    /** Имя Inertia-пропа, который перезагружаем: 'clients', 'orders' и т.д. */
    pageProp: string;
    /** Размер страницы по умолчанию. Должен совпадать с дефолтом на сервере */
    defaultPerPage?: number;
    /** Поле сортировки по умолчанию. Должно совпадать с трейтом на сервере */
    defaultSortField?: string;
    /** Порядок сортировки по умолчанию: 'asc' или 'desc' */
    defaultSortOrder?: 'asc' | 'desc';
    /** Задержка поиска, мс: запрос уходит после паузы в наборе текста */
    debounceMs?: number;
}

/**
 * Серверная пагинация для DataTable (lazy-режим).
 *
 * Композабл хранит и синхронизирует с URL: номер страницы, размер страницы,
 * сортировку и поисковый запрос. Все изменения уходят на сервер через
 * router.get с only: [pageProp] — данные приходят обновлённым пропом.
 */
export function useServerPagination({
                                        pageProp,
                                        defaultPerPage = 20,
                                        defaultSortField = 'id',
                                        defaultSortOrder = 'desc',
                                        debounceMs = 400,
                                    }: Options) {
    const page = usePage();

    // Значение «Все» в селекте размера страницы
    const ALL_VALUE = 'all';

    // --- Чтение начального состояния из URL -------------------------------
    // Параметры page, per_page, sort_field, sort_order, q переживают F5
    // и переход по ссылке: таблица восстанавливает ровно то, что в адресе.
    const initialQuery = Object.fromEntries(
        new URLSearchParams(page.url.split('?')[1] ?? ''),
    );

    /** Выбор пользователя в селекте размера страницы: число или «Все» */
    const perPageChoice = ref<number | typeof ALL_VALUE>(
        initialQuery.per_page === ALL_VALUE
            ? ALL_VALUE
            : Number(initialQuery.per_page) || defaultPerPage,
    );

    // Сколько строк реально показываем. При «Все» таблице нужен размер,
    // равный числу записей: актуальное значение подставит changePerPage,
    // здесь же — просто дефолт.
    const rows = ref(perPageChoice.value === ALL_VALUE ? defaultPerPage : perPageChoice.value);

    /** Индекс первой строки на странице — формат PrimeVue: от 0 */
    const first = ref(
        perPageChoice.value === ALL_VALUE || !initialQuery.page
            ? 0
            : (Number(initialQuery.page) - 1) * rows.value,
    );

    // --- Сортировка --------------------------------------------------------
    // Храним отдельно, чтобы стрелки в DataTable не слетали после каждой
    // перезагрузки пропов. sortOrder — в формате PrimeVue: 1 = asc, -1 = desc.
    const sortField = ref<string>(initialQuery.sort_field ?? defaultSortField);
    const sortOrder = ref<number>(initialQuery.sort_order === 'asc' ? 1 : -1);

    // --- Поиск -------------------------------------------------------------
    // Инициализируется из URL: после F5 в инпуте виден актуальный запрос,
    // а не пустая строка. watch без immediate — сам по себе запрос не запустит.
    const search = ref<string>(initialQuery.q ?? '');

    // --- Запрос к серверу --------------------------------------------------

    /**
     * Перезагружает pageProp с сохранением текущего query.
     * Пары updates поверх существующих параметров; значения undefined
     * убирают параметр из URL (сервер вернёт значение по умолчанию).
     */
    const reload = (updates: Record<string, string | number | undefined> = {}) => {
        const [path, queryString] = page.url.split('?');
        const query = Object.fromEntries(
            new URLSearchParams(queryString),
        ) as Record<string, string>;

        router.get(path, { ...query, ...updates }, {
            preserveState: true,
            preserveScroll: true,
            only: [pageProp],
        });
    };

    // --- Поиск с дебаунсом -------------------------------------------------
    // Запрос уйдёт через debounceMs после последнего изменения search.
    // Срабатывает и на ввод пользователя, и на программный сброс
    // search.value = '' (кнопка с крестиком) — отдельный обработчик не нужен.
    let searchTimer: ReturnType<typeof setTimeout>;

    watch(search, (term) => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            reload({ q: term || undefined, page: 1 });
        }, debounceMs);
    });

    // --- Обработчики DataTable ---------------------------------------------

    /** Переключение страницы (стрелки пагинатора) */
    const onPage = (event: DataTablePageEvent) => {
        first.value = event.first;
        reload({ page: event.page + 1, per_page: perPageChoice.value });
    };

    /** Клик по заголовку колонки. sortField может прийти массивом при multiSort — приводим к строке */
    const onSort = (event: DataTableSortEvent) => {
        const field = Array.isArray(event.sortField) ? event.sortField[0] : event.sortField;

        if (field) {
            sortField.value = field;
        }
        sortOrder.value = event.sortOrder ?? -1;

        // removable-sort: третий клик снимает сортировку (sortOrder = 0).
        // Убираем параметры из URL — сервер вернёт сортировку по умолчанию.
        if (event.sortOrder === 0) {
            reload({ sort_field: undefined, sort_order: undefined, page: 1 });
            return;
        }

        reload({
            sort_field: field,
            sort_order: event.sortOrder === 1 ? 'asc' : 'desc',
            page: 1,
        });
    };

    /**
     * Смена размера страницы из своего селекта (PerPageSelect).
     * @param value        число или «Все»
     * @param totalRecords общее число записей — нужно, чтобы показать «Все» одной страницей
     */
    const changePerPage = (value: number | typeof ALL_VALUE, totalRecords: number) => {
        perPageChoice.value = value;
        rows.value = value === ALL_VALUE ? Math.max(totalRecords, 1) : value;
        first.value = 0; // смена размера — всегда с первой страницы

        reload({ page: 1, per_page: value });
    };

    return {
        search,
        perPageChoice,
        rows,
        first,
        sortField,
        sortOrder,
        reload,
        onPage,
        onSort,
        changePerPage,
    };
}
