import type { Branch } from '@/types/models/Branch';

export interface User {
    id: string | number;
    name: string;
    surname?: string;
    middleName?: string;
    phone?: string;
    comment?: string;
    birthday?: string;
    email: string;
    avatar?: string;
    branch_id?: string | number;
    branch?: Branch;
    email_verified_at?: string | null;
    created_at?: string;
    updated_at?: string;
    deleted_at?: string | null;

    // FIX: бэкенд расшаривает права и роли внутри пользователя
    // (HandleInertiaRequests::share), поэтому поля здесь, а не в Auth
    permissions?: string[];
    roles?: string[];
}
