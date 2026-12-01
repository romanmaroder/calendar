<script setup lang="ts">
import { getFullname } from '@/composables/useFullname';
import { onMounted, PropType, ref, watch } from 'vue';
import { useMediaQuery } from '@vueuse/core';
import { ServiceGroup } from '@/types/models';
import FormGroup from '@/components/serviceGroups/FormGroup.vue';

interface Data {
    name?: string;
    surname?: string;
    avatar?: string;
}
const emit = defineEmits(['newGroup', 'updateGroup']);

const props = defineProps({
    iconName: {
        type: String,
        default: '',
    },
    label: {
        type: String,
        default: 'Add',
    },
    title: {
        type: String,
        default: 'New',
    },
    entity: {
        type: Object as PropType<ServiceGroup>,
        default() {
            return {};
        },
    },
    variant: {
        type: String as PropType<'outlined' | 'text' | 'link'>,
        validator(value: string) {
            return ['outlined', 'text', 'link'].includes(value);
        },
        default: null,
    },
    raised: {
        type: Boolean,
        default: false,
    },
});

const visible = ref(false);
const isLargeScreen = useMediaQuery('(min-width: 640px)');

watch(isLargeScreen, () => {
    visible.value = false;
});
const form = ref<Data>({});

const previewOfUserData = (data: Data) => {
    //console.log(data);
    return (form.value = {
        name: data.name,
        surname: data.surname,
    });
};

const newGroup = () => {
    emit('newGroup');
    visible.value = false;
};
const updateGroup = () => {
    emit('updateGroup');
    visible.value = false;
};
onMounted(() => {
    console.log('FormDrawer', props.entity);
});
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
                    image=""
                    shape="circle"
                    :icon="'pi pi-list'"
                    :pt="{
                        image: {
                            class: 'object-cover',
                        },
                    }"
                />
                <span v-if="form.name || form.surname" class="inline-block w-[150px] truncate font-bold">
                    {{ getFullname({ name: form.name, surname: form.surname }) }}
                </span>
                <span v-else-if="entity?.name" class="inline-block w-[150px] truncate font-bold">
                    {{ getFullname({ name: entity?.name }) }}
                </span>
                <span v-else class="line-clamp-1 inline-block w-[150px] font-bold">{{ title }}</span>
            </div>
        </template>
        <form-group :group="entity" @createGroup="newGroup" @updateGroup="updateGroup" @drawerData="previewOfUserData" />
    </Drawer>

    <Button :icon="iconName" :label="label" @click="visible = true" size="small" :variant="variant" :raised="raised" />
</template>
