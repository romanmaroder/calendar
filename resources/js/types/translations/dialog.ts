import { Buttons, ToastTranslations } from '@/types/translations';

export interface DialogTranslations {
    dialog_title?: string;
    dialog_description?: string;

    // общие для удалений/подтверждений
    question?: string;
    delete_forever_text?: string;
    delete_to_basket_text?: string;

    // специфичные
    profile_delete_account_title?: string;
    profile_delete_account_description?: string;
    profile_warning?: string;
    profile_warning_text?: string;
    branches_warning_text_dialog?: string;
    // FIX: было обязательным (unsubscribe: string) при том, что остальные
    // поля диалогов опциональны — привёл к общему виду
    unsubscribe?: string;

    roles_permission_text?: string;
    roles_text?: string;
    permissions_text?: string;

    delete_account?: string;
    password?: string;
    cancel?: string;
}

/** Для DeleteConfirmation */
export interface DeleteDialogTranslations {
    dialog?: DialogTranslations;
    button?: Buttons;
    toast?: ToastTranslations;
}

export interface RestoreTranslations {
    toast?: ToastTranslations;
}
