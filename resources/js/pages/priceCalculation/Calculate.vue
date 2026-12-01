<!-- resources/js/Pages/PriceCalculation/Calculate.vue -->

<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue'
import { ref, watch } from 'vue'
import axios from 'axios'
import type { PriceCalculationProps, PriceCalculationResult } from '@/types/models'
import { formatPrice, priceTypeLabel } from '@/types/format'
// ИСПРАВЛЕНО: добавлен импорт priceTypeLabel

const props = defineProps<PriceCalculationProps>()

const selectedServiceId = ref<number | null>(null)
const selectedUserId = ref<number | null>(null)
const applyDiscounts = ref<boolean>(true)

const result = ref<PriceCalculationResult | null>(null)
const loading = ref(false)
const error = ref<string | null>(null)

// ИСПРАВЛЕНО: это единственный компонент, где используется axios.
// URL — /api/price/calculate (единственный API-маршрут).
async function calculate(): Promise<void> {
    if (!selectedServiceId.value) return

    loading.value = true
    error.value = null

    try {
        const response = await axios.post<PriceCalculationResult>(
            route('api.price.calculate'),
            {
                service_id: selectedServiceId.value,
                user_id: selectedUserId.value,
                apply_discounts: applyDiscounts.value,
            }
        )
        result.value = response.data
    } catch (err: any) {
        error.value = err.response?.data?.message ?? 'Ошибка расчёта'
    } finally {
        loading.value = false
    }
}

watch([selectedServiceId, selectedUserId, applyDiscounts], () => {
    if (selectedServiceId.value) {
        calculate()
    } else {
        result.value = null
    }
})
</script>

<template>
    <AdminLayout>
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Расчёт стоимости</h2>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Форма -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-sm font-semibold text-gray-600 uppercase mb-4">Параметры</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Услуга</label>
                        <select
                            v-model="selectedServiceId"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 text-gray-500"
                        >
                            <option :value="null">— Выберите услугу —</option>
                            <option v-for="service in services" :key="service.id" :value="service.id">
                                {{ service.name }} ({{ formatPrice(service.price) }})
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Мастер</label>
                        <select
                            v-model="selectedUserId"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 text-gray-500"
                        >
                            <option :value="null">— Базовая цена (без мастера) —</option>
                            <option v-for="master in masters" :key="master.id" :value="master.id">{{ master.name }}</option>
                        </select>
                    </div>

                    <label class="flex items-center">
                        <input v-model="applyDiscounts" type="checkbox" class="w-4 h-4 text-indigo-600 border-gray-300 rounded" />
                        <span class="ml-2 text-sm text-gray-700">Применять скидки</span>
                    </label>
                </div>
            </div>

            <!-- Результат -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-sm font-semibold text-gray-600 uppercase mb-4">Результат</h3>

                <div v-if="loading" class="text-center py-8 text-gray-400">Расчёт...</div>

                <div v-else-if="error" class="px-4 py-3 bg-red-50 text-red-700 rounded-lg text-sm">{{ error }}</div>

                <div v-else-if="!result" class="text-center py-8 text-gray-400">Выберите услугу для расчёта</div>

                <div v-else class="space-y-4">
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Базовая цена:</span>
                            <span>{{ formatPrice(result.base_price) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Цена мастера:</span>
                            <span>{{ formatPrice(result.master_price) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Тип цены:</span>
                            <span>{{ priceTypeLabel(result.price_type) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Скидка:</span>
                            <span class="text-red-600">−{{ formatPrice(result.discount_amount) }}</span>
                        </div>
                        <div class="border-t border-gray-200 pt-2 flex justify-between">
                            <span class="text-base font-semibold">Итого:</span>
                            <span class="text-xl font-bold text-indigo-600">{{ formatPrice(result.final_price) }}</span>
                        </div>
                    </div>

                    <div v-if="result.discounts_details.length > 0" class="border-t border-gray-100 pt-4">
                        <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Применённые скидки</p>
                        <div class="space-y-2">
                            <div
                                v-for="discount in result.discounts_details"
                                :key="discount.id"
                                class="flex justify-between text-sm px-3 py-2 bg-gray-50 rounded-lg"
                            >
                                <div>
                                    <span class="font-medium">{{ discount.name }}</span>
                                    <span
                                        class="ml-2 text-xs px-1.5 py-0.5 rounded"
                                        :class="discount.is_stackable ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600'"
                                    >
                    {{ discount.is_stackable ? 'сумм.' : 'макс.' }}
                  </span>
                                </div>
                                <span class="text-red-600">−{{ formatPrice(discount.calculated_amount) }}</span>
                            </div>
                        </div>
                    </div>

                    <div v-else-if="applyDiscounts" class="border-t border-gray-100 pt-4">
                        <p class="text-sm text-gray-400">Активных скидок не найдено.</p>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
