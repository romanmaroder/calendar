import type { Company } from '@/types/models/Company';

export interface Branch {
    id: number;
    name: string;
    phone?: string;
    description: string;
    contact: string;
    avatar?: string;
    status: boolean;
    created_at: string;
    updated_at: string;
    // FIX: добавлен null — единый формат deleted_at во всех моделях
    deleted_at?: string | null;
    company?: Company;
    company_id?: number;

    // FIX: убрана индексная сигнатура
}
