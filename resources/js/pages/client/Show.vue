<!-- Страница просмотра клиента: крошки с учётом архива,
     прокидывание переводов и флага архивности в дочерние компоненты. -->
<script setup lang="ts">
import ClientProfile from '@/components/client/profile/ClientProfile.vue';
import { getFullname } from '@/composables/useFullname';
import Layout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import type { ClientShowPageProps } from '@/types/pages';
import { Head } from '@inertiajs/vue3';
import { computed, provide } from 'vue';

const props = defineProps<ClientShowPageProps>();

// computed: если пропы придут обновлёнными (например, после удаления
// клиента через only: ['client', 'isDeleted']), крошки и provide
// не устареют — тот же контракт, что на Index/Create/Edit
provide('translations', computed(() => props.translations));

// FIX: был provide('isDeleted', props.isDeleted) — сырым значением:
// если проп когда-нибудь обновится (клиент удалён/восстановлен),
// внуки останутся со старым флагом. Оборачиваем в computed
provide('isDeleted', computed(() => props.isDeleted ?? false));

const firstBreadcrumb = computed<BreadcrumbItem>(() =>
    props.isDeleted
        ? { title: props.translations.label.archive, href: '/clients/archive' }
        : { title: props.translations.clients, href: '/clients' },
);

const breadcrumbs = computed<BreadcrumbItem[]>(() => [
    firstBreadcrumb.value,
    { title: getFullname({ name: props.client.name, surname: props.client.surname }), href: '' },
]);
</script>

<template>
    <Head :title="props.client.surname" />
    <Layout :breadcrumbs="breadcrumbs">
        <client-profile :client="client" />
    </Layout>
</template>
