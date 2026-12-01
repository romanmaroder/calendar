import type {
    BasePageTranslations,
    BaseTableTranslations,
    Buttons,
    DialogTranslations,
    LabelTranslations,
    ToastTranslations,
    ToolbarTranslations,
} from '@/types/translations';

export interface BranchTableTranslations extends BaseTableTranslations {
    status_users?: string;
}

export interface BranchTranslations extends BasePageTranslations {
    title: string;
    branches: string;
    toolbar: ToolbarTranslations;
    button: Buttons;
    table: BranchTableTranslations;
    dialog: DialogTranslations;
    toast: ToastTranslations;
    label: LabelTranslations;
}
