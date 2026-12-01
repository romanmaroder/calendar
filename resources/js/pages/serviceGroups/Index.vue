<!-- resources/js/Pages/ServiceGroups/Index.vue -->

<script setup lang="ts">
import Table from '@/components/serviceGroups/Table.vue';
import Layout from '@/layouts/AppLayout.vue';
import { BreadcrumbItem } from '@/types';
import { ServiceGroupsIndexProps } from '@/types/models';
import { Head } from '@inertiajs/vue3';
import Toast from 'primevue/toast';
import { PropType, provide, ref } from 'vue';
import { GroupTranslations } from '@/types/translations';

const props = defineProps({
    groups: {
        type: Object as PropType<ServiceGroupsIndexProps>,
        required: true,
    },
    count: {
        type: Number,
    },
    translations: {
        type: Object as PropType<GroupTranslations>,
        required: true,
    },
});
const breadcrumbs: BreadcrumbItem[] = [
    { title: props.translations?.title, href: '' }
];
provide('translations', props.translations);
const total = ref();

const counter = (num: number) => {
    total.value = num;
};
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
                <Table
                    :entities="props.groups"
                    :tools="{
                        create: true,
                        update: true,
                        show: true,
                        remove: true,
                    }"
                    @count="counter"
                />
            </div>
        </div>
    </Layout>
</template>
