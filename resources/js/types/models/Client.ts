import type { ClientAvailability } from '@/types/models/ClientAvailability';

export interface Client {
    id: number;
    name: string;
    surname?: string;
    middleName?: string;
    phone?: string;
    comment?: string;
    email: string;
    birthday: string | null;
    avatar?: string |null;
    avatar_url?: string | null;
    blacklist?: boolean;
    prepayment?: boolean;
    discount?: number;
    records?: number;
    total?: number;
    source?: string;
    created_at: string;
    updated_at: string;
    deleted_at?: string | null;
    // NOTE: циклическая ссылка (ClientAvailability → Client → ClientAvailability)
    // для TypeScript безопасна: import type ничего не тянет в рантайм
    availabilities?: ClientAvailability[];

    // FIX: убрана индексная сигнатура — по таблице видно все используемые поля
}
