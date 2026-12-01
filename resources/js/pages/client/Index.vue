<script setup lang="ts">
import Table from '@/components/client/Table.vue';
import Layout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import Toast from 'primevue/toast';
import { computed, provide } from 'vue';
import { ClientsPageProps } from '@/types';
import { BreadcrumbItem } from '@/types';

// --- Данные страницы -------------------------------------------------------

const props = defineProps<ClientsPageProps>();

// --- Хлебные крошки ----------------------------------------------------------

// computed: если translations когда-нибудь придут обновлённым пропом
// (например, через only: ['translations']), ссылка не устареет
const breadcrumbs = computed<BreadcrumbItem[]>(() => [
    { title: props.translations?.title, href: '/clients' },
]);

// --- Общие данные для дочерних компонентов -----------------------------------

// Внуки (Table, DeleteConfirmation, Restore и т.д.) берут переводы
// через inject('translations') — прокидывать пропом через все уровни не нужно
provide('translations', computed(() => props.translations));

</script>

<template>
    <Head :title="translations?.title" />

    <Layout :breadcrumbs="breadcrumbs">
        <Toast
            :pt="{
                root: {
                    class: '!max-w-max',
                },
            }"
        />

        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
            <div class="card">
                <!-- restore: false указан явно — при чтении видно,
                     что восстановление на этой странице недоступно -->
                <Table
                    :entities="clients"
                    :tools="{
                        create: true,
                        update: true,
                        show: true,
                        restore: false,
                        remove: true,
                    }"
                />
            </div>
        </div>
    </Layout>
</template>
