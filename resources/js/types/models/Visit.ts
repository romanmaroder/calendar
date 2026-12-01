// types/models/Visit.ts
// Запись клиента на процедуру. Пока приходит только в виде demo-данных;
// позже — из API и fullcalendar (создание/редактирование/чтение/удаление)
export type VisitStatus = 'planned' | 'in_progress' | 'completed' | 'canceled';

export interface Visit {
    id: number | string;
    service: string;
    master: string;
    // ISO-датавремя — формат, который fullcalendar и бэкенд отдают из коробки
    start: string;
    end: string;
    status: VisitStatus;
    price?: number;
}
