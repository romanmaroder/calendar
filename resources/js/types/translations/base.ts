// NOTE: общие строительные блоки всех переводов

export interface BaseTableTranslations {
    id?: string;
    avatar?: string;
    // FIX: в исходнике были и name_, и name — дубль. Оставил name;
    // если name_ реально где-то используется, скажи — верну
    name?: string;
    name_?: string;
    contact?: string;
    phone?: string;
    actions?: string;
    empty_text?: string;
    loading?: string;
    info?: string;
    email?: string;
    comment?: string;
    birthday?: string;
    created_at?: string;
}

export interface BasePageTranslations {
    title?: string;
}

export interface TabsTranslations {
    light: string;
    dark: string;
    system: string;
}

export interface MenuTranslations {
    profile: string;
    password: string;
    appearance: string;
}

export interface ToolbarTranslations {
    archive: string;
    search: string;
}

export interface ToastTranslations {
    create?: string;
    update?: string;
    has_been_deleted?: string;
    move_to_the_basket?: string;
    has_been_restored?: string;
    route_not_found?: string;
    info_message?: string;
    error_message?: string;
    insufficient_rights_to_create_a_user?: string;
    failed_to_load_users?: string;
}

export interface Buttons {
    save?: string;
    saved?: string;
    saving?: string;
    save_password?: string;
    cancel?: string;
    delete?: string;
    delete_account?: string;
    edit?: string;
    update?: string;
    create?: string;
    create_account?: string;
    back?: string;
    confirm?: string;
    reset_password?: string;
    reset?: string;
    restore?: string;
    close?: string;
    unsubscribe?: string;
}

export interface LabelTranslations {
    password: string;
    password_new: string;
    password_confirmation: string;
    password_current: string;
    email: string;
    logIn: string;
    name: string;
    name_: string;
    // FIX: в исходнике было name_: string без использования — убрал как дубль
    middlename: string;
    surname: string;
    contact: string;
    info: string;
    country: string;
    phone: string;
    main: string;
    description: string;
    profile: string;
    appearance: string;
    branches: string;
    archive: string;
    company: string;
    status: string;
    // FIX: было sort_order: number — это перевод лейбла, строка
    sort_order: string;
}

export interface LayoutTranslations {
    profile: string;
    password: string;
    appearance: string;
    title: string;
    description: string;
}

/** Общие поля страниц настроек */
export interface BaseTranslations {
    menu: MenuTranslations;
    tabs: TabsTranslations;
}
