import type {
    BasePageTranslations,
    BaseTableTranslations,
    Buttons,
    DialogTranslations,
    LabelTranslations,
    ToastTranslations,
    ToolbarTranslations,
} from '@/types/translations';

export interface CompanyTableTranslations extends BaseTableTranslations {
    phone_country?: string;
    description?: string;
}

export interface CompanyTranslations extends BasePageTranslations {
    title: string;
    companies: string;
    toolbar: ToolbarTranslations;
    button: Buttons;
    table: CompanyTableTranslations;
    dialog: DialogTranslations;
    toast: ToastTranslations;
    label: LabelTranslations;
}
