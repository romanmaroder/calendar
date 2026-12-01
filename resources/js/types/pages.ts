// NOTE: сюда свёл все постраничные пропы (раньше они лежали в models.ts
// и paginated.ts вперемешку с сущностями). Это контракты страниц, не модели.
// Контракты форм (то, что уходит на сервер) — в types/forms.ts.
import type {
    Client,
    ClientAvailability,
    Discount,
    Service,
    ServiceGroup,
    ServicePriceHistory,
    ServicePriceSchedule,
    ServiceWithMasterPrice,
    User,
    UserMasterService,
} from '@/types/models';
import type { Paginator } from '@/types/pagination';
import type { ClientTranslations } from '@/types/translations';

export interface ClientsPageProps {
    clients: Paginator<Client>;
    translations: ClientTranslations;
    isArchive?: boolean;
}

export interface ClientCreatePageProps {
    translations: ClientTranslations;
}
export interface ClientEditPageProps {
    client: Client;
    translations: ClientTranslations;
}

export interface ClientShowPageProps {
    client: Client;
    count?: number;
    isDeleted?: boolean;
    translations: ClientTranslations;
}
// === Client form ===
// Контракт пропов формы клиента. Поля самой формы — в forms.ts (ClientFormData)

export interface ClientFormProps {
    client?: Client | null;
    availabilities?: ClientAvailability[];
}

// === Services ===

export interface ServiceGroupsIndexProps {
    groups: ServiceGroup[];
}

export interface ServiceGroupsFormProps {
    group?: ServiceGroup;
}

export interface ServicesIndexProps {
    services: Service[];
}

export interface ServicesFormProps {
    service?: Service;
    groups: ServiceGroup[];
    // FIX: было schedules?: ServicePriceSchedule — единственное расписание
    // на форму, поле названо во множественном числе. Если массив не нужен — ок;
    // если нужен массив, поменяй тип на ServicePriceSchedule[]
    schedules?: ServicePriceSchedule;
}

export interface ServicesHistoryProps {
    history: ServicePriceHistory[];
    service: Service;
}

export interface ServicesForMasterProps {
    services: ServiceWithMasterPrice[];
    user: User;
    masters: User[];
}

// NOTE: проп пользовательских цен мастера не объявлен,
// но тип UserMasterService уже есть — добавь, когда появится страница
// export interface UserMasterServicesProps { ... }

// === Discounts ===

export interface DiscountsIndexProps {
    discounts: Discount[];
}

export interface DiscountsFormProps {
    discount?: Discount;
    services: Service[];
    groups: ServiceGroup[];
    masters: User[];
}

// === Client availability ===

export interface ClientAvailabilitiesIndexProps {
    availabilities: ClientAvailability[];
    clientId: number;
}

export interface ClientAvailabilitiesFormProps {
    availability?: ClientAvailability;
    clientId: number;
}

export interface PriceCalculationProps {
    services: Service[];
    masters: User[];
}
