<!-- resources/js/Pages/Discounts/Form.vue -->

<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import type { DiscountsFormProps, DiscountFormData } from '@/types/models';

const props = defineProps<DiscountsFormProps>();

const isEdit = Boolean(props.discount);

const form = useForm<DiscountFormData>({
    name: props.discount?.name ?? '',
    type: props.discount?.type ?? 'percent',
    value: props.discount?.value ?? 0,
    service_id: props.discount?.service_id ?? null,
    group_id: props.discount?.group_id ?? null,
    user_id: props.discount?.user_id ?? null,
    starts_at: props.discount?.starts_at ?? null,
    ends_at: props.discount?.ends_at ?? null,
    min_price: props.discount?.min_price ?? null,
    max_discount_amount: props.discount?.max_discount_amount ?? null,
    is_stackable: props.discount?.is_stackable ?? false,
    is_active: props.discount?.is_active ?? true,
});

// ИСПРАВЛЕНО: маршруты без /api/ — web-контроллер → редирект.
function submit(): void {
    if (isEdit && props.discount) {
        form.put(route('discounts.update', props.discount.id));
    } else {
        form.post(route('discounts.store'));
    }
}
</script>

<template>
    <AdminLayout>
        <div class="mb-6 flex items-center gap-4">
            <Link :href="route('discounts.index')" class="text-gray-500 hover:text-gray-700">← Назад</Link>
            <h2 class="text-2xl font-bold text-gray-800">{{ isEdit ? 'Редактировать скидку' : 'Новая скидка' }}</h2>
        </div>

        <div class="max-w-2xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <form @submit.prevent="submit" class="space-y-5">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Название скидки</label>
                    <input
                        v-model="form.name"
                        type="text"
                        placeholder="Например: 20% постоянным клиентам"
                        class="w-full rounded-lg border px-3 py-2 text-gray-500 focus:ring-2 focus:ring-indigo-500"
                        :class="form.errors.name ? 'border-red-500' : 'border-gray-300'"
                    />
                    <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Тип скидки</label>
                        <select
                            v-model="form.type"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-500 focus:ring-2 focus:ring-indigo-500"
                        >
                            <option value="percent">Процент</option>
                            <option value="fixed">Фиксированная сумма</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">
                            {{ form.type === 'percent' ? 'Значение, %' : 'Значение, ₽' }}
                        </label>
                        <input
                            v-model.number="form.value"
                            type="number"
                            step="0.01"
                            min="0"
                            class="w-full rounded-lg border px-3 py-2 text-gray-500 focus:ring-2 focus:ring-indigo-500"
                            :class="form.errors.value ? 'border-red-500' : 'border-gray-300'"
                        />
                        <p v-if="form.errors.value" class="mt-1 text-sm text-red-600">{{ form.errors.value }}</p>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-4">
                    <p class="mb-3 text-sm font-medium text-gray-700">Привязка (необязательно)</p>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-500">Услуга</label>
                            <select v-model="form.service_id" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-500">
                                <option :value="null">Любая</option>
                                <option v-for="service in services" :key="service.id" :value="service.id">
                                    {{ service.name }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-500">Категория</label>
                            <select v-model="form.group_id" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-500">
                                <option :value="null">Любая</option>
                                <option v-for="group in groups" :key="group.id" :value="group.id">{{ group.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-500">Мастер</label>
                            <select v-model="form.user_id" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-500">
                                <option :value="null">Любой</option>
                                <option v-for="master in masters" :key="master.id" :value="master.id">{{ master.name }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-4">
                    <p class="mb-3 text-sm font-medium text-gray-700">Период действия</p>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-500">Начало</label>
                            <input
                                v-model="form.starts_at"
                                type="datetime-local"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-500"
                            />
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-500">Окончание</label>
                            <input
                                v-model="form.ends_at"
                                type="datetime-local"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-500"
                            />
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-4">
                    <p class="mb-3 text-sm font-medium text-gray-700">Ограничения</p>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-500">Минимальная цена, ₽</label>
                            <input
                                v-model.number="form.min_price"
                                type="number"
                                step="0.01"
                                min="0"
                                placeholder="Не ограничено"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-500"
                            />
                            <span class="text-gray-400"><small>
                                    Минимальная цена услуги, при которой скидка начинает работать.
                                    <p>Например, скидка действует только на услуги дороже 1000 ₽</p></small></span >
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-500">Макс. сумма скидки, ₽</label>
                            <input
                                v-model.number="form.max_discount_amount"
                                type="number"
                                step="0.01"
                                min="0"
                                placeholder="Не ограничено"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-500"
                            />
                            <span class="text-gray-400"><small>
                                    Максимальная сумма скидки — ограничитель для процентных скидок.
                               <p>Например: 20% скидка, но не более 1500 ₽</p></small></span>
                        </div>
                    </div>
                </div>

                <div class="space-y-3 border-t border-gray-100 pt-4">
                    <label class="flex items-center">
                        <input v-model="form.is_stackable" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-gray-500 text-indigo-600" />
                        <span class="ml-2 text-sm text-gray-700">Суммируется с другими скидками</span>
                    </label>
                    <label class="flex items-center">
                        <input v-model="form.is_active" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-gray-500 text-indigo-600" />
                        <span class="ml-2 text-sm text-gray-700">Активна</span>
                    </label>
                </div>

                <div class="flex items-center gap-3 border-t border-gray-100 pt-4">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 disabled:opacity-50"
                    >
                        {{ isEdit ? 'Сохранить' : 'Создать' }}
                    </button>
                    <Link :href="route('discounts.index')" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800"> Отмена </Link>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
