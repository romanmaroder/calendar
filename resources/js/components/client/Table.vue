<script setup lang="ts">
import FormDrawer from '@/components/client/FormDrawer.vue';
import Show from '@/components/client/Show.vue';
import DeleteConfirmation from '@/components/common/DeleteConfirmation.vue';
import PerPageSelect from '@/components/common/pagination/PerPageSelect.vue';
import Restore from '@/components/common/Restore.vue';
import { getFullname } from '@/composables/useFullname';
import { getInitials } from '@/composables/useInitials';
import { usePhoneLink } from '@/composables/utils/phone/usePhoneLink';
import { useServerPagination } from '@/composables/utils/pagination/useServerPagination';
import { useScreenSize } from '@/composables/useScreenSize';
import { workingWithTableItems } from '@/composables/workingWithTableItems';
import { Client, SharedData } from '@/types';
import { Paginator } from '@/types/pagination';
import { TableTools } from '@/types/tools';
import { ClientTranslations } from '@/types/translations';
import { router, usePage } from '@inertiajs/vue3';
import { computed, ComputedRef, inject, ref, watch } from 'vue';
import { route } from 'ziggy-js';

interface Props {
    entities: Paginator<Client>;
    tools?: TableTools;
}

const props = withDefaults(defineProps<Props>(), {
    tools: () => ({
        create: false,
        update: false,
        restore: false,
        remove: false,
        show: false,
    }),
}); //TODO ПЕРЕВОД

// --- Контекст страницы ---------------------------------------------------

const page = usePage<SharedData>();
const translations = inject<ComputedRef<ClientTranslations>>('translations');

/** Текущий путь без query: отличаем /clients от /clients/archive */
const basePath = computed(() => page.url.split('?')[0]);
const isClientsPage = computed(() => basePath.value === '/clients');

/** Общее число записей из мета пагинатора — для totalRecords и «Все» */
const totalRecords = computed(() => props.entities.meta.total);

const hasPermission = (permission: string) => {
    const userPermissions = page.props.auth?.user?.permissions ?? [];
    return userPermissions.includes(permission);
};

// --- Размер экрана --------------------------------------------------------

// Реактивные флаги брейкпоинтов из общего композабла (Tailwind: sm: 640px)
const { isLargeScreen } = useScreenSize();

// --- Данные таблицы --------------------------------------------------------

const items = ref<Client[]>([]);
const selectedItems = ref<Client[]>([]);

// Единственная точка синхронизации данных: любые изменения пропов
// (страница, поиск, сортировка, create/update/delete/restore через only: ['clients'])
// прилетают сюда — локального состояния страниц нет
watch(
    () => props.entities,
    (newVal) => {
        items.value = newVal.data;
    },
    { immediate: true },
);

// Вся механика пагинации и поиска — одной строкой
const { search, rows, first, sortField, sortOrder, changePerPage, perPageChoice, onPage, onSort } = useServerPagination({ pageProp: 'clients' });

const resetSearch = () => {
    search.value = '';
};

// Защита от пустого массива: every() на [] вернул бы true
// и переключил bulk-удаление на необратимый force-маршрут
const isDeleted = computed(() => items.value.length > 0 && items.value.every((item: Client) => !!item.deleted_at));

const { useRows } = workingWithTableItems();

// Удаление/восстановление одной строки (из SpeedDial или колонки действий)
const onRowRemoved = (row: Client) => {
    useRows(items, [row]);
};

// Массовое удаление/восстановление выделенных строк
const onSelectedRowsRemoved = () => {
    if (selectedItems.value.length) {
        useRows(items, selectedItems.value);
    }
};

// --- Хелперы отображения ---------------------------------------------------

const formatCurrency = (value: number | null) => {
    return value?.toLocaleString('ru-RU', { style: 'currency', currency: 'RUB' });
};

const { getPhone } = usePhoneLink();

const getStatusLabel = (status: boolean) => {
    return status ? 'success' : 'warn';
};

/** Тень для аватарок — общая для Avatar и Image */
const avatarShadowClass = 'shadow-[0_3px_1px_-2px_rgba(0,_0,_0,_0.2),_0_2px_2px_0_rgba(0,_0,_0,_0.14),_0_1px_5px_0_rgba(0,_0,_0,_0.12)]';

/** Класс колонки, скрытой до указанного брейкпоинта Tailwind */
const columnBreakpoint = (breakpoint: string) => ({
    root: {
        class: `hidden ${breakpoint}:table-cell`,
    },
});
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
                    <span>
                        <!-- Мобильная версия: drawer-форма -->
                        <form-drawer
                            v-if="tools.create && !isLargeScreen && hasPermission('clients.create')"
                            icon-name="pi pi-user-plus"
                            raised
                            :label="translations?.button?.create"
                            title="New client"
                        />
                        <!-- Десктопная версия: обычная кнопка -->
                        <Button
                            v-if="tools.create && isLargeScreen && hasPermission('clients.create')"
                            icon="pi pi-user-plus"
                            :label="translations?.button?.create"
                            raised
                            size="small"
                            class="mx-2"
                            @click="router.visit(route('clients.create'))"
                        />
                    </span>
                    <span class="hidden space-x-2 sm:flex">
                        <restore
                            v-if="tools.restore && hasPermission('clients.restore')"
                            :entity="selectedItems"
                            :label="translations?.button?.restore"
                            icon-name="pi pi-replay"
                            type="multi"
                            route="clients.bulk.restore"
                            :disabled="!selectedItems.length"
                            @restore-items="onSelectedRowsRemoved"
                        />
                        <delete-confirmation
                            v-if="hasPermission('clients.delete')"
                            :entity="selectedItems"
                            icon-name="pi pi-trash"
                            type="multi"
                            :route="isDeleted ? 'clients.bulk.force' : 'clients.bulk.soft'"
                            :disabled="!selectedItems.length"
                            @delete-items="onSelectedRowsRemoved"
                        />
                    </span>
                </div>
            </template>
            <template #end>
                <div class="flex w-full space-x-2">
                    <!-- Поиск серверный: модель в search, запрос уходит через reload с дебаунсом -->
                    <InputGroup class="w-full shadow-sm sm:w-auto">
                        <IconField class="w-full">
                            <InputIcon>
                                <i class="pi pi-search" />
                            </InputIcon>
                            <InputText
                                v-model="search"
                                :name="translations?.toolbar.search"
                                class="w-full sm:w-auto"
                                :placeholder="translations?.toolbar.search"
                                size="small"
                            />
                        </IconField>
                        <Button
                            v-if="search"
                            icon="pi pi-times"
                            severity="secondary"
                            variant="outlined"
                            size="small"
                            :aria-label="translations?.toolbar.reset ?? 'Сброс'"
                            @click="resetSearch"
                        />
                    </InputGroup>

                    <Button
                        v-if="isClientsPage && hasPermission('clients.delete')"
                        icon="pi pi-box"
                        size="small"
                        severity="warn"
                        raised
                        variant="text"
                        v-tooltip.bottom="translations?.label.archive"
                        :label="translations?.toolbar.archive"
                        @click="router.visit(route('clients.archive'))"
                    />
                </div>
            </template>
        </Toolbar>

        <DataTable
            class="text-[15px]"
            v-model:selection="selectedItems"
            :value="items"
            dataKey="id"
            lazy
            :totalRecords="totalRecords"
            :paginator="true"
            :rows="rows"
            :first="first"
            sortMode="single"
            :sort-field="sortField"
            :sort-order="sortOrder"
            removable-sort
            @page="onPage"
            @sort="onSort"
            paginatorTemplate="FirstPageLink PrevPageLink CurrentPageLink CurrentPageReport NextPageLink LastPageLink"
            :rowsPerPageOptions="[1, 2, 5, 10, 20, 50]"
            currentPageReportTemplate="{first} - {last} / {totalRecords}"
            :pt="{
                pcPaginator: {
                    contentend: '!ms-0',
                },
            }"
        >
            <!-- Свой дропдаун размера страницы: встанет слева от кнопок пагинатора -->
            <template #paginatorend>
                <PerPageSelect
                    :model-value="perPageChoice"
                    :aria-label="translations?.toolbar.per_page ?? 'Строк на странице'"
                    @update:model-value="(value) => changePerPage(value, totalRecords)"
                />
            </template>
            <template #empty>
                <p class="text-center text-xl font-bold">{{ translations?.table?.empty_text }}</p>
            </template>
            <template #loading>{{ translations?.table?.loading }}</template>

            <Column
                v-if="hasPermission('clients.delete')"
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
            />

            <Column field="avatar" :header="translations?.table.avatar" :pt="columnBreakpoint('lg')">
                <template #body="slotProps">
                    <Avatar
                        v-if="!slotProps.data.avatar_url"
                        size="large"
                        :class="avatarShadowClass"
                        :label="getInitials(getFullname({ name: slotProps.data.name, surname: slotProps.data.surname }))"
                    />
                    <Image
                        v-else
                        :src="slotProps.data.avatar_url"
                        :alt="slotProps.data.avatar_url"
                        preview
                        :pt="{
                            image: {
                                class: `max-w-[48px] max-h-[48px] rounded-md ${avatarShadowClass}`,
                            },
                        }"
                    />
                </template>
            </Column>

            <Column field="name" :header="translations?.table?.name" :sortable="true">
                <template #body="slotProps">
                    <div class="text-sm font-medium text-wrap text-gray-900 dark:text-white">
                        {{
                            getFullname({
                                name: slotProps.data.name,
                                middlename: slotProps.data.middleName,
                                surname: slotProps.data.surname,
                            })
                        }}
                    </div>
                    <p>
                        <small class="text-xs font-normal text-gray-900 dark:text-gray-300">ID: {{ slotProps.data.id }}</small>
                    </p>
                    <p class="hidden sm:table-cell">
                        <small class="text-xs font-normal text-gray-900 dark:text-gray-300">{{ slotProps.data.created_at }}</small>
                    </p>
                </template>
            </Column>

            <!-- На узких экранах заменяет пару phone/email и колонку действий одним блоком -->
            <Column field="phone" :header="translations?.table.info" :sortable="true" :pt="{ root: { class: 'sm:hidden' } }">
                <template #body="slotProps">
                    <div class="text-sm font-medium text-wrap text-gray-900 dark:text-white">
                        <Button class="!px-0" as="a" variant="link" :label="slotProps.data.phone" :href="'tel:' + getPhone(slotProps.data.phone)" />
                    </div>
                    <small class="text-xs font-normal text-gray-900 dark:text-gray-300">{{ slotProps.data.email }}</small>
                    <p class="sm:hidden">
                        <small class="text-xs font-normal text-gray-900 dark:text-gray-300">{{ slotProps.data.created_at }}</small>
                    </p>
                    <div class="mt-3 flex items-center justify-between text-xs font-normal text-gray-900 dark:text-gray-300">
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
                                <restore
                                    v-if="tools.restore"
                                    :entity="slotProps.data"
                                    icon-name="pi pi-replay"
                                    route="clients.restore"
                                    @restore-item="onRowRemoved"
                                />
                                <form-drawer
                                    v-if="tools.update && hasPermission('clients.edit')"
                                    icon-name="pi pi-user-edit"
                                    label=""
                                    :entity="slotProps.data"
                                    variant="link"
                                />
                                <show :entity="slotProps.data" :key="slotProps.data.id" icon-name="pi pi-user" label="" variant="link" />
                                <delete-confirmation
                                    v-if="tools.remove && hasPermission('clients.delete')"
                                    :entity="slotProps.data"
                                    icon-name="pi pi-user-minus"
                                    :route="isDeleted ? 'clients.force' : 'clients.soft.delete'"
                                    @delete-item="onRowRemoved"
                                />
                            </template>
                        </SpeedDial>
                    </div>
                </template>
            </Column>

            <Column field="phone" :header="translations?.table?.phone_email" :sortable="true" :pt="columnBreakpoint('sm')">
                <template #body="slotProps">
                    <Button class="!px-0" as="a" variant="link" :label="slotProps.data.phone" :href="'tel:' + getPhone(slotProps.data.phone)" />
                    <p class="2xl:hidden">
                        <small class="text-xs font-normal text-gray-900 dark:text-gray-300">{{ slotProps.data.email }}</small>
                    </p>
                </template>
            </Column>

            <Column field="discount" :header="translations?.table?.discount" :sortable="true" :pt="columnBreakpoint('lg')" />
            <Column field="total" :header="translations?.table?.total" :pt="columnBreakpoint('lg')">
                <template #body="slotProps">
                    {{ formatCurrency(slotProps.data.total) }}
                </template>
            </Column>
            <Column field="email" :header="translations?.table?.email" :sortable="true" :pt="columnBreakpoint('2xl')" />
            <Column field="blacklist" :header="translations?.table?.blacklist" :pt="columnBreakpoint('xl')">
                <template #body="slotProps">
                    <Tag :value="slotProps.data.blacklist" :severity="getStatusLabel(slotProps.data.blacklist)" />
                </template>
            </Column>
            <Column field="prepayment" :header="translations?.table?.prepayment" :sortable="true" :pt="columnBreakpoint('xl')">
                <template #body="slotProps">
                    <Tag :value="slotProps.data.prepayment" :severity="getStatusLabel(slotProps.data.prepayment)" />
                </template>
            </Column>
            <Column
                field="comment"
                :header="translations?.table?.comment"
                :pt="{
                    root: {
                        class: 'hidden lg:table-cell max-w-[250px] lg:truncate',
                    },
                }"
            />
            <Column field="source" :header="translations?.table?.source" :pt="columnBreakpoint('2xl')" />

            <Column :exportable="false" :header="translations?.table?.actions" :pt="columnBreakpoint('sm')">
                <template #body="slotProps">
                    <span class="flex flex-row flex-wrap items-start justify-start">
                        <Button
                            v-if="tools.update && hasPermission('clients.edit')"
                            variant="link"
                            icon="pi pi-user-edit"
                            label=""
                            size="small"
                            @click="router.visit(route('clients.edit', slotProps.data))"
                            :pt="{
                                icon: {
                                    class: 'mx-1 text-sky-600 hover:text-sky-900 focus:text-sky-900',
                                },
                            }"
                        />
                        <Button
                            variant="link"
                            icon="pi pi-user"
                            label=""
                            size="small"
                            @click="router.visit(route('clients.show', slotProps.data))"
                            :pt="{
                                icon: {
                                    class: 'mx-1 text-sky-600 hover:text-sky-900 focus:text-sky-900',
                                },
                            }"
                        />
                        <restore
                            v-if="tools.restore"
                            :entity="slotProps.data"
                            icon-name="pi pi-replay"
                            route="clients.restore"
                            @restore-item="onRowRemoved"
                        />
                        <delete-confirmation
                            v-if="tools.remove && hasPermission('clients.delete')"
                            :entity="slotProps.data"
                            icon-name="pi pi-user-minus"
                            :route="isDeleted ? 'clients.force' : 'clients.soft.delete'"
                            @delete-item="onRowRemoved"
                        />
                    </span>
                </template>
            </Column>
        </DataTable>
    </div>
</template>
