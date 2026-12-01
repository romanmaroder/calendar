<!--
<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import Drawer from 'primevue/drawer';
import Button from 'primevue/button';
import Select from 'primevue/select';
import DatePicker from 'primevue/datepicker';
import InputNumber from 'primevue/inputnumber';
import Message from 'primevue/message';
import { useToast } from 'primevue/usetoast';
import { ClientAvailability } from '@/types/models';

// ИЗМЕНЕНО: axios — отправляем CRUD через него, чтобы Inertia не следовал редиректу
// контроллера и не выполнял переход на страницу Index (именно из-за этого закрывались
// все drawer'ы и рендерился индекс со старыми данными)
import axios from 'axios';

const toast = useToast();

const props = defineProps<{
    visible: boolean;
    clientId: number | string;
    availability?: ClientAvailability | null;
}>();

const emit = defineEmits<{
    'update:visible': [value: boolean];
    saved: [ClientAvailability[]];
}>();

const isEdit = ref(false);

const daysOfWeek = [
    { value: 1, label: 'Понедельник' },
    { value: 2, label: 'Вторник' },
    { value: 3, label: 'Среда' },
    { value: 4, label: 'Четверг' },
    { value: 5, label: 'Пятница' },
    { value: 6, label: 'Суббота' },
    { value: 7, label: 'Воскресенье' },
];

const form = useForm({
    client_id: props.clientId,
    day_of_week: 1,
    booking_lead_weeks: 2,
    start_time: '09:00',
    end_time: null as string | null,
});

// -&#45;&#45; Конвертеры времени -&#45;&#45;
function timeStringToDate(time: string | null): Date | null {
    if (!time) return null;
    const [h, m] = time.split(':').map(Number);
    const d = new Date();
    d.setHours(h, m, 0, 0);
    return d;
}

function dateToTimeString(d: Date | null): string | null {
    if (!d) return null;
    const h = String(d.getHours()).padStart(2, '0');
    const m = String(d.getMinutes()).padStart(2, '0');
    return `${h}:${m}`;
}

const startTime = computed({
    get: () => timeStringToDate(form.start_time),
    set: (val: Date | null) => {
        form.start_time = dateToTimeString(val);
    },
});

const endTime = computed({
    get: () => timeStringToDate(form.end_time),
    set: (val: Date | null) => {
        form.end_time = dateToTimeString(val);
    },
});

// -&#45;&#45; Сброс формы при открытии -&#45;&#45;
watch(
    () => props.visible,
    (val) => {
        if (!val) return;

        if (props.availability) {
            isEdit.value = true;
            form.defaults({
                client_id: props.clientId,
                day_of_week: props.availability.day_of_week,
                booking_lead_weeks: props.availability.booking_lead_weeks,
                start_time: props.availability.start_time,
                end_time: props.availability.end_time,
            });
        } else {
            isEdit.value = false;
            form.defaults({
                client_id: props.clientId,
                day_of_week: 1,
                booking_lead_weeks: 2,
                start_time: '09:00',
                end_time: null,
            });
        }

        form.reset();
    },
);

function close() {
    emit('update:visible', false);
}

/*function submit() {
    const url = isEdit.value ? route('client-availabilities.update', props.availability!.id) : route('client-availabilities.store');

    const method = isEdit.value ? 'put' : 'post';
    const toastDetail = isEdit.value ? 'update' : 'add';

    form.submit(method, url, {
        preserveScroll: true,
        onSuccess: () => {
            toast.add({ severity: 'info', summary: 'Confirmed', detail: toastDetail, life: 3000 });
            //emit('saved');
            close();
        },
    });
}*/

// ИЗМЕНЕНО: submit полностью переведён на axios.
// form.processing от Inertia нам недоступен вне его запросов — используем свой loading ref.
const loading = ref(false);

function submit() {
    const url = isEdit.value ? route('client-availabilities.update', props.availability!.id) : route('client-availabilities.store');
    const method = isEdit.value ? 'put' : 'post';
    const toastDetail = isEdit.value ? 'update' : 'add';

    loading.value = true;
    form.clearErrors();

    // ИЗМЕНЕНО: axios вместо form.submit — редирект контроллера больше не вызывает
    // переход Inertia на другую страницу, drawer'ы не закрываются
    axios({
        method,
        url,
        data: form.data(),
    })
        .then(async (response) => {
            close();
            toast.add({ severity: 'info', summary: 'Confirmed', detail: toastDetail, life: 3000 });
            // ИЗМЕНЕНО: сразу после сохранения подтягиваем актуальный список расписания
            // и отдаём его наверх — к моменту закрытия CRUD-drawer данные уже обновлены
            const list: ClientAvailability[] = response.data?.data ?? [];
            emit('saved', list);
        })
        .catch((error) => {
            if (error.response?.status === 422) {
                // ИЗМЕНЕНО: ошибки валидации показываем в форме, как раньше делал Inertia
                form.setError(error.response.data?.errors ?? {});
                return;
            }
            console.error(error);
            toast.add({ severity: 'error', summary: 'Error', detail: 'Не удалось сохранить запись', life: 3000 });
        })
        .finally(() => {
            loading.value = false;
        });
}

</script>

<template>
    <Drawer :visible="visible" @update:visible="emit('update:visible', $event)" :modal="true" position="full" class="!w-full">
        <template #header>
            <h3 class="text-lg font-bold text-gray-800 dark:text-white">
                {{ isEdit ? 'Редактировать расписание' : 'Новое расписание' }}
            </h3>
        </template>

        <div class="max-w-2xl space-y-5 p-4">
            <Message v-if="form.errors.client_id" severity="error" size="small">
                {{ form.errors.client_id }}
            </Message>
            <div class="flex flex-col gap-1">
                <label class="text-sm font-medium text-gray-700">День недели</label>
                <Select
                    v-model="form.day_of_week"
                    :options="daysOfWeek"
                    optionValue="value"
                    optionLabel="label"
                    placeholder="Выберите день"
                    class="w-full"
                    size="small"
                    :invalid="!!form.errors.day_of_week"
                />
                <Message v-if="form.errors.day_of_week" severity="error" size="small" variant="simple">
                    {{ form.errors.day_of_week }}
                </Message>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-gray-700">Начало</label>
                    <DatePicker v-model="startTime" fluid timeOnly id="start_time"
                                :invalid="!!form.errors.start_time" size="small"/>
                    <Message v-if="form.errors.start_time" severity="error" size="small" variant="simple">
                        {{ form.errors.start_time }}
                    </Message>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-gray-700">Окончание</label>
                    <DatePicker v-model="endTime" fluid timeOnly id="end_time" :invalid="!!form.errors.end_time"
                                size="small" />
                    <p class="text-xs text-gray-500">Необязательно</p>
                </div>
            </div>

            <div class="flex flex-col gap-1">
                <label class="text-sm font-medium text-gray-700">Запись за (недель)</label>
                <InputNumber
                    v-model="form.booking_lead_weeks"
                    :min="0"
                    :max="52"
                    :useGrouping="false"
                    class="w-full"
                    size="small"
                    :invalid="!!form.errors.booking_lead_weeks"
                />
                <Message v-if="form.errors.booking_lead_weeks" severity="error" size="small" variant="simple">
                    {{ form.errors.booking_lead_weeks }}
                </Message>
                <p class="text-xs text-gray-500">На сколько недель вперёд доступна запись.</p>
            </div>
        </div>

        <template #footer>
            <div class="flex justify-end gap-3">
                <Button size="small" label="Отмена" severity="secondary" variant="text" @click="close" />
                <Button size="small" :label="isEdit ? 'Сохранить' : 'Создать'" icon="pi pi-check"
                        :loading="form.processing"
                         @click.prevent="submit" />
            </div>
        </template>
    </Drawer>
</template>
-->
<!-- Drawer формы расписания клиента (доступности): создание и редактирование.
     Отправка через axios, чтобы редирект контроллера не уводил Inertia на Index. -->
<script setup lang="ts">
import type { ClientAvailability } from '@/types/models';
import axios from 'axios';
import Button from 'primevue/button';
import DatePicker from 'primevue/datepicker';
import Drawer from 'primevue/drawer';
import InputNumber from 'primevue/inputnumber';
import Message from 'primevue/message';
import Select from 'primevue/select';
import { useToast } from 'primevue/usetoast';
import { route } from 'ziggy-js';
import { computed, ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

const toast = useToast();

const props = defineProps<{
    visible: boolean;
    clientId: number | string;
    availability?: ClientAvailability | null;
}>();

// FIX: payload события стал необязательным — см. комментарий в submit
const emit = defineEmits<{
    'update:visible': [value: boolean];
    saved: [list?: ClientAvailability[]];
}>();

// FIX: было ref(false), синхронизируемое в watch, — вывод из пропа
// через computed надёжнее и короче, состояние не может разъехаться
const isEdit = computed(() => !!props.availability);

const daysOfWeek = [
    { value: 1, label: 'Понедельник' },
    { value: 2, label: 'Вторник' },
    { value: 3, label: 'Среда' },
    { value: 4, label: 'Четверг' },
    { value: 5, label: 'Пятница' },
    { value: 6, label: 'Суббота' },
    { value: 7, label: 'Воскресенье' },
];

const form = useForm({
    client_id: props.clientId,
    day_of_week: 1,
    booking_lead_weeks: 2,
    start_time: '09:00' as string | null,
    end_time: null as string | null,
});

// FIX: дефолты собирались в двух ветках watch почти дословно —
// вынесены в одну функцию
function applyDefaults(source: ClientAvailability | null) {
    form.defaults({
        client_id: props.clientId,
        day_of_week: source?.day_of_week ?? 1,
        booking_lead_weeks: source?.booking_lead_weeks ?? 2,
        start_time: source?.start_time ?? '09:00',
        end_time: source?.end_time ?? null,
    });
    form.reset();
}

// Сброс формы при каждом открытии drawer
watch(
    () => props.visible,
    (val) => {
        if (val) {
            applyDefaults(props.availability ?? null);
        }
    },
);

// --- Конвертеры времени: строка «HH:MM» <-> Date для DatePicker ---
function timeStringToDate(time: string | null): Date | null {
    if (!time) return null;
    const [h, m] = time.split(':').map(Number);
    const d = new Date();
    d.setHours(h, m, 0, 0);
    return d;
}

function dateToTimeString(d: Date | null): string | null {
    if (!d) return null;
    const h = String(d.getHours()).padStart(2, '0');
    const m = String(d.getMinutes()).padStart(2, '0');
    return `${h}:${m}`;
}

const startTime = computed({
    get: () => timeStringToDate(form.start_time),
    set: (val: Date | null) => {
        form.start_time = dateToTimeString(val);
    },
});

const endTime = computed({
    get: () => timeStringToDate(form.end_time),
    set: (val: Date | null) => {
        form.end_time = dateToTimeString(val);
    },
});

function close() {
    emit('update:visible', false);
}

// form.processing от Inertia недоступен для axios-запросов — свой флаг
const loading = ref(false);

function submit() {
    const url = isEdit.value ? route('client-availabilities.update', props.availability!.id) : route('client-availabilities.store');
    const method = isEdit.value ? 'put' : 'post';

    loading.value = true;
    form.clearErrors();

    axios({
        method,
        url,
        data: form.data(),
    })
        .then((response) => {
            close();
            toast.add({ severity: 'info', summary: 'Confirmed', detail: isEdit.value ? 'update' : 'add', life: 3000 });

            // FIX: раньше emit('saved', response.data?.data ?? []) при любом ответе
            // отдавал пустой массив, если контроллер не вернул список (например,
            // на update он может вернуть одну модель) — таблица обнулялась бы.
            // Теперь список передаётся только если он реально пришёл;
            // иначе родитель сам подтянет данные через refresh
            const list = response.data?.data;
            emit('saved', Array.isArray(list) && list.length ? list : undefined);
        })
        .catch((error) => {
            if (error.response?.status === 422) {
                // Ошибки валидации показываем в форме, как раньше делал Inertia
                form.setError(error.response.data?.errors ?? {});
                return;
            }
            console.error(error);
            toast.add({ severity: 'error', summary: 'Error', detail: 'Не удалось сохранить запись', life: 3000 });
        })
        .finally(() => {
            loading.value = false;
        });
}
</script>

<template>
    <Drawer :visible="visible" :modal="true" position="full" class="!w-full" @update:visible="emit('update:visible', $event)">
        <template #header>
            <h3 class="text-lg font-bold text-gray-800 dark:text-white">
                {{ isEdit ? 'Редактировать расписание' : 'Новое расписание' }}
            </h3>
        </template>

        <div class="max-w-2xl space-y-5 p-4">
            <Message v-if="form.errors.client_id" severity="error" size="small">
                {{ form.errors.client_id }}
            </Message>
            <div class="flex flex-col gap-1">
                <label class="text-sm font-medium text-gray-700">День недели</label>
                <Select
                    v-model="form.day_of_week"
                    :options="daysOfWeek"
                    optionValue="value"
                    optionLabel="label"
                    placeholder="Выберите день"
                    class="w-full"
                    size="small"
                    :invalid="!!form.errors.day_of_week"
                />
                <Message v-if="form.errors.day_of_week" severity="error" size="small" variant="simple">
                    {{ form.errors.day_of_week }}
                </Message>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="flex flex-col gap-1">
                    <label for="start_time" class="text-sm font-medium text-gray-700">Начало</label>
                    <DatePicker id="start_time" v-model="startTime" fluid timeOnly :invalid="!!form.errors.start_time" size="small" />
                    <Message v-if="form.errors.start_time" severity="error" size="small" variant="simple">
                        {{ form.errors.start_time }}
                    </Message>
                </div>

                <div class="flex flex-col gap-1">
                    <label for="end_time" class="text-sm font-medium text-gray-700">Окончание</label>
                    <DatePicker id="end_time" v-model="endTime" fluid timeOnly :invalid="!!form.errors.end_time" size="small" />
                    <p class="text-xs text-gray-500">Необязательно</p>
                </div>
            </div>

            <div class="flex flex-col gap-1">
                <label class="text-sm font-medium text-gray-700">Запись за (недель)</label>
                <InputNumber
                    v-model="form.booking_lead_weeks"
                    :min="0"
                    :max="52"
                    :useGrouping="false"
                    class="w-full"
                    size="small"
                    :invalid="!!form.errors.booking_lead_weeks"
                />
                <Message v-if="form.errors.booking_lead_weeks" severity="error" size="small" variant="simple">
                    {{ form.errors.booking_lead_weeks }}
                </Message>
                <p class="text-xs text-gray-500">На сколько недель вперёд доступна запись.</p>
            </div>
        </div>

        <template #footer>
            <div class="flex justify-end gap-3">
                <Button size="small" label="Отмена" severity="secondary" variant="text" @click="close" />
                <Button size="small" :label="isEdit ? 'Сохранить' : 'Создать'" icon="pi pi-check" :loading="loading" @click.prevent="submit" />
            </div>
        </template>
    </Drawer>
</template>
