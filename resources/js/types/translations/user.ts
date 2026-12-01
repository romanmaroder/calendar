import type {
    BasePageTranslations,
    BaseTableTranslations,
    Buttons,
    DialogTranslations,
    LabelTranslations,
    ToastTranslations,
    ToolbarTranslations,
} from '@/types/translations';

export interface UserTableTranslations extends BaseTableTranslations {
    phone_email?: string;
    roles?: string;
    no_roles?: string;
}

export interface UserTranslations extends BasePageTranslations {
    title: string;
    users: string;
    message: string;
    toolbar: ToolbarTranslations;
    button: Buttons;
    table: UserTableTranslations;
    dialog: DialogTranslations;
    toast: ToastTranslations;
    label: LabelTranslations;
}
