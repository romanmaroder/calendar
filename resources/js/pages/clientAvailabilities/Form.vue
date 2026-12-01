<!-- resources/js/Pages/ClientAvailabilities/Form.vue -->
<!-- Inertia-форма расписания: создание и редактирование на одной странице.
     Отправка через Inertia-роуты web-контроллера. -->
<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { computed } from 'vue';
import { ClientAvailabilitiesFormProps } from '@/types';

const props = defineProps<ClientAvailabilitiesFormProps>(); //TODO ПЕРЕВОД

// FIX: было Boolean(props.availability) — значение фиксировалось один раз
// при монтировании и не реагировало на обновление пропа
const isEdit = computed(() => Boolean(props.availability));

// NOTE: этот же список продублирован в AvailabilityFormDrawer —
// при переходе на переводы вынести в @/types/translations или константу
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
    client_id: props.availability?.client_id ?? props.clientId,
    day_of_week: props.availability?.day_of_week ?? 1,
    booking_lead_weeks: props.availability?.booking_lead_weeks ?? 2,
    start_time: props.availability?.start_time ?? '09:00',
    end_time: props.availability?.end_time ?? null,
});

// FIX: isEdit использовался без .value внутри функции
function submit(): void {
    if (props.availability) {
        form.put(route('client-availabilities.update', props.availability.id));
    } else {
        form.post(route('client-availabilities.store'));
    }
}

const backUrl = computed(() => route('client-availabilities.index', { client_id: props.clientId }));
</script>

<template>
    <AdminLayout>
        <div class="mb-6 flex items-center gap-4">
            <Link :href="backUrl" class="text-gray-500 hover:text-gray-700">
                ← Назад
            </Link>
            <h2 class="text-2xl font-bold text-gray-800">
                {{ isEdit ? 'Редактировать расписание' : 'Новое расписание' }}
            </h2>
        </div>

        <div class="max-w-md rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <form class="space-y-4" @submit.prevent="submit">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700" for="day_of_week">День недели</label>
                    <select
                        id="day_of_week"
                        v-model.number="form.day_of_week"
                        class="w-full rounded-lg border px-3 py-2 text-gray-500 focus:ring-2 focus:ring-indigo-500"
                        :class="form.errors.day_of_week ? 'border-red-500' : 'border-gray-300'"
                    >
                        <option v-for="day in daysOfWeek" :key="day.value" :value="day.value">{{ day.label }}</option>
                    </select>
                    <p v-if="form.errors.day_of_week" class="mt-1 text-sm text-red-600">{{ form.errors.day_of_week }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700" for="start_time">Время начала</label>
                        <input
                            id="start_time"
                            v-model="form.start_time"
                            type="time"
                            class="w-full rounded-lg border px-3 py-2 text-gray-500 focus:ring-2 focus:ring-indigo-500"
                            :class="form.errors.start_time ? 'border-red-500' : 'border-gray-300'"
                        />
                        <p v-if="form.errors.start_time" class="mt-1 text-sm text-red-600">{{ form.errors.start_time }}</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700" for="end_time">Время окончания</label>
                        <input
                            id="end_time"
                            v-model="form.end_time"
                            type="time"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-500 focus:ring-2 focus:ring-indigo-500"
                        />
                        <p class="mt-1 text-xs text-gray-500">Необязательно</p>
                    </div>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700" for="booking_lead_weeks">Запись за (недель)</label>
                    <input
                        id="booking_lead_weeks"
                        v-model.number="form.booking_lead_weeks"
                        type="number"
                        min="0"
                        max="52"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-500 focus:ring-2 focus:ring-indigo-500"
                    />
                    <p v-if="form.errors.booking_lead_weeks" class="mt-1 text-sm text-red-600">{{ form.errors.booking_lead_weeks }}</p>
                    <p class="mt-1 text-xs text-gray-500">На сколько недель вперёд доступна запись.</p>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-50"
                    >
                        {{ isEdit ? 'Сохранить' : 'Создать' }}
                    </button>
                    <Link :href="backUrl" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800">
                        Отмена
                    </Link>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
