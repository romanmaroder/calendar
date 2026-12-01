<!--Contains a form for creating/editing a branch.
Notifies the branch about creation/editing and returns the data for display in the preview.-->
<script setup lang="ts">
import AvatarUploader from '@/components/AvatarUploader.vue';
import InputError from '@/components/InputError.vue';
import InfoCard from '@/components/branch/profile/InfoCard.vue';
import ProfileCard from '@/components/branch/profile/ProfileCard.vue';
import ProfileLayout from '@/layouts/profile/ProfileLayout.vue';
import { Branch, Company } from '@/types';
import { router, useForm } from '@inertiajs/vue3';
import { useToast } from 'primevue/usetoast';
import { inject, PropType, ref, Ref, watch } from 'vue';
import { usePhoneMeta } from '@/composables/utils/phone/usePhoneMeta';
import { BranchTranslations } from '@/types/translations';
import { route } from 'ziggy-js';

const emit = defineEmits(['createBranch', 'updateBranch', 'drawerData']);

// 1. Получаем из дерева (может быть undefined)
const rawCompanies = inject('companies') as Ref<Company[]> | undefined;

// 2. Делаем безопасный ref. Если inject вернул undefined — будет пустой массив
const companies = rawCompanies ?? ref<Company[]>([]);

const translations = inject<BranchTranslations>('translations');

const props = defineProps({
    branch: Object as PropType<Branch | null>,
});

const toast = useToast();

const form = useForm({
    id: props.branch?.id ?? '',
    name: props.branch?.name ?? '',
    phone: props.branch?.phone ?? '',
    description: props.branch?.description ?? '',
    contact: props.branch?.contact ?? '',
    avatar: props.branch?.avatar ?? '',
    status: props.branch?.status ?? false,
    company_id: props.branch?.company_id ?? null,
    created_at: props.branch?.created_at ?? '',
});

watch(form, () => {
    emit('drawerData', { name: form.name, avatar: form.avatar });
});

const { meta, load } = usePhoneMeta('/branch/form-meta');

// Когда меняется компания — запрашиваем новую маску и сбрасываем телефон
watch(
    () => form.company_id,
    async (newCompanyId) => {
        if (!newCompanyId) {
            form.reset('phone');
            meta.value = null;
            return;
        }

        await load({ company_id: newCompanyId });
        form.reset('phone'); // обязательно сбрасываем: маска изменилась
    },
);

load({ company_id: form.company_id });

const onUpdateCropped = (value: string) => {
    form.avatar = value;
    console.log('FORM ' + form.avatar, 'URL ' + value);
};
const submit = () => {
    if (form.id) {
        form.put(route('branch.update', { id: form.id }), {
            preserveScroll: true,
            onSuccess: function () {
                toast.add({
                    severity: 'info',
                    summary: 'Info',
                    detail: form.name + translations?.toast?.update,
                    life: 3000,
                });
                emit('updateBranch');
            },
            onError: function (errors) {
                console.log(errors);
                /*toast.add({
                    severity: 'error',
                    summary: 'Validation Error' + errors,
                    life: 2000,
                });*/
            },
        });
    } else {
        form.post(route('branch.store'), {
            preserveScroll: true,
            onSuccess: function () {
                toast.add({
                    severity: 'info',
                    summary: 'Info',
                    detail: form.name + translations?.toast?.create,
                    life: 3000,
                });
                emit('createBranch');
            },
            onFinish: function () {
                //form.reset();
            },
            onError: function (errors) {
                console.log(errors);
                /*toast.add({
                    severity: 'error',
                    summary: 'Validation Error' + errors,
                    //detail: showErrors(errors),
                    life: 2000,
                });*/
                form.defaults();
            },
        });
    }
};
const onDeleteAvatar = () => {
    if (form.id) {
        form.put(route('branch.avatar', { id: form.id }), {
            preserveScroll: true,
            onSuccess: function () {
                toast.add({
                    severity: 'info',
                    summary: 'Info',
                    detail: form.name + translations?.toast?.update,
                    life: 3000,
                });
                form.avatar = '';
            },
            onError: function (errors) {
                toast.add({
                    severity: 'error',
                    summary: 'Validation Error' + errors,
                    life: 2000,
                });
            },
        });
    }
};

const cancel = () => {
    form.clearErrors();
    form.reset();
    router.visit(route('branch.index'),{preserveScroll: true});
};
</script>

<template>
    <form>
        <ProfileLayout>
            <template #left-center-column>
                <ProfileCard>
                    <div class="mb-2 space-y-4">
                        <AvatarUploader :avatar="form.avatar" @cropped="onUpdateCropped" @delete="onDeleteAvatar" />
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
            </template>
            <template #right-center-column>
                <div class="mb-2 space-y-4">
                    <InfoCard title="">
                        <div class="flex flex-col flex-wrap space-y-4">
                            <div class="">
                                <FloatLabel variant="on" class="">
                                    <InputText
                                        id="contact"
                                        v-model="form.contact"
                                        autocomplete="off"
                                        class="w-full !rounded-none !border-0 !border-b-1 !bg-transparent !shadow-none"
                                        aria-labelledby="contact"
                                        size="small"
                                        pattern="/^[A-Za-zА-Яа-яЁё\d\s.,\-]+$/"
                                    />
                                    <label for="name" class="bg-transparent! font-light!">{{ translations?.label?.contact }}</label>
                                </FloatLabel>
                                <InputError :message="form.errors.contact" />
                            </div>
                            <div>
                                <FloatLabel variant="on" class="">
                                    <Select
                                        v-model="form.company_id"
                                        id="company"
                                        optionLabel="name"
                                        :options="companies"
                                        option-value="id"
                                        class="w-full !rounded-none !border-0 !border-b-1 !bg-transparent !shadow-none"
                                        aria-labelledby="company"
                                        size="small"
                                        fluid
                                    />
                                    <label for="company" class="bg-transparent! font-light!">{{ translations?.label?.company }}</label>
                                </FloatLabel>
                                <InputError :message="form.errors.company_id" />
                            </div>

                            <div>
                                <FloatLabel variant="on">
                                    <InputMask
                                        id="phone"
                                        v-model="form.phone"
                                        type="tel"
                                        class="w-full !rounded-none !border-0 !border-b-1 !bg-transparent !shadow-none"
                                        aria-labelledby="phone"
                                        size="small"
                                        :mask="meta?.phone_mask"
                                        :aria-autocomplete="form.phone"
                                    />
                                    <label for="phone" class="bg-transparent! font-light!">{{
                                        meta?.phone_mask ?? translations?.label?.phone
                                    }}</label>
                                </FloatLabel>
                                <InputError :message="form.errors.phone" />
                            </div>
                            <div class="flex items-center gap-2">
                                <Checkbox v-model="form.status" inputId="status" name="status" size="small" binary />
                                <label for="active"> {{ translations?.label?.status }} </label>
                            </div>
                        </div>
                    </InfoCard>
                </div>
            </template>
            <template #center-column>
                <ProfileCard>
                    <div class="mb-2 space-y-4">
                        <FloatLabel variant="on">
                            <Textarea
                                id="description"
                                v-model="form.description"
                                rows="1"
                                cols="15"
                                autoResize
                                size="small"
                                class="w-full !rounded-none !border-0 !border-b-1 !bg-transparent !shadow-none"
                            />
                            <label class="bg-transparent! font-light!" for="description">{{ translations?.label?.description }}</label>
                        </FloatLabel>
                        <InputError :message="form.errors.description" />
                    </div>
                </ProfileCard>
            </template>
            <template #right-column>
                <ProfileCard>
                    <div class="flex flex-col items-stretch justify-center gap-2 sm:flex-row sm:justify-end md:justify-center">
                        <Button size="small" :disabled="form.processing" class="cursor-pointer" @click.prevent="submit" raised>
                            {{ form.processing ? translations?.button.saving : translations?.button.save }}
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
