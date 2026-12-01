<!-- Страница архива клиентов: таблица удалённых клиентов
     с действиями восстановления и окончательного удаления. -->
<script setup lang="ts">
import Table from '@/components/client/Table.vue';
import Layout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import type { ClientsPageProps } from '@/types/pages';
import { Head } from '@inertiajs/vue3';
import Toast from 'primevue/toast';
import { computed, provide } from 'vue';

const props = defineProps<ClientsPageProps>();

// computed: тот же контракт provide, что на остальных страницах клиентов
provide(
    'translations',
    computed(() => props.translations),
);

// FIX: крошки были статическим массивом — один раз прочитали props на
// setup и заморозились. С computed ссылка живёт вместе с пропами
const breadcrumbs = computed<BreadcrumbItem[]>(() => [
    { title: props.translations.title, href: '/clients' },
    { title: props.translations.label.archive, href: '' },
]);
</script>

<template>
    <!-- FIX: было translations?.label?.archive — translations в контракте
         обязательны, ?. только затемнял типы -->
    <Head :title="props.translations.label.archive" />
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
                <Table
                    :entities="clients"
                    :tools="{
                        restore: true,
                        remove: true,
                    }"
                    :is-archive="props.isArchive"
                />
            </div>
        </div>
    </Layout>
</template>
