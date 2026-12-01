import { Ref } from 'vue';
import { EntityWithId } from '@/types/entity';

/**
 * Оптимистичное удаление строк из таблицы:
 * убирает переданные строки (по id) из rows и очищает selection.
 * Работает с любой сущностью, у которой есть id.
 */
export function useRows<T extends EntityWithId>(
    rows?: Ref<T[]>,
    selectedRows?: T[],
): void {
    if (!rows || !selectedRows) {
        return;
    }
    rows.value = rows.value.filter(
        (row) => !selectedRows.some((selectedRow) => selectedRow.id === row.id),
    );
    selectedRows.length = 0;
}

export function workingWithTableItems() {
    return { useRows };
}
