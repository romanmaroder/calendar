// FIX: импорт перенесён наверх файла (в исходнике стоял внизу — так не принято)
import type { PriceType } from '@/types/models';

/** Форматирует число в валюту (рубли). */
export function formatPrice(value: number | null | undefined): string {
    if (value === null || value === undefined) return '—';
    return new Intl.NumberFormat('ru-RU', {
        style: 'currency',
        currency: 'RUB',
        minimumFractionDigits: 0,
        maximumFractionDigits: 2,
    }).format(value);
}

/** Форматирует дату ISO в человеческий формат. */
export function formatDate(iso: string | null | undefined): string {
    if (!iso) return '—';
    return new Date(iso).toLocaleDateString('ru-RU', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}

/** Возвращает подпись для типа цены мастера. */
export function priceTypeLabel(type: PriceType | null): string {
    const labels: Record<PriceType, string> = {
        base: 'Базовая',
        fixed: 'Фиксированная',
        percent: 'Процент',
        amount: 'Сумма',
    };
    // FIX: labels теперь полностью типизированы по PriceType —
    // fallback `type ?? 'Базовая'` оставлен только для null
    return type ? labels[type] : 'Базовая';
}

/** Возвращает классы бейджа для типа цены. */
export function priceTypeBadgeClass(type: PriceType | null): string {
    const classes: Record<PriceType, string> = {
        base: 'bg-gray-100 text-gray-700',
        fixed: 'bg-blue-100 text-blue-700',
        percent: 'bg-purple-100 text-purple-700',
        amount: 'bg-amber-100 text-amber-700',
    };
    // FIX: `type` не может быть невалидной строкой — дублирующий fallback убран
    return type ? classes[type] : classes.base;
}
