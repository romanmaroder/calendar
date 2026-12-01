<!-- resources/js/Pages/ClientAvailabilities/Index.vue -->
<!-- Страница расписаний: общий список (без client_id) или список одного клиента.
     CRUD через Inertia-роуты, подтверждение удаления — нативным confirm. -->
<script setup lang="ts">
import Layout from '@/layouts/AppLayout.vue';
import { getFullname } from '@/composables/useFullname';
import type { BreadcrumbItem, ClientAvailabilitiesIndexProps } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps<ClientAvailabilitiesIndexProps>(); //TODO ПЕРЕВОД

// FIX: раньше хлебные крошки строились от availabilities[0]?.client —
// при пустом списке это undefined, и крошки ломались.
// Клиент берётся из первой записи, если она есть; заголовок — computed,
// чтобы не дублировать тернарник из шаблона
const firstClient = computed(() => props.availabilities[0]?.client);
const pageTitle = computed(() => (props.clientId ? 'Доступность клиента' : 'Доступность клиентов'));

// FIX: была крошка с пустым title и href — убрана; цепочка осмысленная:
// Клиенты → клиент → текущая страница
const breadcrumbs = computed<BreadcrumbItem[]>(() => [
    { title: 'Клиенты', href: route('clients.index') },
    ...(firstClient.value
        ? [{ title: getFullname({ name: firstClient.value.name, surname: firstClient.value.surname }), href: route('clients.edit', firstClient.value.id) }]
        : []),
    { title: 'Расписание', href: '' },
]);

function destroy(id: number): void {
    if (confirm('Удалить расписание?')) {
        router.delete(route('client-availabilities.destroy', id));
    }
}
</script>

<template>
    <Layout :breadcrumbs="breadcrumbs">
        <Head :title="pageTitle" />

        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">{{ pageTitle }}</h2>
            <Link
                v-if="clientId"
                :href="route('client-availabilities.create', { client_id: clientId })"
                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium"
            >
                + Добавить расписание
            </Link>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th v-if="!clientId" class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Клиент</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">День</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Время</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Запись за (нед.)</th>
                    <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Действия</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                <tr v-for="avail in availabilities" :key="avail.id" class="hover:bg-gray-50">
                    <td v-if="!clientId" class="px-6 py-4 text-sm text-gray-500">
                        {{ getFullname({ name: avail.client?.name, surname: avail.client?.surname }) }}
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ avail.day_name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ avail.start_time }}<span v-if="avail.end_time"> — {{ avail.end_time }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ avail.booking_lead_weeks }}</td>
                    <td class="px-6 py-4 text-right space-x-3">
                        <Link :href="route('client-availabilities.edit', avail.id)" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                            Изменить
                        </Link>
                        <button class="text-red-600 hover:text-red-800 text-sm font-medium" @click="destroy(avail.id)">
                            Удалить
                        </button>
                    </td>
                </tr>
                <tr v-if="availabilities.length === 0">
                    <td :colspan="clientId ? 4 : 5" class="px-6 py-12 text-center text-gray-400">Расписания пока нет.</td>
                </tr>
                </tbody>
            </table>
        </div>
    </Layout>
</template>
