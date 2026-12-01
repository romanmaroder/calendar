import type {
    BasePageTranslations,
    BaseTableTranslations,
    Buttons,
    DialogTranslations,
    LabelTranslations,
    ToastTranslations,
    ToolbarTranslations,
} from '@/types/translations';

export interface ClientTableTranslations extends BaseTableTranslations {
    phone_email?: string;
    discount?: string;
    blacklist?: string;
    prepayment?: string;
    source?: string;
    total: string;
}

export interface ClientLabelTranslations extends LabelTranslations {
    average_check: string;
    calendar_entries: string;
}

export interface ClientTranslations extends BasePageTranslations {
    title: string;
    clients: string;
    message: string;
    toolbar: ToolbarTranslations;
    button: Buttons;
    table: ClientTableTranslations;
    dialog: DialogTranslations;
    toast: ToastTranslations;
    label: ClientLabelTranslations;
}
