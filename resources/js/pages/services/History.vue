<!-- resources/js/Pages/Services/History.vue -->

<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue'
import { Link } from '@inertiajs/vue3'
import type { ServicesHistoryProps } from '@/types/models'
import { formatPrice, formatDate } from '@/types/format'

defineProps<ServicesHistoryProps>()
</script>

<template>
    <AdminLayout>
        <div class="flex items-center gap-4 mb-6">
            <Link :href="route('services.index')" class="text-gray-500 hover:text-gray-700">
                ← Назад
            </Link>
            <h2 class="text-2xl font-bold text-gray-800">
                История цен: {{ service.name }}
            </h2>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Цена</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Дата изменения</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Кто изменил</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                <tr v-for="record in history" :key="record.id" class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                        {{ formatPrice(record.price) }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ formatDate(record.changed_at) }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ record.changed_by ?? '—' }}
                    </td>
                </tr>
                <tr v-if="history.length === 0">
                    <td colspan="3" class="px-6 py-12 text-center text-gray-400">
                        История изменений пуста.
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </AdminLayout>
</template>
