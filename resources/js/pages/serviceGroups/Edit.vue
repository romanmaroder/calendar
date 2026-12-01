<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Layout from '@/layouts/AppLayout.vue';
import FormGroup from '@/components/serviceGroups/FormGroup.vue';
import { BreadcrumbItem } from '@/types';
import { ServiceGroup } from '@/types/models';
import { onMounted, PropType, provide } from 'vue';
import { GroupTranslations } from '@/types/translations';

const props = defineProps({
    group: {
        type: Object as PropType<ServiceGroup>,
        required: true,
    },
    translations: {
        type: Object as PropType<GroupTranslations>,
        required: true,
    },
});

const breadcrumbs: BreadcrumbItem[] = [
    { title: props.translations.categories, href: '/service-groups' },
    { title: props.translations.title + props.group.name, href: '' },
];

provide('translations', props.translations);

onMounted(()=>{
    console.log('Edit',props.translations);
})
</script>

<template>
    <Head :title="props.group.name" />
    <Layout :breadcrumbs="breadcrumbs">
        <form-group :group="group" />
    </Layout>
</template>

<style scoped></style>