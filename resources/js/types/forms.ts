// NOTE: контракты Inertia-форм — то, что реально редактируется и уходит
// в put/post. Отдельно от пропов страниц (pages.ts) и от моделей:
// форма отличается от сущности (blacklist/prepayment — boolean под
// binary-чекбокс, birthday — строка локального формата).
// Read-only поля сущности сюда не включаются, если бэкенд их не ждёт.

export interface ClientFormData {
    id: number | string;
    avatar: string;
    name: string;
    surname: string;
    middleName: string;
    phone: string;
    email: string;
    birthday: string | null;
    comment: string;
    blacklist: boolean;
    prepayment: boolean;
    discount: number | null;
    source: string;
}
