import type { Country } from '@/types/models/Country';

export interface Company {
    id: number;
    name: string;
    phone?: string;
    description?: string;
    contact?: string;
    info?: string;
    avatar?: string;
    country?: Country;
    country_id?: number;

    // FIX: убрана индексная сигнатура;
    // заодно вложенный объект country из Branch теперь переиспользует этот тип
    // вместо дублированного инлайн-объявления
}
