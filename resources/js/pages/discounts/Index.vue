<!-- resources/js/Pages/Discounts/Index.vue -->

<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue'
import { Link, router } from '@inertiajs/vue3'
import type { DiscountsIndexProps } from '@/types/models'
import { formatDate, formatPrice } from '@/types/format'

defineProps<DiscountsIndexProps>()

function destroy(id: number): void {
    if (confirm('Удалить скидку?')) {
        router.delete(route('discounts.destroy', id))
    }
}

function toggle(id: number, current: boolean): void {
    router.put(route('discounts.update', id), { is_active: !current }, {
        preserveScroll: true,
    })
}
</script>

<template>
    <AdminLayout>
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Скидки</h2>
            <Link
                :href="route('discounts.create')"
                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium"
            >
                + Добавить скидку
            </Link>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Название</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Тип</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Значение</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Период</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Сумма?</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Статус</th>
                    <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Действия</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                <tr v-for="discount in discounts" :key="discount.id" class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ discount.name }}</td>
                    <td class="px-6 py-4">
              <span
                  class="inline-flex px-2 py-1 text-xs font-medium rounded-full"
                  :class="discount.type === 'percent'
                  ? 'bg-purple-100 text-purple-700'
                  : 'bg-blue-100 text-blue-700'"
              >
                {{ discount.type === 'percent' ? 'Процент' : 'Сумма' }}
              </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                        <template v-if="discount.type === 'percent'">{{ discount.value }}%</template>
                        <template v-else>{{ formatPrice(discount.value) }}</template>
                    </td>
                    <td class="px-6 py-4 text-xs text-gray-500">
                        <div v-if="discount.starts_at">с {{ formatDate(discount.starts_at) }}</div>
                        <div v-if="discount.ends_at">до {{ formatDate(discount.ends_at) }}</div>
                        <span v-if="!discount.starts_at && !discount.ends_at">Бессрочно</span>
                    </td>
                    <td class="px-6 py-4">
              <span
                  class="inline-flex px-2 py-1 text-xs rounded-full"
                  :class="discount.is_stackable
                  ? 'bg-green-100 text-green-700'
                  : 'bg-gray-100 text-gray-600'"
              >
                {{ discount.is_stackable ? 'Да' : 'Нет' }}
              </span>
                    </td>
                    <td class="px-6 py-4">
                        <button
                            @click="toggle(discount.id, discount.is_active)"
                            class="inline-flex px-2 py-1 text-xs font-medium rounded-full cursor-pointer"
                            :class="discount.is_active
                  ? 'bg-green-100 text-green-700'
                  : 'bg-red-100 text-red-700'"
                        >
                            {{ discount.is_active ? 'Активна' : 'Выключена' }}
                        </button>
                    </td>
                    <td class="px-6 py-4 text-right space-x-3">
                        <Link
                            :href="route('discounts.edit', discount.id)"
                            class="text-indigo-600 hover:text-indigo-800 text-sm font-medium"
                        >
                            Изменить
                        </Link>
                        <button
                            @click="destroy(discount.id)"
                            class="text-red-600 hover:text-red-800 text-sm font-medium"
                        >
                            Удалить
                        </button>
                    </td>
                </tr>
                <tr v-if="discounts.length === 0">
                    <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                        Скидок пока нет.
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </AdminLayout>
</template>
