<!-- Список записей клиента по вкладкам: будущие, текущие, прошлые.
     Группы приходят готовыми из родителя — одна разметка на все вкладки. -->
<script setup lang="ts">
import type { Visit, VisitStatus } from '@/types/models/Visit';
import Tab from 'primevue/tab';
import TabList from 'primevue/tablist';
import TabPanel from 'primevue/tabpanel';
import TabPanels from 'primevue/tabpanels';
import Tabs from 'primevue/tabs';

export interface VisitGroup {
    key: string;
    label: string;
    visits: Visit[];
}

interface Props {
    groups: VisitGroup[];
}

defineProps<Props>(); //TODO ПЕРЕВОД

// NOTE: подписи статусов — заглушка до подключения переводов;
// переехать в ClientTranslations.table
const statusLabels: Record<VisitStatus, string> = {
    planned: 'Запланировано',
    in_progress: 'На обслуживании',
    completed: 'Завершён',
    canceled: 'Отменён',
};

// ISO-даты из данных визитов форматируются для отображения здесь:
// в данных хранится машиночитаемое значение, в шаблоне — человекочитаемое
const timeFormatter = new Intl.DateTimeFormat('ru-RU', { hour: '2-digit', minute: '2-digit' });
const dateFormatter = new Intl.DateTimeFormat('ru-RU', { day: '2-digit', month: 'short', year: 'numeric' });

const formatTime = (iso: string) => timeFormatter.format(new Date(iso));
const formatDate = (iso: string) => dateFormatter.format(new Date(iso));
</script>

<template>
    <Tabs :value="groups[0]?.key" scrollable class="shadow-sm rounded-t-xl rounded-b-xl">

    <TabList
            :pt="{
                tabList: ' not-dark:!bg-gray-100 rounded-t-xl',
                content: ' not-dark:!bg-gray-100 rounded-t-xl',
            }"
        >
            <Tab v-for="group in groups" :key="group.key" :value="group.key">
                {{ group.label }}{{ group.visits.length ? ` (${group.visits.length})` : '' }}
            </Tab>
        </TabList>
        <TabPanels
            :pt="{
                root: { class: ' not-dark:!bg-gray-100 rounded-b-xl' },
            }"
        >
            <TabPanel v-for="group in groups" :key="group.key" :value="group.key">
                <div class="space-y-4 divide-y-2 divide-gray-200 sm:divide-y-0">
                    <div
                        v-for="visit in group.visits"
                        :key="visit.id"
                        class="grid grid-cols-1 items-center gap-4 sm:grid-cols-12"
                    >
                        <div class="text-sm sm:col-span-3">
                            <time class="text-xs text-slate-400 dark:text-slate-300" :datetime="visit.start">
                                {{ formatTime(visit.start) }}
                            </time>
                            <time class="block font-semibold" :datetime="visit.start">
                                {{ formatDate(visit.start) }}
                            </time>
                        </div>
                        <div class="text-sm sm:col-span-5">
                            <div class="text-xs text-slate-400 dark:text-slate-300">Услуга:</div>
                            <div class="font-medium">{{ visit.service }}</div>
                        </div>
                        <div class="text-sm sm:col-span-2">
                            <div class="text-xs text-slate-400 dark:text-slate-300">Мастер:</div>
                            <div class="font-medium">{{ visit.master }}</div>
                        </div>
                        <div class="text-sm sm:col-span-2">
                            <div class="text-xs text-slate-400 dark:text-slate-300">Статус:</div>
                            <span class="font-medium">{{ statusLabels[visit.status] }}</span>
                        </div>
                    </div>
                </div>
            </TabPanel>
        </TabPanels>
    </Tabs>
</template>

<style scoped></style>
