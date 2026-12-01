<!-- resources/js/Pages/Services/Form.vue -->

<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useDateField } from '@/composables/utils/useDateField';
import { router,Link, useForm } from '@inertiajs/vue3'
import type { ServicesFormProps, ServiceFormData } from '@/types/models'
import { onMounted, watch } from 'vue';
import InputError from '@/components/InputError.vue';

const props = defineProps<ServicesFormProps>()

const isEdit = Boolean(props.service)

const form = useForm<ServiceFormData>({
    group_id: props.service?.group_id ?? (props.groups[0]?.id ?? 0),
    name: props.service?.name ?? '',
    price: props.service?.price ?? 0,
    sort_order: props.service?.sort_order ?? 0,
    description: props.service?.description ?? null,
    is_active: props.service?.is_active ?? true,
})

const effectiveFrom = useDateField({
    initialValue: props.schedules?.effective_from ?? null,
    format: 'local', // именно local для effective_from
});

const scheduleForm = useForm({
    price: null as number | null,
    //effective_from: null as Date | null,
    effective_from:effectiveFrom.formValue.value,
})


watch( effectiveFrom.internalDate,(newEffective)=>{
    if(newEffective){
        scheduleForm.effective_from = effectiveFrom.formValue.value;
    }
});

function submitSchedule() {
    if (!scheduleForm.effective_from || !scheduleForm.price) return

    scheduleForm.post(route('services.schedules.store', props.service?.id), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            scheduleForm.reset()
            router.reload({ preserveScroll: true, preserveState: true })
        },
    })
}

function destroySchedule(id: number) {
    router.delete(route('services.schedules.destroy', id), {
        preserveScroll: true,
        preserveState: true,
    })
}

function appliedSeverity(applied: boolean) {
    return applied ? 'success' : 'warn'
}

function appliedLabel(applied: boolean) {
    return applied ? 'Применено' : 'Ожидает'
}

// ИСПРАВЛЕНО: changed_by убран — контроллер берёт из auth.
// Маршруты без /api/ — Inertia → web-контроллер.
function submit(): void {
    if (isEdit && props.service) {
        form.put(route('services.update', props.service.id))
    } else {
        form.post(route('services.store'))
    }
}
</script>

<template>
    <AdminLayout>
        <div class="flex items-center gap-4 mb-6">
            <Link :href="route('services.index')" class="text-gray-500 hover:text-gray-700">← Назад</Link>
            <h2 class="text-2xl font-bold text-gray-800">{{ isEdit ? 'Редактировать услугу' : 'Новая услуга' }}</h2>
        </div>

        <div class="max-w-2xl bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <form @submit.prevent="submit" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Категория</label>
                    <select
                        v-model.number="form.group_id"
                        class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 text-gray-500"
                        :class="form.errors.group_id ? 'border-red-500' : 'border-gray-300'"
                    >
                        <option v-for="group in groups" :key="group.id" :value="group.id">{{ group.name }}</option>
                    </select>
                    <p v-if="form.errors.group_id" class="mt-1 text-sm text-red-600">{{ form.errors.group_id }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Название услуги</label>
                    <input
                        v-model="form.name"
                        type="text"
                        placeholder="Например: Маникюр классический"
                        class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 text-gray-500"
                        :class="form.errors.name ? 'border-red-500' : 'border-gray-300'"
                    />
                    <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Базовая цена, ₽</label>
                        <input
                            v-model.number="form.price"
                            type="number"
                            step="0.01"
                            min="0"
                            class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 text-gray-500"
                            :class="form.errors.price ? 'border-red-500' : 'border-gray-300'"
                        />
                        <InputError :message="form.errors.price" />
                        <p v-if="form.errors.price" class="mt-1 text-sm text-red-600">{{ form.errors.price }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Сортировка</label>
                        <input
                            v-model.number="form.sort_order"
                            type="number"
                            min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 text-gray-500"
                        />
                        <InputError :message="form.errors.sort_order" />
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Описание</label>
                    <textarea
                        v-model="form.description"
                        rows="3"
                        placeholder="Необязательно"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 text-gray-500"
                    ></textarea>
                    <InputError :message="form.errors.description" />
                </div>

                <div class="flex items-center">
                    <input
                        v-model="form.is_active"
                        type="checkbox"
                        id="is_active"
                        class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 text-gray-500"
                    />
                    <label for="is_active" class="ml-2 text-sm text-gray-700">Услуга активна (видна клиентам)</label>
                    <InputError :message="form.errors.is_active" />
                </div>

                <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50 text-sm font-medium"
                    >
                        {{ isEdit ? 'Сохранить' : 'Создать' }}
                    </button>
                    <Link :href="route('services.index')" class="px-4 py-2 text-gray-600 hover:text-gray-800 text-sm font-medium">
                        Отмена
                    </Link>
                </div>
            </form>
        </div>

        <div class="space-y-4">
            <!-- Форма планирования -->
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-gray-700">Новая цена</label>
                    <InputNumber
                        v-model="scheduleForm.price"
                        :min="0"
                        :useGrouping="false"
                        class="w-full"
                        size="small"
                    />
                    <InputError :message="scheduleForm.errors.price" />
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-gray-700">Дата подорожания</label>
<!--                    <DatePicker
                        v-model="scheduleForm.effective_from"
                        dateFormat="yy-mm-dd"
                        :minDate="new Date()"
                        showIcon
                        size="small"
                        class="w-full"
                    />-->
                    <DatePicker
                        id="effective_from"
                        v-model="effectiveFrom.internalDate.value"
                        dateFormat="yy-mm-dd"
                        :minDate="new Date()"
                        showIcon
                        showButtonBar
                        iconDisplay="input"
                        size="small"
                        class="w-full"
                    />
                    <InputError :message="scheduleForm.errors.effective_from" />
                </div>
            </div>

            <Button
                label="Запланировать"
                icon="pi pi-calendar-plus"
                size="small"
                @click="submitSchedule"
                :disabled="!scheduleForm.price || !scheduleForm.effective_from"
            />

            <!-- Список запланированных -->
            <DataTable
                :value="props.schedules"
                class="text-sm rounded-xl"
                :empty="'Нет запланированных изменений'"
            >
                <Column field="price" header="Цена">
                    <template #body="{ data }">
                        {{ data.price }} ₽
                    </template>
                </Column>
                <Column field="effective_from" header="Дата" >
                    <template #body="{ data }">
                    {{
                        useDateField({
                            initialValue: data.effective_from,
                            format: 'local',
                        }).getPayloadValue()
                    }}
                    </template>
                </Column>
                <Column header="Статус">
                    <template #body="{ data }">
                        <Tag
                            :value="appliedLabel(data.applied)"
                            :severity="appliedSeverity(data.applied)"
                        />
                    </template>
                </Column>
                <Column header="" style="width: 4rem">
                    <template #body="{ data }">
                        <Button
                            v-if="!data.applied"
                            icon="pi pi-trash"
                            severity="danger"
                            variant="text"
                            size="small"
                            rounded
                            @click="destroySchedule(data.id)"
                        />
                    </template>
                </Column>
            </DataTable>
        </div>
    </AdminLayout>
</template>
