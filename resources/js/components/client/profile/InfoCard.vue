<!--
<script setup lang="ts">
import { Client } from '@/types';
import { ComputedRef, inject, onMounted, PropType } from 'vue';
import { ClientTranslations } from '@/types/translations';

defineProps({
    client: { type: Object as PropType<Client | null>},
    title: { type: String, default: '' },
});
const translations = inject<ComputedRef<ClientTranslations>>('translations');
onMounted(()=>{
    console.log(translations?.value)
})
</script>

<template>
    <Card class="rounded-xl shadow-sm not-dark:!bg-gray-100">
        <template #content>
            <slot>
                <div class="flex items-start justify-between">
                    <h3 class="text-lg font-semibold">{{ title }}</h3>
                    &lt;!&ndash;            <Button icon="pi pi-pencil" class="p-button-text" />&ndash;&gt;
                </div>

                <div class="mt-3 space-y-4 text-sm text-slate-700 dark:text-slate-200">
                    <div v-if="client?.birthday" class="flex flex-wrap">
                        <div class="w-44 text-slate-500 dark:text-slate-300">{{translations?.table?.birthday}}</div>
                        <time class="font-medium" :datetime="client?.birthday">{{ client?.birthday }}</time>
                    </div>
                    <div v-if="client?.created_at" class="flex flex-wrap">
                        <div class="w-44 text-slate-500 dark:text-slate-300">{{translations?.table?.created_at}}</div>
                        <time class="font-medium" :datetime="client?.created_at">{{ client?.created_at }}</time>
                    </div>
                    <div v-if="client?.source" class="flex flex-wrap">
                        <div class="w-44 text-slate-500 dark:text-slate-300">{{translations?.table?.source}}</div>
                        <div class="font-medium">{{ client?.source }}</div>
                    </div>
                    <div v-if="client?.comment" class="flex flex-wrap">
                        <div class="w-44 text-slate-500 dark:text-slate-300">{{translations?.table?.comment}}</div>
                        <div class="font-medium">{{ client?.comment }}</div>
                    </div>
                </div>
            </slot>
        </template>
    </Card>
</template>

<style scoped></style>
-->
<!-- Инфо-карточка клиента: дата рождения, дата создания, источник,
     комментарий. Содержимое можно переопределить слотом. -->
<script setup lang="ts">
import type { Client } from '@/types';
import type { ClientTranslations } from '@/types/translations';
import Card from 'primevue/card';
import { type ComputedRef, computed, inject } from 'vue';

interface Props {
    client?: Client | null;
    title?: string;
}

const props = withDefaults(defineProps<Props>(), {
    client: null,
    title: '',
});

const translations = inject<ComputedRef<ClientTranslations>>('translations');

interface InfoRow {
    label?: string;
    value: string | null | undefined;
    isDate: boolean;
}

// Без явного <InfoRow[]>: предикат фильтра сужает value до string,
// и выведенный тип rows — (InfoRow & { value: string })[]
const rows = computed(() => {
    const client = props.client;
    if (!client) return [];

    const items: InfoRow[] = [
        { label: translations?.value?.table?.birthday, value: client.birthday, isDate: true },
        { label: translations?.value?.table?.created_at, value: client.created_at, isDate: true },
        { label: translations?.value?.table?.source, value: client.source, isDate: false },
        { label: translations?.value?.table?.comment, value: client.comment, isDate: false },
    ];

    return items.filter((row): row is InfoRow & { value: string } => row.value != null && row.value !== '');
});
</script>

<template>
    <Card class="rounded-xl shadow-sm not-dark:!bg-gray-100">
        <template #content>
            <slot>
                <div class="flex items-start justify-between">
                    <h3 class="text-lg font-semibold">{{ title }}</h3>
                    <!-- <Button icon="pi pi-pencil" class="p-button-text" /> -->
                </div>

                <div class="mt-3 space-y-4 text-sm text-slate-700 dark:text-slate-200">
                    <div v-for="row in rows" :key="row.label ?? row.value" class="flex flex-wrap">
                        <div class="w-44 text-slate-500 dark:text-slate-300">{{ row.label }}</div>
                        <time v-if="row.isDate" class="font-medium" :datetime="row.value">{{ row.value }}</time>
                        <div v-else class="font-medium">{{ row.value }}</div>
                    </div>
                </div>
            </slot>
        </template>
    </Card>
</template>

<style scoped></style>

