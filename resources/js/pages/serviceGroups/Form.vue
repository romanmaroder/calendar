<!-- resources/js/Pages/ServiceGroups/Form.vue -->

<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue'
import { Link, useForm } from '@inertiajs/vue3'
import type { ServiceGroupsFormProps, ServiceGroupFormData } from '@/types/models'
import { onMounted } from 'vue';

const props = defineProps<ServiceGroupsFormProps>()

const isEdit = Boolean(props.group)

const form = useForm<ServiceGroupFormData>({
    name: props.group?.name ?? '',
    sort_order: props.group?.sort_order ?? 0,
})

// ИСПРАВЛЕНО: маршруты без /api/ — Inertia отправит на web-контроллер,
// который вернёт редирект, а не JSON.
function submit(): void {
    if (isEdit && props.group) {
        form.put(route('service-groups.update', props.group.id))
    } else {
        form.post(route('service-groups.store'))
    }
}
onMounted(()=>{
    console.log('Component mounted.',props)
})
</script>

<template>
    <AdminLayout>
        <div class="flex items-center gap-4 mb-6">
            <Link :href="route('service-groups.index')" class="text-gray-500 hover:text-gray-700">
                ← Назад
            </Link>
            <h2 class="text-2xl font-bold text-gray-800">
                {{ isEdit ? 'Редактировать категорию' : 'Новая категория' }}
            </h2>
        </div>

        <div class="max-w-md bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Название категории</label>
                    <input
                        v-model="form.name"
                        type="text"
                        placeholder="Например: Маникюр"
                        class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:ring-indigo-500 text-gray-500"
                        :class="form.errors.name ? 'border-red-500' : 'border-gray-300'"
                    />
                    <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Порядок сортировки</label>
                    <input
                        v-model.number="form.sort_order"
                        type="number"
                        min="0"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:ring-indigo-500 text-gray-500"
                    />
                    <p class="mt-1 text-xs text-gray-500">Чем меньше число — тем выше в списке.</p>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50 transition-colors text-sm font-medium"
                    >
                        {{ isEdit ? 'Сохранить' : 'Создать' }}
                    </button>
                    <Link :href="route('service-groups.index')" class="px-4 py-2 text-gray-600 hover:text-gray-800 text-sm font-medium">
                        Отмена
                    </Link>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
