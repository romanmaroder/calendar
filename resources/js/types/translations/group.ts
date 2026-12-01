import type {
    BasePageTranslations,
    BaseTableTranslations,
    Buttons,
    DialogTranslations,
    LabelTranslations,
    ToastTranslations,
    ToolbarTranslations,
} from '@/types/translations';

export interface GroupTableTranslations extends BaseTableTranslations {
    sort_order?: string;
}

export interface GroupTranslations extends BasePageTranslations {
    title: string;
    categories: string;
    prompt: string;
    toolbar: ToolbarTranslations;
    button: Buttons;
    table: GroupTableTranslations;
    dialog: DialogTranslations;
    toast: ToastTranslations;
    label: LabelTranslations;
}
