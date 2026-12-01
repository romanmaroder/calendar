// FIX: разъехавшийся deleted_at приведён к string | null
// (в исходном User был string, в Client — string | null)
import type { PageProps } from '@inertiajs/core';
import type { LucideIcon } from 'lucide-vue-next';
import type { Config } from 'ziggy-js';
import type { User } from '@/types/models';

export interface Auth {
    user: User | null;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavItem {
    title: string;
    href: string;
    icon?: LucideIcon;
    isActive?: boolean;
}

/** Общие пропы всех Inertia-страниц */
export interface SharedData extends PageProps {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    ziggy: Config & { location: string };
    sidebarOpen: boolean;
    // FIX: middleware расшаривает флеш-сообщение из сессии
    // ('message' => $request->session()->get('message')) —
    // без этого поля чтение page.props.message ругнулось бы
    message?: string | null;
}

// NOTE: алиас оставлен только для обратной совместимости чужого кода;
// в новом коде используй BreadcrumbItem
export type BreadcrumbItemType = BreadcrumbItem;
