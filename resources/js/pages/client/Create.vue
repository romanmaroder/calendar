<script setup lang="ts">
import FormClient from '@/components/client/FormClient.vue';
import Layout from '@/layouts/AppLayout.vue';
import { BreadcrumbItem } from '@/types';
import type { ClientCreatePageProps } from '@/types/pages';
import { Head } from '@inertiajs/vue3';
import { computed, onMounted, provide } from 'vue';

const props = defineProps<ClientCreatePageProps>();

// computed: если translations придут обновлённым пропом
// (например, через only: ['translations']), ссылка не устареет —
// тот же контракт, что и на Index и Edit
provide(
    'translations',
    computed(() => props.translations),
);

const breadcrumbs = computed<BreadcrumbItem[]>(() => [
    { title: props.translations.clients, href: '/clients' },
    { title: props.translations.title, href: '' },
]);

provide('translations', props.translations);


</script>

<template>
    <Head :title="translations?.title" />
    <Layout :breadcrumbs="breadcrumbs">
        <form-client />
    </Layout>
</template>
