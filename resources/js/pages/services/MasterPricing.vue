<!-- resources/js/Pages/Services/MasterPricing.vue -->

<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue'
import { ref, computed, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import type { ServicesForMasterProps, ServiceWithMasterPrice, PriceType } from '@/types/models'
import { formatPrice, priceTypeLabel, priceTypeBadgeClass } from '@/types/format'

const props = defineProps<ServicesForMasterProps>()

const selectedUserId = ref<number>(props.user?.id ?? props.masters[0]?.id ?? 0)

// ИСПРАВЛЕНО: router.get на web-маршрут services.master-pricing.
// preserveState + preserveScroll — не сбрасываем состояние при
// переключении мастера.
watch(selectedUserId, (newId) => {
    if (newId) {
        router.get(
            route('services.master-pricing'),
            { user_id: newId },
            { preserveState: true, preserveScroll: true, only: ['services', 'user'] }
        )
    }
})

const editingService = ref<ServiceWithMasterPrice | null>(null)
const showEditModal = ref(false)

const editForm = ref<{ price_type: PriceType; price_value: number }>({
    price_type: 'base',
    price_value: 0,
})

function openEdit(service: ServiceWithMasterPrice): void {
    editingService.value = service
    editForm.value = {
        price_type: service.price_type ?? 'base',
        price_value: service.price_value ?? 0,
    }
    showEditModal.value = true
}

function closeEdit(): void {
    showEditModal.value = false
    editingService.value = null
}

// ИСПРАВЛЕНО: маршруты user-master-services.store / .update / .destroy
// теперь идут на web-контроллер. После успешного действия —
// router.reload() обновляет данные страницы без полного перехода.
function savePrice(): void {
    if (!editingService.value) return

    const service = editingService.value

    if (service.master_service_id) {
        router.put(
            route('user-master-services.update', service.master_service_id),
            {
                price_type: editForm.value.price_type,
                price_value: editForm.value.price_value,
            },
            {
                onSuccess: () => {
                    closeEdit()
                    // ИСПРАВЛЕНИЕ: убрано router.reload — redirect от сервера
                    // сам обновит страницу через Inertia
                },
            }
        )
    } else {
        router.post(
            route('user-master-services.store'),
            {
                user_id: selectedUserId.value,
                service_id: service.id,
                price_type: editForm.value.price_type,
                price_value: editForm.value.price_value,
            },
            {
                onSuccess: () => {
                    closeEdit()
                },
            }
        )
    }
}

function resetToBase(service: ServiceWithMasterPrice): void {
    if (!service.master_service_id) return
    if (confirm(`Сбросить цену для «${service.name}» до базовой?`)) {
        router.delete(
            route('user-master-services.destroy', service.master_service_id),
            {
                // ИСПРАВЛЕНИЕ: убрано router.reload — redirect сам обновит страницу
            }
        )
    }
}

function previewPrice(service: ServiceWithMasterPrice, type: PriceType, value: number): number {
    switch (type) {
        case 'base': return service.base_price
        case 'fixed': return value
        case 'percent': return round(service.base_price * (value / 100), 2)
        case 'amount': return round(service.base_price + value, 2)
        default: return service.base_price
    }
}

function round(n: number, decimals: number): number {
    const factor = Math.pow(10, decimals)
    return Math.round(n * factor) / factor
}

function priceValueDisplay(service: ServiceWithMasterPrice): string {
    if (!service.has_custom_price || service.price_value === null) return '—'
    switch (service.price_type) {
        case 'percent': return `${service.price_value}%`
        case 'amount': return `${service.price_value > 0 ? '+' : ''}${service.price_value} ₽`
        case 'fixed': return `${service.price_value} ₽`
        default: return '—'
    }
}

function priceDiff(service: ServiceWithMasterPrice): string {
    if (!service.has_custom_price) return ''
    const diff = service.master_price - service.base_price
    if (diff === 0) return ''
    const sign = diff > 0 ? '+' : ''
    return `${sign}${formatPrice(diff)}`
}

const groupedServices = computed(() => {
    const groups: Record<string, ServiceWithMasterPrice[]> = {}
    for (const service of props.services) {
        const name = service.group_name ?? 'Без категории'
        if (!groups[name]) groups[name] = []
        groups[name].push(service)
    }
    return groups
})
</script>

<template>
    <AdminLayout>
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Цены мастеров</h2>
            <div class="flex items-center gap-3">
                <label class="text-sm font-medium text-gray-700">Мастер:</label>
                <select
                    v-model="selectedUserId"
                    class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 text-gray-500"
                >
                    <option v-for="master in masters" :key="master.id" :value="master.id">{{ master.name }}</option>
                </select>
            </div>
        </div>

        <div class="mb-4 px-4 py-3 bg-indigo-50 rounded-lg text-sm text-indigo-800">
            Прайс для мастера: <strong>{{ user?.name }}</strong>.
            Услуги без индивидуальной настройки используют базовую цену.
        </div>

        <div v-for="(services, groupName) in groupedServices" :key="groupName" class="mb-6">
            <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wide mb-2">{{ groupName }}</h3>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Услуга</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Базовая</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Тип</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Значение</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Цена мастера</th>
                        <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Действия</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    <tr v-for="service in services" :key="service.id" class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ service.name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ formatPrice(service.base_price) }}</td>
                        <td class="px-6 py-4">
                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full" :class="priceTypeBadgeClass(service.price_type)">
                  {{ priceTypeLabel(service.price_type) }}
                </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ priceValueDisplay(service) }}</td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold text-gray-900">{{ formatPrice(service.master_price) }}</div>
                            <div
                                v-if="priceDiff(service)"
                                class="text-xs"
                                :class="service.master_price > service.base_price ? 'text-red-500' : 'text-green-600'"
                            >
                                {{ priceDiff(service) }}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right space-x-3">
                            <button @click="openEdit(service)" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                {{ service.has_custom_price ? 'Изменить' : 'Задать свою' }}
                            </button>
                            <button
                                v-if="service.has_custom_price"
                                @click="resetToBase(service)"
                                class="text-gray-500 hover:text-gray-700 text-sm"
                            >
                                Сбросить
                            </button>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Модальное окно -->
        <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center">
            <div class="absolute inset-0 bg-black/50" @click="closeEdit"></div>
            <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full mx-4 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-1">Цена для {{ user?.name }}</h3>
                <p class="text-sm text-gray-500 mb-4">Услуга: {{ editingService?.name }}</p>
                <p class="text-sm text-gray-600 mb-4">
                    Базовая цена: <strong>{{ formatPrice(editingService?.base_price ?? 0) }}</strong>
                </p>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Тип цены</label>
                        <div class="grid grid-cols-2 gap-2">
                            <button
                                v-for="opt in [
                  { value: 'base', label: 'Базовая', hint: 'Как в прайсе' },
                  { value: 'fixed', label: 'Фикс. сумма', hint: 'Своя цена' },
                  { value: 'percent', label: 'Процент', hint: '± % от базы' },
                  { value: 'amount', label: 'Сумма ±', hint: '± ₽ от базы' },
                ]"
                                :key="opt.value"
                                @click="editForm.price_type = opt.value as PriceType"
                                class="px-3 py-2 border-2 rounded-lg text-left transition-colors"
                                :class="editForm.price_type === opt.value
                  ? 'border-indigo-500 bg-indigo-50'
                  : 'border-gray-200 hover:border-gray-300'"
                            >
                                <div class="text-sm font-medium text-gray-900">{{ opt.label }}</div>
                                <div class="text-xs text-gray-500">{{ opt.hint }}</div>
                            </button>
                        </div>
                    </div>

                    <div v-if="editForm.price_type !== 'base'">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            {{ editForm.price_type === 'percent' ? 'Значение, %' : 'Значение, ₽' }}
                        </label>
                        <input
                            v-model.number="editForm.price_value"
                            type="number"
                            step="0.01"
                            :placeholder="editForm.price_type === 'percent'
                ? 'Например: 120 (наценка 20%)'
                : 'Например: -100 (скидка 100 ₽)'"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 text-gray-500"
                        />
                        <p class="mt-1 text-xs text-gray-500">
                            <template v-if="editForm.price_type === 'percent'">
                                100% = базовая цена, 120% = наценка 20%, 80% = скидка 20%
                            </template>
                            <template v-else-if="editForm.price_type === 'amount'">
                                Положительное = наценка, отрицательное = скидка
                            </template>
                            <template v-else>Фиксированная цена мастера</template>
                        </p>
                    </div>

                    <div v-if="editingService" class="px-3 py-2 bg-gray-50 rounded-lg text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Базовая:</span>
                            <span>{{ formatPrice(editingService.base_price) }}</span>
                        </div>
                        <div class="flex justify-between font-medium">
                            <span class="text-gray-700">Итоговая:</span>
                            <span class="text-indigo-600">
                {{ formatPrice(previewPrice(editingService, editForm.price_type, editForm.price_value)) }}
              </span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-100">
                    <button @click="closeEdit" class="px-4 py-2 text-gray-600 hover:text-gray-800 text-sm font-medium">
                        Отмена
                    </button>
                    <button @click="savePrice" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium">
                        Сохранить
                    </button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
