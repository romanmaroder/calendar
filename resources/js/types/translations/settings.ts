import type {
    BaseTranslations,
    DialogTranslations,
    LayoutTranslations,
} from '@/types/translations';

/** Страница внешнего вида */
export interface AppearanceTranslations extends BaseTranslations {
    appearance_settings: string;
    appearance_description: string;
    layout: LayoutTranslations;
}

/** Страница пароля */
export interface PasswordTranslations extends BaseTranslations {
    password_settings: string;
    password_current: string;
    password_new: string;
    password_confirmation: string;
    password_info: string;
    password_description: string;
    save_password: string;
    saved: string;
    layout: LayoutTranslations;
}

/** Страница профиля */
export interface ProfileTranslations {
    profile_settings: string;
    profile_info: string;
    profile_update: string;
    profile_email_unverified: string;
    profile_email_verification: string;
    profile_verification_link: string;
    profile_layout_title: string;
    profile_layout_description: string;
    dialog_title: string;
    dialog_description: string;
    name: string;
    email: string;
    save: string;
    saved: string;
    layout: LayoutTranslations;
    dialog: DialogTranslations;
}
