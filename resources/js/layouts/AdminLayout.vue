<!-- resources/js/Layouts/AdminLayout.vue -->

<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

const page = usePage()

// ИСПРАВЛЕНО: меню сгруппировано в раскрывающиеся секции.
// Каждая секция может сворачиваться/раскрываться по клику.

interface NavItem {
    label: string
    route: string
}

interface NavGroup {
    label: string
    icon: string
    items: NavItem[]
}

const navGroups: NavGroup[] = [
    {
        label: 'Услуги',
        icon: '💅',
        items: [
            { label: 'Категории', route: 'service-groups.index' },
            { label: 'Услуги', route: 'services.index' },
            { label: 'Цены мастеров', route: 'services.master-pricing' },
        ],
    },
    {
        label: 'Скидки',
        icon: '🏷️',
        items: [
            { label: 'Список скидок', route: 'discounts.index' },
        ],
    },
    {
        label: 'Клиенты',
        icon: '📅',
        items: [
            { label: 'Доступность', route: 'client-availabilities.index' },
        ],
    },
    {
        label: 'Инструменты',
        icon: '🧮',
        items: [
            { label: 'Расчёт цены', route: 'price.calculate' },
        ],
    },
]

// Развёрнутые группы (по умолчанию первая открыта)
const expandedGroups = ref<Set<string>>(new Set(['Услуги']))

function toggleGroup(label: string): void {
    if (expandedGroups.value.has(label)) {
        expandedGroups.value.delete(label)
    } else {
        expandedGroups.value.add(label)
    }
}

// Проверка активного маршрута (включая дочерние)
const currentPath = computed(() => page.url)

function isActive(routeName: string): boolean {
    const url = route(routeName)
    // Сравниваем по началу пути, чтобы подсветить активный пункт
    return currentPath.value.startsWith(url) || currentPath.value === url
}

// Проверка: есть ли в группе хотя бы один активный пункт
function isGroupActive(group: NavGroup): boolean {
    return group.items.some((item) => isActive(item.route))
}

// ИСПРАВЛЕНО: показ flash-сообщений после redirect
const flashSuccess = computed(() => page.props.flash?.success as string | null)
const showFlash = ref(false)

// Автоскрытие через 3 секунды
import { watchEffect } from 'vue'
watchEffect(() => {
    if (flashSuccess.value) {
        showFlash.value = true
        setTimeout(() => {
            showFlash.value = false
        }, 3000)
    }
})
</script>

<template>
    <div class="min-h-screen bg-gray-50 flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-gray-200 flex flex-col">
            <div class="px-6 py-4 border-b border-gray-200">
                <h1 class="text-lg font-bold text-gray-800">Админ-панель</h1>
                <p class="text-xs text-gray-500">Салон красоты</p>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <template v-for="group in navGroups" :key="group.label">
                    <!-- Заголовок группы (кликабельный) -->
                    <button
                        @click="toggleGroup(group.label)"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition-colors"
                        :class="isGroupActive(group)
              ? 'text-indigo-700 bg-indigo-50'
              : 'text-gray-700 hover:bg-gray-100'"
                    >
            <span class="flex items-center gap-3">
              <span class="text-lg">{{ group.icon }}</span>
              {{ group.label }}
            </span>
                        <svg
                            class="w-4 h-4 transition-transform"
                            :class="expandedGroups.has(group.label) ? 'rotate-180' : ''"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Дочерние пункты (раскрываются) -->
                    <Transition
                        enter-active-class="transition-all duration-200 ease-out"
                        enter-from-class="opacity-0 max-h-0"
                        enter-to-class="opacity-100 max-h-96"
                        leave-active-class="transition-all duration-200 ease-in"
                        leave-from-class="opacity-100 max-h-96"
                        leave-to-class="opacity-0 max-h-0"
                    >
                        <div v-if="expandedGroups.has(group.label)" class="mt-1 ml-6 space-y-1 overflow-hidden">
                            <Link
                                v-for="item in group.items"
                                :key="item.route"
                                :href="route(item.route)"
                                class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm transition-colors"
                                :class="isActive(item.route)
                  ? 'text-indigo-700 bg-indigo-50 font-medium'
                  : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50'"
                            >
                <span
                    class="w-1.5 h-1.5 rounded-full"
                    :class="isActive(item.route) ? 'bg-indigo-600' : 'bg-gray-300'"
                ></span>
                                {{ item.label }}
                            </Link>
                        </div>
                    </Transition>
                </template>
            </nav>
        </aside>

        <!-- Main content -->
        <main class="flex-1 overflow-y-auto">
            <!-- Flash-уведомление -->
            <Transition
                enter-active-class="transition duration-300 ease-out"
                enter-from-class="opacity-0 -translate-y-2"
                enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition duration-300 ease-in"
                leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 -translate-y-2"
            >
                <div
                    v-if="showFlash && flashSuccess"
                    class="fixed top-4 right-4 z-50 px-4 py-3 bg-green-600 text-white rounded-lg shadow-lg"
                >
                    {{ flashSuccess }}
                </div>
            </Transition>

            <div class="max-w-7xl mx-auto px-6 py-8">
                <slot />
            </div>
        </main>
    </div>
</template>
