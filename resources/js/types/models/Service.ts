// NOTE: все сервисы цен — в одном файле: ServiceGroup ↔ Service
// ссылаются друг на друга, разносить по файлам смысла нет
import type { User } from '@/types/models/User';

export type PriceType = 'base' | 'fixed' | 'percent' | 'amount';

export interface ServiceGroup {
    id: number;
    name: string;
    sort_order: number;
    services?: Service[];
    created_at?: string | null;
    updated_at?: string | null;
}

export interface Service {
    id: number;
    group_id: number;
    group?: ServiceGroup;
    name: string;
    price: number;
    sort_order: number;
    description: string | null;
    is_active: boolean;
    price_history?: ServicePriceHistory[];
    created_at: string | null;
    updated_at: string | null;
}

export interface ServicePriceHistory {
    id: number;
    service_id: number;
    price: number;
    changed_at: string;
    changed_by: string | null;
}

/**
 * FIX: в исходном models.ts этот тип назывался User и конфликтовал
 * с полноценным User из index.ts — в barrel получился бы дубль.
 * «Упрощённый мастер» — это проекция пользователя, а не отдельная сущность,
 * поэтому выражен через Pick от основного типа.
 */
export type Master = Pick<User, 'id' | 'name' | 'email'>;

export interface UserMasterService {
    id: number;
    user_id: number;
    service_id: number;
    price_type: PriceType;
    price_value: number;
    user?: Master;
    service?: Service;
    created_at: string | null;
    updated_at: string | null;
}

export interface ServiceWithMasterPrice {
    id: number;
    name: string;
    group_id: number;
    group_name: string | null;
    base_price: number;
    has_custom_price: boolean;
    price_type: PriceType | null;
    price_value: number | null;
    master_price: number;
    description: string | null;
    is_active: boolean;
    master_service_id: number | null;
}

export interface ServicePriceSchedule {
    id: number;
    price: number;
    effective_from: string;
    applied: boolean;
}

// === Типы для форм ===
// NOTE: оставил здесь же, рядом с сущностями, к которым относятся

export interface ServiceGroupFormData {
    name: string;
    sort_order: number;
}

export interface ServiceFormData {
    group_id: number;
    name: string;
    price: number;
    sort_order: number;
    description: string | null;
    is_active: boolean;
}

export interface UserMasterServiceFormData {
    user_id: number;
    service_id: number;
    price_type: PriceType;
    price_value: number;
}
