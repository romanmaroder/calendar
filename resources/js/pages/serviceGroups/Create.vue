<script setup lang="ts">
import Layout from '@/layouts/AppLayout.vue';
import { BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { PropType, provide } from 'vue';
import { GroupTranslations } from '@/types/translations';
import FormGroup from '@/components/serviceGroups/FormGroup.vue';

const props = defineProps({
    translations: {
        type: Object as PropType<GroupTranslations>,
        required: true,
    },
});

const breadcrumbs: BreadcrumbItem[] = [
    { title: props.translations.categories, href: '/service-groups' },
    { title: props.translations.title, href: '' },
];

provide('translations', props.translations);
</script>

<template>
    <Head :title="translations?.title" />
    <Layout :breadcrumbs="breadcrumbs">
        <form-group />
    </Layout>
</template>
