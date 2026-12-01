<!-- resources/js/Pages/Services/Index.vue -->

<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue'
import { Link, router } from '@inertiajs/vue3'
import type { ServicesIndexProps } from '@/types/models'
import { formatPrice } from '@/types/format'

defineProps<ServicesIndexProps>()

// ИСПРАВЛЕНО: route без /api/ — Inertia → web-контроллер → редирект
function destroy(id: number): void {
    if (confirm('Удалить услугу?')) {
        router.delete(route('services.destroy', id))
    }
}
</script>

<template>
    <AdminLayout>
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Услуги</h2>
            <Link
                :href="route('services.create')"
                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors text-sm font-medium"
            >
                + Добавить услугу
            </Link>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Услуга</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Категория</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Базовая цена</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Статус</th>
                    <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Действия</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                <tr v-for="service in services" :key="service.id" class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ service.name }}</div>
                        <div v-if="service.description" class="text-xs text-gray-500 mt-0.5">{{ service.description }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ service.group?.name ?? '—' }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ formatPrice(service.price) }}</td>
                    <td class="px-6 py-4">
              <span
                  class="inline-flex px-2 py-1 text-xs font-medium rounded-full"
                  :class="service.is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
              >
                {{ service.is_active ? 'Активна' : 'Скрыта' }}
              </span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-3">
                        <Link :href="route('services.history', service.id)" class="text-gray-500 hover:text-gray-700 text-sm">
                            История
                        </Link>
                        <Link :href="route('services.edit', service.id)" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                            Изменить
                        </Link>
                        <button @click="destroy(service.id)" class="text-red-600 hover:text-red-800 text-sm font-medium">
                            Удалить
                        </button>
                    </td>
                </tr>
                <tr v-if="services.length === 0">
                    <td colspan="5" class="px-6 py-12 text-center text-gray-400">Услуг пока нет.</td>
                </tr>
                </tbody>
            </table>
        </div>
    </AdminLayout>
</template>
