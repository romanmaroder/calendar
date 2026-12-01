<!-- Drawer с формой создания/редактирования клиента: в шапке — превью
     имени и аватара, которое обновляется событием drawerData из формы.
     Флаг брейкпоинта — из общего композабла useScreenSize (Tailwind sm: 640px). -->
<script setup lang="ts">
import FormClient from '@/components/client/FormClient.vue';
import { getFullname } from '@/composables/useFullname';
import { useScreenSize } from '@/composables/useScreenSize';
import type { Client } from '@/types';
import Avatar from 'primevue/avatar';
import Button from 'primevue/button';
import Drawer from 'primevue/drawer';
import { computed, ref, watch } from 'vue';

// Данные для превью в шапке drawer — ровно то, что FormClient
// отдаёт через событие drawerData
interface PreviewData {
    name?: string;
    surname?: string;
    avatar?: string;
}

const emit = defineEmits<{
    newUser: [];
    updateUser: [];
}>();

// FIX: type-based пропы с withDefaults. Дефолт entity — null вместо
// return {} — пустой объект маскировался под Client, а null честнее
// по типу и по смыслу «клиента нет»
interface Props {
    iconName?: string;
    label?: string;
    title?: string;
    entity?: Client | null;
    variant?: 'outlined' | 'text' | 'link' | null;
    raised?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    iconName: '',
    label: 'Add',
    title: 'New',
    entity: null,
    variant: null,
    raised: false,
});

const { isLargeScreen } = useScreenSize();

// FIX: useMediaQuery с хардкодом '(min-width: 640px)' заменён
// на общий композабл — единый источник брейкпоинтов на проект

const visible = ref(false);

// На смене брейкпоинта drawer закрывается
watch(isLargeScreen, () => {
    visible.value = false;
});


const preview = ref<PreviewData>({});

const onDrawerData = (data: PreviewData) => {
    preview.value = {
        name: data.name,
        surname: data.surname,
        avatar: data.avatar,
    };
};

// Имя в шапке: превью из формы, затем данные клиента, затем title
const headerName = computed(() => {
    const source = preview.value.name || preview.value.surname
        ? preview.value
        : { name: props.entity?.name, surname: props.entity?.surname };

    return source.name || source.surname ? getFullname({ name: source.name, surname: source.surname }) : props.title;
});

const headerAvatar = computed(() => preview.value.avatar ?? props.entity?.avatar_url ?? '');

const newUser = () => {
    emit('newUser');
    visible.value = false;
};

const updateUser = () => {
    emit('updateUser');
    visible.value = false;
};
</script>

<template>
    <Drawer
        v-model:visible="visible"
        :blockScroll="true"
        :position="entity?.id ? 'right' : undefined"
        :closeIcon="entity?.id ? 'pi pi-chevron-right' : 'pi pi-chevron-left'"
        :pt="{
            header: {
                class: '!py-[0.5rem]',
            },
            content: {
                class: 'p-0!',
            },
            title: {
                class: '!text-lg',
            },
        }"
    >
        <template #header>
            <div class="flex items-center gap-2">
                <Avatar
                    :image="headerAvatar"
                    shape="circle"
                    :icon="headerAvatar ? '' : 'pi pi-user'"
                    :pt="{
                        image: {
                            class: 'object-cover',
                        },
                    }"
                />
                <span class="line-clamp-1 inline-block w-[150px] truncate font-bold">{{ headerName }}</span>
            </div>
        </template>
        <form-client :client="entity" @createUser="newUser" @updateUser="updateUser" @drawerData="onDrawerData" />
    </Drawer>

    <Button :icon="iconName" :label="label" size="small" :variant="variant ?? undefined" :raised="raised" @click="visible = true" />
</template>
