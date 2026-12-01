import type { Client } from '@/types/models/Client';

export interface ClientAvailability {
    id: number;
    client_id: number;
    day_of_week: number;
    day_name: string;
    booking_lead_weeks: number;
    start_time: string;
    end_time: string | null;
    // FIX: вместо инлайн-объекта { id; name; surname } — полноценный Client.
    // Поле было неточным: если рендеришь клиента целиком (id + имя + фамилия
    // + что-то ещё), инлайн-тип упадёт
    client?: Client;
    created_at: string | null;
    updated_at: string | null;
}

export interface ClientAvailabilityFormData {
    client_id: number;
    day_of_week: number;
    booking_lead_weeks: number;
    start_time: string;
    end_time: string | null;
}
