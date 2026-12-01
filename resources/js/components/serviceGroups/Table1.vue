<!-- resources/js/components/serviceGroups/Table.vue -->
<script setup lang="ts">
import Show from '@/components/serviceGroups/Show.vue';
import DeleteConfirmation from '@/components/common/DeleteConfirmation.vue';
import Restore from '@/components/common/Restore.vue';
import { formatDate } from '@/types/format';
import { workingWithTableItems } from '@/composables/workingWithTableItems';
import type { ServiceGroupsIndexProps } from '@/types/models';
import { ServiceGroupTranslations } from '@/types/translations';
import { router, usePage } from '@inertiajs/vue3';
import { FilterMatchMode } from '@primevue/core/api';
import { useMediaQuery } from '@vueuse/core';
import { computed, inject, onBeforeMount, PropType, ref, watch } from 'vue';
import { route } from 'ziggy-js';

const props = defineProps({
    entities: {
        type: Object as PropType<ServiceGroupsIndexProps>,
        required: true,
        default() {
            return {};
        },
    },
    tools: {
        type: Object as PropType<{
            create?: boolean;
            update?: boolean;
            restore?: boolean;
            remove?: boolean;
            show?: boolean;
        }>,
        default() {
            return {
                create: false,
                update: false,
                restore: false,
                remove: false,
                show: false,
            };
        },
    },
});

const emit = defineEmits(['count']);

const translations = inject<ServiceGroupTranslations>('translations');

const page = usePage();

const hasPermission = (permission: string) => {
    const userPermissions = page.props.auth?.user?.permissions ?? [];
    return userPermissions.includes(permission);
};

const dt = ref();
const items = ref();
const count = ref(0);
const selectedItems = ref();
const filters = ref({
    global: { value: null, matchMode: FilterMatchMode.CONTAINS },
});
const loading = ref(true);
const pagination = ref(false);

const { useRows } = workingWithTableItems();

onBeforeMount(() => {
    items.value = props.entities;
    loading.value = false;
});

const isLargeScreen = useMediaQuery('(min-width: 640px)');

watch(items, () => {
    pagination.value = items.value.length > 0;
    count.value = items.value.length;
});

watch(count, () => {
    emit('count', count.value);
});

const isDeleted = computed(() => {
    return items.value.every((item: any) => !!item.deleted_at);
});

const onDeleteItem = (id: any) => {
    useRows(items, ref([id]));
};

const onLoadItem = () => {
    items.value = props.entities;
};

const onRestoreItem = (id: any) => {
    useRows(items, ref([id]));
};

const onRestoreSelectedItems = () => {
    useRows(items, selectedItems);
};

const onDeleteSelectedItems = () => {
    useRows(items, selectedItems);
};
</script>

<template>
    <div class="grid auto-cols-fr">
        <Toolbar
            class="mb-6"
            :pt="{
                end: 'w-full mt-3 sm:w-auto sm:mt-0',
            }"
        >
            <template #start>
                <div class="flex flex-row items-start">
                    <span class="">
                        <FormDrawer
                            v-if="tools.create && !isLargeScreen && hasPermission('service-groups.create')"
                            @new-group="onLoadItem"
                            icon-name="pi pi-plus"
                            raised
                            :label="translations?.button?.create"
                            title="Новая категория"
                        />
                        <Button
                            v-if="tools.create && isLargeScreen && hasPermission('service-groups.create')"
                            icon="pi pi-plus"
                            :label="translations?.button?.create"
                            raised
                            size="small"
                            class="mx-2"
                            @click="router.visit(route('service-groups.create'))"
                        />
                    </span>
                    <span class="hidden space-x-2 sm:flex">
                        <Restore
                            v-if="tools.restore && hasPermission('service-groups.restore')"
                            :entity="selectedItems"
                            :label="translations?.button?.restore"
                            icon-name="pi pi-replay"
                            type="multi"
                            route="service-groups.bulk.restore"
                            :disabled="!selectedItems || !selectedItems.length"
                            @restore-items="onRestoreSelectedItems"
                        />
                        <DeleteConfirmation
                            v-if="hasPermission('service-groups.delete')"
                            :entity="selectedItems"
                            icon-name="pi pi-trash"
                            type="multi"
                            :route="isDeleted ? 'service-groups.bulk.force' : 'service-groups.bulk.soft'"
                            :disabled="!selectedItems || !selectedItems.length"
                            @delete-items="onDeleteSelectedItems"
                        />
                    </span>
                </div>
            </template>
            <template #end>
                <div class="flex w-full space-x-2">
                    <IconField class="w-full rounded-md shadow-sm sm:w-auto">
                        <InputIcon>
                            <i class="pi pi-search" />
                        </InputIcon>
                        <InputText
                            v-model="filters['global'].value"
                            name="search"
                            class="w-full sm:w-auto"
                            :placeholder="translations?.toolbar.search"
                            size="small"
                        />
                    </IconField>
                    <Button
                        v-if="page.url === '/service-groups' && hasPermission('service-groups.delete')"
                        icon="pi pi-box"
                        size="small"
                        severity="warn"
                        raised
                        variant="text"
                        v-tooltip.bottom="translations?.label.archive"
                        :label="translations?.toolbar.archive"
                        @click="router.visit(route('service-groups.archive'))"
                    />
                </div>
            </template>
        </Toolbar>

        <DataTable
            class="text-[15px]"
            ref="dt"
            v-model:selection="selectedItems"
            v-model:filters="filters"
            :value="items"
            dataKey="id"
            :paginator="pagination"
            :rows="10"
            filterDisplay="menu"
            :globalFilterFields="['name', 'sort_order', 'created_at']"
            sortMode="multiple"
            removable-sort
            paginatorTemplate="FirstPageLink PrevPageLink CurrentPageReport NextPageLink LastPageLink RowsPerPageDropdown"
            :rowsPerPageOptions="[5, 10]"
            currentPageReportTemplate="{first} - {last} / {totalRecords}"
            :loading="loading"
        >
            <template #empty>
                <p class="text-center text-xl font-bold">{{ translations?.table?.empty_text }}</p>
            </template>
            <template #loading>{{ translations?.table?.loading }}</template>

            <Column
                v-if="hasPermission('service-groups.delete')"
                selectionMode="multiple"
                :exportable="false"
                :pt="{
                    root: {
                        class: 'hidden sm:table-cell',
                    },
                    pcRowCheckbox: {
                        root: { class: 'shadow-md' },
                        input: { name: 'selectedItem' },
                    },
                    pcHeaderCheckbox: {
                        root: { class: 'shadow-md' },
                        input: { name: 'allSelected' },
                    },
                }"
            ></Column>

            <Column field="name" :header="translations?.table?.name" :sortable="true">
                <template #body="slotProps">
                    <div class="text-sm font-medium text-wrap text-gray-900 dark:text-white">
                        {{ slotProps.data.name }}
                    </div>
                    <p>
                        <small class="text-xs font-normal text-gray-900 dark:text-gray-300"> ID: {{ slotProps.data.id }} </small>
                    </p>
                    <p class="hidden sm:table-cell">
                        <small class="text-xs font-normal text-gray-900 dark:text-gray-300">
                            {{ formatDate(slotProps.data.created_at) }}
                        </small>
                    </p>
                </template>
            </Column>

            <Column
                field="sort_order"
                :header="translations?.table?.sort_order"
                :sortable="true"
                :pt="{
                    root: {
                        class: 'hidden md:table-cell',
                    },
                }"
            >
                <template #body="slotProps">
                    <span class="text-sm text-gray-900 dark:text-gray-300">
                        {{ slotProps.data.sort_order ?? '-' }}
                    </span>
                </template>
            </Column>

            <Column
                field="created_at"
                :header="translations?.table?.created_at"
                :sortable="true"
                :pt="{
                    root: {
                        class: 'hidden lg:table-cell',
                    },
                }"
            >
                <template #body="slotProps">
                    <span class="text-sm text-gray-900 dark:text-gray-300">
                        {{ formatDate(slotProps.data.created_at) }}
                    </span>
                </template>
            </Column>

            <!-- Мобильная колонка с действиями (видна только на xs) -->
            <Column
                field="actions"
                :header="translations?.table?.actions"
                :pt="{
                    root: {
                        class: 'sm:hidden',
                    },
                }"
            >
                <template #body="slotProps">
                    <div class="mt-1 flex items-center justify-between text-xs font-normal text-gray-900 dark:text-gray-300">
                        <SpeedDial
                            :model="[{ command: () => {} }]"
                            direction="right"
                            :radius="20"
                            class="relative items-center"
                            buttonClass="!max-w-[1.5rem] !max-h-[1.5rem]"
                        >
                            <template #icon>
                                <i class="pi pi-cog"></i>
                            </template>
                            <template #item>
                                <Restore
                                    v-if="tools.restore"
                                    :entity="slotProps.data"
                                    icon-name="pi pi-replay"
                                    route="service-groups.restore"
                                    @restore-item="onRestoreItem"
                                />
                                <FormDrawer
                                    v-if="tools.update && hasPermission('service-groups.edit')"
                                    icon-name="pi pi-pencil"
                                    label=""
                                    :entity="slotProps.data"
                                    @update-group="onLoadItem"
                                    variant="link"
                                />
                                <Show v-if="tools.show" :entity="slotProps.data" icon-name="pi pi-eye" label="" route="" />
                                <DeleteConfirmation
                                    v-if="tools.remove && hasPermission('service-groups.delete')"
                                    :entity="slotProps.data"
                                    icon-name="pi pi-trash"
                                    :route="isDeleted ? 'service-groups.force' : 'service-groups.soft.delete'"
                                    @delete-item="onDeleteItem"
                                />
                            </template>
                        </SpeedDial>
                    </div>
                </template>
            </Column>

            <!-- Десктопная колонка с действиями (скрыта на xs) -->
            <Column
                :exportable="false"
                :header="translations?.table?.actions"
                :pt="{
                    root: {
                        class: 'hidden sm:table-cell',
                    },
                }"
            >
                <template #body="slotProps">
                    <span class="flex flex-row flex-wrap items-start justify-start">
                        <Button
                            v-if="tools.update && hasPermission('service-groups.edit')"
                            variant="link"
                            icon="pi pi-pencil"
                            label=""
                            size="small"
                            @click="router.visit(route('service-groups.edit', slotProps.data.id))"
                            :pt="{
                                icon: {
                                    class: 'mx-1 text-sky-600 hover:text-sky-900 focus:text-sky-900',
                                },
                            }"
                        />
                        <Button
                            v-if="tools.show"
                            variant="link"
                            icon="pi pi-eye"
                            label=""
                            size="small"
                            @click="router.visit(route('service-groups.show', slotProps.data.id))"
                            :pt="{
                                icon: {
                                    class: 'mx-1 text-sky-600 hover:text-sky-900 focus:text-sky-900',
                                },
                            }"
                        />
                        <Restore
                            v-if="tools.restore"
                            :entity="slotProps.data"
                            icon-name="pi pi-replay"
                            route="service-groups.restore"
                            @restore-item="onRestoreItem"
                        />
                        <DeleteConfirmation
                            v-if="tools.remove && hasPermission('service-groups.delete')"
                            :entity="slotProps.data"
                            icon-name="pi pi-trash"
                            :route="isDeleted ? 'service-groups.force' : 'service-groups.soft.delete'"
                            @delete-item="onDeleteItem"
                        />
                    </span>
                </template>
            </Column>
        </DataTable>
    </div>
</template>
