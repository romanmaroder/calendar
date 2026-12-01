<!-- Профиль клиента на странице просмотра: инфо-карточки, визиты,
     финансы, контекстное меню с проверкой прав и учётом архивности. -->
<script setup lang="ts">
import ProfileLayout from '@/layouts/profile/ProfileLayout.vue';
import { Client, SharedData } from '@/types';
import type { ClientTranslations } from '@/types/translations';
import { router, usePage } from '@inertiajs/vue3';
import FinanceCard from './FinanceCard.vue';
import InfoCard from './InfoCard.vue';
import ProfileCard from './ProfileCard.vue';
import VisitsList from './VisitsList.vue';
import { type ComputedRef, computed, inject, ref } from 'vue';
import { route } from 'ziggy-js';
import { Visit } from '@/types/models/Visit';
import { VisitGroup } from '@/components/client/profile/VisitsList.vue';

const props = defineProps<{
    client: Client;
}>();

// FIX: инжекты типизированы — на страницах они предоставляются как
// computed(() => props.translations), т.е. ComputedRef, а не сырой объект
const translations = inject<ComputedRef<ClientTranslations>>('translations');
const isDeleted = inject<ComputedRef<boolean>>('isDeleted', computed(() => false));

const page = usePage<SharedData>();

const hasPermission = (permission: string): boolean => {
    const userPermissions = page.props.auth?.user?.permissions ?? [];
    return userPermissions.includes(permission);
};

// NOTE: demo-данные — заглушки до подключения API и fullcalendar.
// Формат подогнан под будущие события календаря: ISO-датавремя,
// статус-ключ, цена
const visits = ref<Visit[]>([
    // На обслуживании (сейчас)
    { id: 1, service: 'Маникюр (покрытие)', master: 'Катя Тишевская', start: '2026-11-29T11:00:00', end:
            '2026-11-29T12:30:00',
        status: 'in_progress' },
    { id: 2, service: 'Педикюр (стопа)', master: 'Юлия Шевцова', start: '2026-11-29T14:00:00', end: '2026-11-29T15:30:00', status: 'in_progress' },

    // Будущие
    { id: 3, service: 'Маникюр (покрытие)', master: 'Катя Тишевская', start: '2026-12-02T11:00:00', end:
            '2026-12-02T12:30:00',
        status: 'planned' },
    { id: 4, service: 'Педикюр (полностью)', master: 'Юлия Шевцова', start: '2026-12-09T11:00:00', end: '2026-12-09T12:30:00', status: 'planned' },

    // Прошлые
    { id: 5, service: 'Маникюр (снятие)', master: 'Катя Тишевская', start: '2026-11-18T11:00:00', end:
            '2026-11-18T12:00:00',
        status: 'completed' },
    { id: 6, service: 'Педикюр (полностью)', master: 'Юлия Шевцова', start: '2026-11-04T11:00:00', end: '2026-11-04T12:30:00', status: 'completed' },
    { id: 7, service: 'Педикюр (полностью)', master: 'Юлия Шевцова', start: '2026-10-21T11:00:00', end: '2026-10-21T12:30:00', status: 'canceled' },
    { id: 8, service: 'Маникюр (покрытие)', master: 'Катя Тишевская', start: '2026-10-07T11:00:00', end:
            '2026-10-07T12:00:00',
        status: 'completed' },
]);

// Разбиение по вкладкам: фильтр по статусу вместо трёх отдельных массивов.
// Подписи — заглушки до переводов
const visitGroups = computed<VisitGroup[]>(() => {
    const planned = visits.value.filter((visit) => visit.status === 'in_progress');
    const future = visits.value.filter((visit) => visit.status === 'planned');
    const past = visits.value.filter((visit) => visit.status === 'completed' || visit.status === 'canceled');

    return [
        { key: 'planned', label: 'Текущие записи', visits: planned },
        { key: 'future', label: 'Будущие записи', visits: future },
        { key: 'past', label: 'Прошлые записи', visits: past },
    ];
});


// Средний чек: total / records. FIXME: подумать над логикой расчёта,
// возможно перенести в бэкенд или в отдельный композабл
const aov = computed(() => {
    if (props.client.total !== undefined && props.client.records !== undefined) {
        return Math.trunc(props.client.total / props.client.records);
    }
    return 0;
});

// FIX: items переведён в computed — labels читают translations.value
// на момент построения списка. Раньше это был статический ref,
// который один раз прочитал translations?.button.edit без .value:
// при inject-ComputedRef это всегда undefined, а при обновлении
// переводов подписи не обновлялись бы
const items = computed(() => [
    {
        label: translations?.value?.button.edit,
        icon: 'pi pi-pencil',
        permission: 'companies.edit',
        command: () => router.visit(route('clients.edit', props.client.id)),
    },
    {
        label: translations?.value?.clients,
        icon: 'pi pi-users',
        permission: null,
        command: () => router.visit(route('clients.index')),
    },
]);

// Фильтруем: показываем пункты без permission либо с нужным правом.
// Пункт «Редактировать» скрыт для удалённого клиента
const filteredItems = computed(() =>
    items.value.filter(
        (item) =>
            item.permission === null ||
            (hasPermission(item.permission) && !(isDeleted.value && item.icon === 'pi pi-pencil')),
    ),
);
</script>

<template>
    <ProfileLayout>
        <template #left-center-column>
            <ProfileCard :client="client" />
        </template>

        <template #right-center-column>
            <InfoCard :client="client" title="" />
        </template>

        <template #center-column>
            <VisitsList :groups="visitGroups" />
        </template>

        <template #right-column>
            <FinanceCard :data="{ total: client?.total, records: client?.records, aov }" title="" />
            <ContextMenu global :model="filteredItems" class="mobile-area" />
        </template>
    </ProfileLayout>
</template>

<style scoped></style>
