import type {
    BasePageTranslations,
    BaseTableTranslations,
    Buttons,
    DialogTranslations,
    ToastTranslations,
} from '@/types/translations';

export interface RolesTableTranslations extends BaseTableTranslations {
    permissions?: string;
}

export interface RolesTranslations extends BasePageTranslations {
    title: string;
    roles: string;
    table: RolesTableTranslations;
    button: Buttons;
    placeholder: {
        name: string;
        permissions: string;
    };
    dialog: DialogTranslations;
}

export interface PermissionsTableTranslations extends BaseTableTranslations {
    guard?: string;
}

export interface PermissionTranslations {
    title: string;
    message: string;
    table: PermissionsTableTranslations;
    button: Buttons;
    permissions: string;
    placeholder: {
        name: string;
        permissions: string;
    };
    dialog: DialogTranslations;
    toast: ToastTranslations;
}
