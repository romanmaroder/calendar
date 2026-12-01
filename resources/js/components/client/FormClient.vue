<!-- Форма создания/редактирования клиента.
     Уведомляет о создании/редактировании, отдаёт данные для превью (drawerData),
     держит расписание доступности в drawer с таблицей. -->
<script setup lang="ts">
import AvatarUploader from '@/components/AvatarUploader.vue';
import AvailabilityTable from '@/components/client/availability/AvailabilityTable.vue';
import InputError from '@/components/InputError.vue';
import InfoCard from '@/components/user/profile/InfoCard.vue';
import ProfileCard from '@/components/user/profile/ProfileCard.vue';
import { usePhoneMeta } from '@/composables/utils/phone/usePhoneMeta';
import { useDateField } from '@/composables/utils/useDateField';
import ProfileLayout from '@/layouts/profile/ProfileLayout.vue';
import type { ClientFormData } from '@/types/forms';
import type { ClientFormProps } from '@/types/pages';
import type { ClientTranslations } from '@/types/translations';
import { router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Checkbox from 'primevue/checkbox';
import DatePicker from 'primevue/datepicker';
import Drawer from 'primevue/drawer';
import FloatLabel from 'primevue/floatlabel';
import InputMask from 'primevue/inputmask';
import InputNumber from 'primevue/inputnumber';
import InputText from 'primevue/inputtext';
import Textarea from 'primevue/textarea';
import { useToast } from 'primevue/usetoast';
import { type ComputedRef, computed, inject, ref, watch } from 'vue';
import { route } from 'ziggy-js';
import { ClientAvailability } from '@/types';

const translations = inject<ComputedRef<ClientTranslations>>('translations');

const emit = defineEmits(['createUser', 'updateUser', 'drawerData']);

const props = withDefaults(defineProps<ClientFormProps>(), {
    client: null,
    availabilities: () => [],
});

const toast = useToast();

// FIX: общие классы вынесены — раньше одна и та же строка Tailwind
// повторялась в шаблоне 8 раз, при смене стиля пришлось бы править все 8
const fieldClass = 'w-full !rounded-none !border-0 !border-b-1 !bg-transparent !shadow-none';
const floatLabelClass = 'bg-transparent! font-light!';

const birthdayField = useDateField({
    initialValue: props.client?.birthday ?? null,
    format: 'local', // именно local для birthday
});

// FIX: типизация через ClientFormData — теперь form.errors.* и onError
// проверяются компилятором
const form = useForm<ClientFormData>({
    id: props.client?.id ?? '',
    avatar: props.client?.avatar ?? '',
    name: props.client?.name ?? '',
    surname: props.client?.surname ?? '',
    middleName: props.client?.middleName ?? '',
    phone: props.client?.phone ?? '',
    email: props.client?.email ?? '',
    birthday: birthdayField.formValue.value,
    comment: props.client?.comment ?? '',
    blacklist: props.client?.blacklist ?? false,
    prepayment: props.client?.prepayment ?? false,
    discount: props.client?.discount ?? null,
    source: props.client?.source ?? '',
    // Убраны total/records/created_at — read-only поля, ни один инпут их
    // не редактирует. Если бэкенд при put/post ждёт их в payload — верни.
});

/**
 * URL для превью: покрывает оба вида form.avatar —
 * путь из БД (после загрузки) и URL из пропса (после загрузки страницы,
 * если ресурс ещё отдаёт URL в поле avatar)
 */
const avatarForPreview = computed(() => {
    const value = form.avatar;
    if (!value) return '';
    if (/^https?:\/\//.test(value)) return value;
    return '/storage/' + value.replace(/^\/+/, '');
});

// FIX: был глубокий watch на всю форму — срабатывал на любой чих,
// включая подготовку form.birthday перед сабмитом. Слушаем только то,
// что реально уходит в превью drawer
watch(
    () => [form.name, form.surname, form.avatar] as const,
    ([name, surname]) => emit('drawerData', { name, surname, avatar:avatarForPreview.value }),
);

const onUpdateCropped = (value: string) => {
    form.avatar = value;
};

// --- Расписание: список от AvailabilityTable после CRUD-операций.
// Пока null — данные берём из пропсов, как только пришёл свежий список —
// показываем его. Актуально для drawer на мобильном разрешении,
// где пропа client со страницы Index нет ---
const refreshedAvailabilities = ref<ClientAvailability[] | null>(null);

const safeAvailabilities = computed<ClientAvailability[]>(() => {
    if (refreshedAvailabilities.value) {
        return refreshedAvailabilities.value;
    }
    if (!props.client?.id) return props.availabilities;

    return props.client.availabilities ?? props.availabilities ?? [];
});

// FIX: router.reload({ only: ['client'] }) не работает на мобильном разрешении —
// клиент редактируется в drawer, открытом со страницы Index, где пропа client нет,
// поэтому «перезагрузка» пропа ничего не обновляла.
// AvailabilityTable сам подтягивает свежие данные с сервера и передаёт их
// через событие saved — фиксируем их локально, и таблица в открытом drawer
// сразу показывает актуальные записи
function onAvailabilitySaved(list?: ClientAvailability[]) {
    if (Array.isArray(list)) {
        refreshedAvailabilities.value = list;
        return;
    }

    // Fallback: список не передан — перезагружаем проп client,
    // актуально для страницы Edit на десктопе
    refreshedAvailabilities.value = null;
    router.reload({
        only: ['client'],
        preserveScroll: true,
        preserveState: true,
    });
}

const tableDrawerVisible = ref(false);

const openSchedule = () => {
    tableDrawerVisible.value = true;
};

// --- Сохранение: единый набор опций для put и post ---
const submit = () => {
    // Перед отправкой убеждаемся, что в форме актуальное значение
    form.birthday = birthdayField.getPayloadValue();

    const options = {
        preserveScroll: true,
        onSuccess: () => {
            toast.add({
                severity: 'info',
                summary: 'Info',
                detail: form.id
                    ? `${form.name} ${translations?.toast?.update ?? ''}` //TODO ПЕРЕВОД
                    : `${form.name} ${form.surname}${translations?.toast?.create ?? ''}`, //TODO ПЕРЕВОД
                life: 3000,
            });
            emit(form.id ? 'updateUser' : 'createUser');
        },
        // FIX: был form.defaults() в onError у post — затирал всё введённое,
        // пользователь терял данные при ошибке валидации
        onError: (errors: Partial<Record<keyof ClientFormData, string>>) => {
            console.error(errors);
        },
    };

    if (form.id) {
        form.put(route('clients.update', { id: form.id }), options);
    } else {
        form.post(route('clients.store'), options);
    }
};

const onDeleteAvatar = () => {
    // FIX: у нового клиента удалять на бэке нечего — просто чистим поле.
    // Файл на диске останется: AvatarUploader удаляет его сам,
    // только если аватар существовал на сервере
    if (!form.id) {
        form.avatar = '';
        return;
    }

    form.put(route('clients.avatar', { client: form.id }), {
        preserveScroll: true,
        onSuccess: () => {
            toast.add({
                severity: 'info',
                summary: 'Info',
                detail: `${form.name} — update successfully.`,
                life: 3000,
            });
            form.avatar = '';
        },
        // FIX: было 'Validation Error' + errors — конкатенация с объектом
        // давала [object Object]; теперь показываем реальный текст ошибки
        onError: (errors) => {
            toast.add({
                severity: 'error',
                summary: 'Validation Error',
                detail: String(errors.avatar ?? Object.values(errors)[0] ?? ''),
                life: 2000,
            });
        },
    });
};

const cancel = () => {
    form.clearErrors();
    form.reset();
    router.visit(route('clients.index'), { preserveScroll: true });
};

const { meta, load } = usePhoneMeta('/clients/form-meta');
load();
</script>

<template>
    <form>
        <ProfileLayout>
            <template #left-center-column>
                <ProfileCard>
                    <div class="mb-2 space-y-4">
                        <AvatarUploader :avatar="form.avatar" @cropped="onUpdateCropped" @delete="onDeleteAvatar" />
                        <FloatLabel variant="on">
                            <InputText
                                id="name"
                                v-model="form.name"
                                autocomplete="off"
                                :class="fieldClass"
                                aria-labelledby="name"
                                size="small"
                                pattern="[A-Za-zА-Яа-яЁё\d\s.,\-]+"
                            />
                            <label for="name" :class="floatLabelClass">{{ translations?.label?.name }}</label>
                        </FloatLabel>
                        <InputError :message="form.errors.name" />
                        <FloatLabel variant="on">
                            <InputText
                                id="middleName"
                                v-model="form.middleName"
                                autocomplete="off"
                                :class="fieldClass"
                                aria-labelledby="middleName"
                                size="small"
                                pattern="[A-Za-zА-Яа-яЁё\d\s.,\-]+"
                            />
                            <label for="middleName" :class="floatLabelClass">{{ translations?.label?.middlename }}</label>
                        </FloatLabel>
                        <InputError :message="form.errors.middleName" />
                        <FloatLabel variant="on">
                            <InputText
                                id="surname"
                                v-model="form.surname"
                                autocomplete="off"
                                :class="fieldClass"
                                aria-labelledby="surname"
                                size="small"
                                pattern="[A-Za-zА-Яа-яЁё\d\s.,\-]+"
                            />
                            <label for="surname" :class="floatLabelClass">{{ translations?.label?.surname }}</label>
                        </FloatLabel>
                        <InputError :message="form.errors.surname" />
                    </div>
                </ProfileCard>
            </template>
            <template #right-center-column>
                <div class="mb-2 space-y-4">
                    <InfoCard title="">
                        <div class="space-y-4">
                            <FloatLabel variant="on">
                                <InputMask
                                    id="phone"
                                    v-model="form.phone"
                                    type="tel"
                                    :class="fieldClass"
                                    aria-labelledby="phone"
                                    size="small"
                                    :mask="meta?.phone_mask"
                                />
                                <label for="phone" :class="floatLabelClass">{{ meta?.phone_mask ?? translations?.label?.phone }}</label>
                            </FloatLabel>
                            <InputError :message="form.errors.phone" />
                            <FloatLabel variant="on">
                                <InputText
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    autocomplete="off"
                                    :class="fieldClass"
                                    aria-labelledby="email"
                                    size="small"
                                />
                                <label for="email" :class="floatLabelClass">{{ translations?.label?.email }}</label>
                            </FloatLabel>
                            <InputError :message="form.errors.email" />
                            <FloatLabel variant="on">
                                <DatePicker
                                    id="birthday"
                                    v-model="birthdayField.internalDate.value"
                                    dateFormat="yy-mm-dd"
                                    showIcon
                                    showButtonBar
                                    iconDisplay="input"
                                    size="small"
                                    aria-labelledby="birthday"
                                    :pt="{
                                        root: '!w-full',
                                        pcInputText: {
                                            root: {
                                                class: '!w-full !rounded-none !border-0 !border-b-1 !bg-transparent !shadow-none',
                                                style: { width: '100%' },
                                            },
                                            input: {
                                                class: 'inner-input',
                                                style: { fontWeight: '500' },
                                            },
                                        },
                                    }"
                                />
                                <label :class="floatLabelClass" for="birthday">{{ translations?.table?.birthday }}</label>
                            </FloatLabel>
                            <InputError :message="form.errors.birthday" />
                            <FloatLabel variant="on">
                                <InputText
                                    id="source"
                                    v-model="form.source"
                                    type="text"
                                    autocomplete="off"
                                    :class="fieldClass"
                                    aria-labelledby="source"
                                    size="small"
                                />
                                <label for="source" :class="floatLabelClass">{{ translations?.table?.source }}</label>
                            </FloatLabel>
                            <InputError :message="form.errors.source" />
                        </div>
                    </InfoCard>
                </div>
            </template>
            <template #center-column>
                <ProfileCard>
                    <div class="mb-2 space-y-4">
                        <FloatLabel variant="on">
                            <Textarea
                                id="comment"
                                v-model="form.comment"
                                rows="1"
                                cols="15"
                                autoResize
                                size="small"
                                :class="fieldClass"
                            />
                            <label :class="floatLabelClass" for="comment">{{ translations?.table?.comment }}</label>
                        </FloatLabel>
                        <InputError :message="form.errors.comment" />
                    </div>
                </ProfileCard>
            </template>
            <template #right-column>
                <ProfileCard>
                    <div class="mb-2 space-y-4">
                        <FloatLabel variant="on">
                            <InputNumber
                                v-model="form.discount"
                                inputId="percent"
                                :min="0"
                                :max="100"
                                suffix="%"
                                size="small"
                                aria-labelledby="discount"
                                :pt="{
                                    root: 'w-full!',
                                    pcInputText: {
                                        root: 'w-full! rounded-none! border-0! border-b-1! bg-transparent! shadow-none!',
                                    },
                                }"
                            />
                            <label :class="floatLabelClass" for="discount">{{ translations?.table?.discount }}</label>
                        </FloatLabel>
                        <InputError :message="form.errors.discount" />
                    </div>
                </ProfileCard>
                <ProfileCard>
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <Checkbox v-model="form.blacklist" inputId="blackList" name="blackList" size="small" binary />
                            <label for="blackList">{{ translations?.table?.blacklist }}</label>
                        </div>
                        <div class="flex items-center gap-2">
                            <Checkbox v-model="form.prepayment" inputId="alwaysPrepayment" name="prepayment" size="small" binary />
                            <label for="alwaysPrepayment">{{ translations?.table?.prepayment }}</label>
                        </div>
                    </div>
                </ProfileCard>
                <ProfileCard v-if="form.id">
                    <div class="flex flex-col items-stretch justify-center gap-2">
                        <Button
                            label="Расписание"
                            icon="pi pi-calendar"
                            size="small"
                            severity="info"
                            variant="outlined"
                            class="w-full cursor-pointer"
                            @click.prevent="openSchedule"
                        />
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
        <!-- Drawer с расписанием не закрывается после CRUD —
            остаётся открытым и показывает обновлённые данные (refresh в AvailabilityTable) -->
        <Drawer v-model:visible="tableDrawerVisible" :modal="true" position="full" class="!w-full">
            <template #header>
                <h3 class="text-lg font-bold text-gray-800">Расписание доступности</h3>
            </template>
            <div>
                <AvailabilityTable :availabilities="safeAvailabilities" :client-id="form.id" @saved="onAvailabilitySaved" />
            </div>
        </Drawer>
    </form>
</template>
