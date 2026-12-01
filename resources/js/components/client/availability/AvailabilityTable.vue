<!-- Расписание клиента (доступность): таблица с выбором, массовое
     и одиночное удаление с подтверждением, CRUD через AvailabilityFormDrawer.
     Данные хранятся в локальной копии и после CRUD подтягиваются с сервера. -->
<script setup lang="ts">
import AvailabilityFormDrawer from '@/components/client/availability/AvailabilityFormDrawer.vue';
import type { ClientAvailability } from '@/types/models';
import axios from 'axios';
import Button from 'primevue/button';
import Column from 'primevue/column';
import ConfirmPopup from 'primevue/confirmpopup';
import DataTable from 'primevue/datatable';
import Toolbar from 'primevue/toolbar';
import { useConfirm } from 'primevue/useconfirm';
import { useToast } from 'primevue/usetoast';
import { ref, watch } from 'vue';
import { route } from 'ziggy-js';

const toast = useToast();
const confirm = useConfirm();

const props = defineProps<{
    availabilities: ClientAvailability[];
    clientId: number | string;
}>();

// Событие saved несёт актуальный список расписания — родитель может
// сразу обновить свои данные, не дожидаясь отдельного запроса
const emit = defineEmits<{
    saved: [ClientAvailability[]];
}>();

const formDrawerVisible = ref(false);
const editingAvailability = ref<ClientAvailability | null>(null);
// FIX: была ref() без типа и без начального значения — тип выводился как any[]
const selectedIds = ref<ClientAvailability[]>([]);

// FIX: [...(props.availabilities ?? [])] — защита от undefined у обязательного
// на вид пропа (родитель может передать его позже)
const localAvailabilities = ref<ClientAvailability[]>([...(props.availabilities ?? [])]);

function openCreate() {
    editingAvailability.value = null;
    formDrawerVisible.value = true;
}

function openEdit(avail: ClientAvailability) {
    editingAvailability.value = avail;
    formDrawerVisible.value = true;
}


const refreshing = ref(false);
// Если родитель обновил проп (например, на странице Edit) — синхронизируемся,
// но только пока не идёт собственное обновление, чтобы не затирать свежие данные
watch(
    () => props.availabilities,
    (val) => {
        if (!refreshing.value) {
            localAvailabilities.value = [...(val ?? [])];
        }
    },
);

// Получение актуального расписания клиента с сервера.
// Маршрут ведёт на ClientController::getAvailabilitiesForClient —
// если в routes имя другое, поправьте на фактическое
async function refresh(): Promise<ClientAvailability[]> {
    refreshing.value = true;
    try {
        const response = await axios.get(route('clients.availabilities', props.clientId));
        const list: ClientAvailability[] = response.data?.data ?? [];
        localAvailabilities.value = list;
        emit('saved', list);
        return list;
    } catch (error) {
        console.error(error);
        return localAvailabilities.value;
    } finally {
        refreshing.value = false;
    }
}

// FIX: конфигурация confirm.require дублировалась в двух функциях
// (message, icon, rejectProps, acceptProps) — вынесена в помощника.
// Отличается только текст и действие подтверждения
function askDelete(event: Event, onAccept: () => void) {
    confirm.require({
        target: event.currentTarget as HTMLElement,
        message: 'Do you want to delete this record?',
        icon: 'pi pi-info-circle',
        rejectProps: {
            label: 'Cancel',
            severity: 'secondary',
            outlined: true,
        },
        acceptProps: {
            label: 'Delete',
            severity: 'danger',
        },
        accept: onAccept,
        // FIX: reject-обработчик с error-тостом «You have rejected» убран —
        // отмена удаления не ошибка, и она не должна жаловаться пользователю
    });
}

// FIX: axios.delete вместо router.delete — без редиректа на Index;
// CSRF-токен axios подставляет автоматически (X-XSRF-TOKEN из cookie Laravel).
// FIX: тип события заменён на Event + каст внутри askDelete —
// пересечение Event & { currentTarget: HTMLElement } больше не нужно
function destroyAvail(avail: ClientAvailability, event: Event) {
    askDelete(event, () => {
        axios
            .delete(route('client-availabilities.destroy', avail.id))
            .then(async () => {
                await refresh();
                toast.add({ severity: 'info', summary: 'Confirmed', detail: 'Record deleted', life: 3000 });
            })
            .catch((error) => {
                console.error(error);
                toast.add({ severity: 'error', summary: 'Error', detail: 'Не удалось удалить запись', life: 3000 });
            });
    });
}

function bulkDelete(event: Event) {
    askDelete(event, () => {
        const ids = selectedIds.value.map((item) => item.id);
        if (ids.length === 0) return;

        axios
            .delete(route('client-availabilities.bulk-destroy'), {
                params: { ids },
            })
            .then(async () => {
                selectedIds.value = [];
                await refresh();
                toast.add({ severity: 'info', summary: 'Confirmed', detail: 'Record deleted', life: 3000 });
            })
            .catch((error) => {
                console.error(error);
                toast.add({ severity: 'error', summary: 'Error', detail: 'Не удалось удалить записи', life: 3000 });
            });
    });
}

// Событие saved от CRUD-drawer: если список пришёл в payload — фиксируем его,
// иначе подтягиваем с сервера. Drawer с таблицей не закрывается —
// пользователь сразу видит актуальные записи
async function onSaved(list?: ClientAvailability[]) {
    if (Array.isArray(list)) {
        localAvailabilities.value = list;
        return;
    }
    await refresh();
}
</script>

<template>
    <div class="grid auto-cols-fr">
        <Toolbar class="mb-2">
            <template #start>
                <ConfirmPopup></ConfirmPopup>
                <Button
                    label="Удалить все"
                    icon="pi pi-trash"
                    severity="danger"
                    variant="outlined"
                    size="small"
                    :disabled="!selectedIds.length"
                    @click="bulkDelete($event)"
                />
            </template>
            <template #end>
                <Button label="Добавить" icon="pi pi-plus" size="small" @click="openCreate" />
            </template>
        </Toolbar>

        <DataTable
            :value="localAvailabilities"
            v-model:selection="selectedIds"
            dataKey="id"
            stripedRows
            class="rounded-xl text-[15px]"
            :loading="refreshing"
        >
            <template #empty>
                <p class="text-center font-medium">Расписание не задано</p>
            </template>

            <Column selectionMode="multiple" headerStyle="width: 3rem" style="width: 3rem"></Column>

            <Column field="day_name" header="День">
                <template #body="{ data }">
                    <div class="text-sm font-medium text-wrap text-gray-900 dark:text-white">
                        {{ data?.day_name }}
                    </div>
                    <p class="sm:hidden">
                        <small class="text-xs font-normal text-gray-900 dark:text-gray-300">
                            {{ data?.start_time + '-' + data?.end_time }}
                        </small>
                    </p>
                </template>
            </Column>
            <Column
                header="Время"
                :pt="{
                    root: {
                        class: 'hidden sm:table-cell',
                    },
                }"
            >
                <template #body="{ data }">
                    {{ data?.start_time }}
                    <span v-if="data?.end_time"> — {{ data?.end_time }}</span>
                </template>
            </Column>
            <Column field="booking_lead_weeks" header="Недели" />
            <Column header="Действия" class="text-right">
                <template #body="{ data }">
                    <div class="flex justify-end gap-2">
                        <Button icon="pi pi-pencil" severity="info" variant="text" size="small" rounded @click="openEdit(data)" />
                        <Button icon="pi pi-trash" severity="danger" variant="text" size="small" rounded @click="destroyAvail(data, $event)" />
                    </div>
                </template>
            </Column>
        </DataTable>

        <AvailabilityFormDrawer v-model:visible="formDrawerVisible" :client-id="clientId" :availability="editingAvailability" @saved="onSaved" />
    </div>
</template>
