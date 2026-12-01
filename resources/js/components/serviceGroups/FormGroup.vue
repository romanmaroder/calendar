<!-- resources/js/Pages/ServiceGroups/Form.vue -->

<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import ProfileCard from '@/components/user/profile/ProfileCard.vue';
import ProfileLayout from '@/layouts/profile/ProfileLayout.vue';
import type { ServiceGroupFormData, ServiceGroupsFormProps } from '@/types/models';
import { GroupTranslations } from '@/types/translations';
import { router, useForm } from '@inertiajs/vue3';
import { useToast } from 'primevue/usetoast';
import { inject, onMounted, watch } from 'vue';

const translations = inject<GroupTranslations>('translations');

const emit = defineEmits(['createGroup', 'updateGroup', 'drawerData']);

const props = defineProps<ServiceGroupsFormProps>();

const toast = useToast();

const isEdit = Boolean(props.group?.id);

const form = useForm<ServiceGroupFormData>({
    name: props.group?.name ?? '',
    sort_order: props.group?.sort_order ?? 0,
});

watch(form, () => {
    emit('drawerData', { name: form.name });
});

// ИСПРАВЛЕНО: маршруты без /api/ — Inertia отправит на web-контроллер,
// который вернёт редирект, а не JSON.
function submit(): void {
    if (isEdit && props) {
        form.put(route('service-groups.update', { id: props.group?.id }), {
            preserveScroll: true,
            onSuccess: function () {
                toast.add({
                    severity: 'info',
                    summary: 'Info',
                    detail: form.name + ' ' + translations?.toast?.update,
                    life: 3000,
                });
                emit('updateGroup');
            },
            onError: function (errors) {
                console.error(errors);
                /*toast.add({
                    severity: 'error',
                    summary: 'Validation Error' + errors,
                    life: 2000,
                });*/
            },
        });
    } else {
        form.post(route('service-groups.store'), {
            preserveScroll: true,
            onSuccess: function () {
                toast.add({
                    severity: 'info',
                    summary: 'Info',
                    detail: form.name + ' ' + translations?.toast?.create,
                    life: 3000,
                });
                emit('createGroup');
            },
            onError: function (errors) {
                console.error(errors);
            },
        });
    }
}

const cancel = () => {
    form.clearErrors();
    form.reset();
    router.visit(route('service-groups.index'), { preserveScroll: true });
};
onMounted(() => {
    console.log('Component mounted.', translations);
    console.log('PROPS.', props.group?.id);
    console.log('isEdit.', isEdit);
});
</script>

<template>
    <form @submit.prevent="submit" class="space-y-4">
        <ProfileLayout>
            <template #center-column>
                <ProfileCard>
                    <div class="mb-2 space-y-4">
                        <FloatLabel variant="on" class="">
                            <InputText
                                id="name"
                                v-model="form.name"
                                autocomplete="off"
                                class="w-full !rounded-none !border-0 !border-b-1 !bg-transparent !shadow-none"
                                aria-labelledby="name"
                                size="small"
                                pattern="/^[A-Za-zА-Яа-яЁё\d\s.,\-]+$/"
                            />
                            <label for="name" class="bg-transparent! font-light!">{{ translations?.label?.name }}</label>
                        </FloatLabel>
                        <InputError :message="form.errors.name" />
                    </div>
                </ProfileCard>
                <ProfileCard>
                    <div class="mb-2 space-y-4">
                        <FloatLabel variant="on">
                            <InputNumber
                                id="sort_order"
                                v-model="form.sort_order"
                                inputId="minmax-buttons"
                                mode="decimal"
                                showButtons
                                :min="0"
                                :max="100"
                                fluid
                                :pt="{
                                    pcInputText: { root: 'w-full !rounded-none !border-0 !border-b-1 !bg-transparent !shadow-none' },
                                }"
                            />
                            <p class="mt-1 text-xs text-gray-500">{{ translations?.prompt}}</p>
                            <label class="bg-transparent! font-light!" for="sort_order">{{ translations?.label?.sort_order }}</label>
                        </FloatLabel>
                    </div>
                </ProfileCard>
                <ProfileCard>
                    <div class="flex flex-col items-stretch justify-center gap-2 sm:flex-row sm:justify-end md:justify-center">
                        <Button size="small" :disabled="form.processing" class="cursor-pointer" @click.prevent="submit" raised>
                            {{ form.processing ? translations?.button?.saving : translations?.button?.save }}
                        </Button>
                        <Button size="small" severity="secondary" @click.prevent="cancel" class="cursor-pointer" raised>
                            {{ translations?.button?.cancel }}
                        </Button>
                    </div>
                </ProfileCard>
            </template>
        </ProfileLayout>
    </form>
</template>
