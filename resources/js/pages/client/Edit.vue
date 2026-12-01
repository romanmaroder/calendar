<script setup lang="ts">
import FormClient from '@/components/client/FormClient.vue';
import Layout from '@/layouts/AppLayout.vue';
import { BreadcrumbItem } from '@/types';
import type { ClientEditPageProps } from '@/types/pages';
import { Head } from '@inertiajs/vue3';
import { computed, provide } from 'vue';

const props = defineProps<ClientEditPageProps>();

const breadcrumbs = computed<BreadcrumbItem[]>(() => [
    { title: props.translations.clients, href: '/clients' },
    { title: `${props.translations.title} ${props.client.surname}`.trim(), href: '' },
]);

// computed: если translations когда-нибудь придут обновлённым пропом
// (например, через only: ['translations']), ссылка не устареет —
// тот же контракт, что и на Index
provide(
    'translations',
    computed(() => props.translations),
);
</script>

<template>
    <Head :title="props.client.surname" />
    <Layout :breadcrumbs="breadcrumbs">
        <form-client :client="client" />
    </Layout>
</template>
