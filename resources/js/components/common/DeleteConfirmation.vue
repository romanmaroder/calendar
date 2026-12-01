<script setup lang="ts">
import { getFullname } from '@/composables/useFullname';
import { useToast } from 'primevue/usetoast';
import { computed, inject, PropType, ref } from 'vue';
import axios from 'axios';
import { DeleteDialogTranslations } from '@/types/translations';
import { EntityWithId } from '@/types/entity';

const translations = inject<DeleteDialogTranslations>('translations');

const toast = useToast();
const visible = ref(false);
const wait = (time = 2000) => new Promise((resolve) => setTimeout(resolve, time));

const emit = defineEmits(['deleteItem', 'deleteItems']);

// Общий тип для любой сущности с id? name, surname
type DeletableEntity = EntityWithId & {
    name?: string;
    surname?: string;
    deleted_at?: string | null;
};

const props = defineProps({
    entity: {
        type: [Object, Array] as PropType<DeletableEntity | DeletableEntity[]>,
        required: true,
        default: () => ([]),
    },
    text: {
        type: String,
        default: '',
    },
    deleteLabelBtn: {
        type: String,
        default: 'Yes, delete account',
    },
    iconName: {
        type: String,
    },
    route: {
        type: String,
        default: '#',
    },
    disabled: {
        type: Boolean,
        default: false,
    },
    type: {
        type: String as PropType<'multi' | 'single'>,
        validator(value: string): boolean {
            return ['multi', 'single'].includes(value);
        },
        default: 'single',
    },
});

// Определяем, множественное ли удаление
const isMultiple = computed(() => Array.isArray(props.entity));

// Для множественного: считаем количество
const count = computed(() => (Array.isArray(props.entity) ? props.entity.length : 0));

// Проверка на softDelete и forceDelete
const isDeleted = computed(() => {
    return isMultiple.value
        ? (props.entity as DeletableEntity[]).every((item: any) => item.deleted_at === null)
        : (props.entity as DeletableEntity).deleted_at === null;
});

function handleAction() {
    const data = isMultiple.value ? { ids: (props.entity as DeletableEntity[]).map((item: any) => item.id) } : { id: (props.entity as DeletableEntity).id };
    axios
        .post(route(props.route, { ...data }), { ...data, _method: 'delete' })
        .then((response) => {
            wait();
            toast.add({
                severity: 'info',
                summary: translations?.toast?.info_message,
                detail: response.data.message,
                life: 3000,
            });

            // Эмиттим разное событие в зависимости от типа entity
            if (isMultiple.value) {
                emit('deleteItems', props.entity, response.data.message);
            } else {
                emit('deleteItem', props.entity, response.data.message);
            }

            visible.value = false;
        })
        .catch((error) => {
            wait();
            toast.add({
                severity: 'error',
                summary: translations?.toast?.error_message,
                detail: error.message,
                life: 3000,
            });
        });
}

//onMounted(()=>{console.log('DELETE',translations)})
</script>

<template>
    <!-- Кнопка вызова диалога -->
    <Button
        v-if="type === 'multi'"
        :label="Array.isArray(props.entity) ? `Корзина (${count})` : '0'"
        :icon="iconName"
        severity="danger"
        raised
        :disabled="disabled"
        @click="visible = true"
    >
        <i :class="iconName"></i>
        <!-- Показываем Badge только для множественного удаления -->
        <Badge severity="secondary">{{ count }}</Badge>
    </Button>
    <Button v-if="type === 'single'" :icon="iconName" @click="visible = true" severity="danger" variant="text" size="small" />

    <!-- Диалог подтверждения -->
    <Dialog v-model:visible="visible" modal :style="{ width: '25rem' }" :breakpoints="{ '768px': '50vw', '425px': '90vw' }">
        <template #header>
            <span class="dark:text-surface-400 m-0 text-[17px] font-semibold"> {{ translations?.dialog?.question }}</span>
        </template>

        <!-- Список элементов для удаления (если множественное) -->
        <ol v-if="Array.isArray(entity)">
            <li v-for="item in entity" :key="item.id" class="text-surface-500 dark:text-surface-400 mb-1 block font-semibold">
                {{ item.id }} - <span v-if="item.surname">{{ getFullname({ name: item.name, surname: item.surname }) }}</span>
                <span v-else>{{ item.name }}</span>
            </li>
        </ol>

        <!-- Одиночный элемент -->
        <div v-else class="text-surface-500 dark:text-surface-400 mb-1 block font-semibold">
            {{ entity.id }} - <span v-if="entity.surname">{{ getFullname({ name: entity.name, surname: entity.surname
        }) }}</span> <span v-else>{{ entity.name }}</span>
        </div>

        <div v-if="isDeleted" class="text-red-500">
            <span v-if="text">{{ text }} </span>
            <span v-else>{{ translations?.dialog?.delete_to_basket_text }}</span>
        </div>
        <span v-else class="text-red-500"
            ><b>{{ translations?.dialog?.delete_forever_text }}</b></span
        >

        <div class="mt-2 flex justify-end gap-2">
            <Button type="button" size="small" :label="translations?.button?.cancel" severity="secondary" raised @click="visible = false" />
            <Button type="button" size="small" :label="translations?.button?.confirm" severity="danger" raised @click="handleAction" />
        </div>
    </Dialog>
</template>
