<!-- AvatarUploader: загрузка аватара с кропом и контекстным меню.
     Десктоп — ПКМ, мобильные — удержание. Замена: новый файл грузится,
     старый удаляется только после успешной загрузки нового —
     при отмене выбора или ошибке старый аватар не теряется. -->
<!--<script setup lang="ts">
import AvatarCropper from '@sakhnovkrg/vue-avatar-cropper';
import '@sakhnovkrg/vue-avatar-cropper/dist/index.css';
import axios from 'axios';
import { route } from 'ziggy-js';
import Avatar from 'primevue/avatar';
import ContextMenu from 'primevue/contextmenu';
import Message from 'primevue/message';
import Slider from 'primevue/slider';
import { computed, ref, watch } from 'vue';

interface Props {
    /** Аватар из БД: путь или полный URL */
    avatar?: string | null;
}

const props = defineProps<Props>();

const emit = defineEmits<{
    (e: 'cropped', value: string): void;
    (e: 'delete'): void;
}>();

const croppedImage = ref('');
const previewImage = ref('');
const url = ref('');
const path = ref(props.avatar || '');

/** Путь аватара до загрузки нового; удаляется после успешной замены */
const previousPath = ref('');

const cropper = ref<InstanceType<typeof AvatarCropper>>();
const fileInput = ref<HTMLInputElement>();
const zoomValue = ref(0);
const ctxCropper = ref();
const ctxAvatar = ref();

const hasAvatar = computed(() => Boolean(path.value || url.value));

/**
 * path приходит в трёх видах:
 * http://host/storage/avatars/x.png — полный URL из БД,
 * /storage/avatars/x.png — Storage::url без домена,
 * avatars/x.png — чистый путь с диска.
 * Возвращает путь на диске для destroy; кодирует его Ziggy.
 */
const rawPath = computed(() => {
    const raw = path.value || '';
    const match = raw.match(/\/storage\/(.+)$/);
    return match ? match[1] : raw.replace(/^\/+/, '');
});

watch(zoomValue, (newValue, oldValue) => {
    if (!cropper.value) return;

    if (newValue > oldValue) {
        cropper.value.zoomIn();
    } else {
        cropper.value.zoomOut();
    }
});

const crop = (cropped: string) => {
    croppedImage.value = cropped;
    previewImage.value = '';
};

// Загрузка запускается только когда кроп реально готов
watch(croppedImage, (value) => {
    if (value) {
        uploadCropper();
        zoomValue.value = 0;
    }
});

const openFileDialog = () => {
    fileInput.value?.click();
};

const onFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];

    if (file && cropper.value) {
        cropper.value.loadImage(file);
        previewImage.value = URL.createObjectURL(file);
        target.value = '';
    }
};

/** Удаление файла по готовому пути на диске */
const deleteFile = (filePath: string) => {
    axios
        .delete(route('avatars.destroy', { path: filePath }))
        .catch((error) => console.log(error.response?.data?.message));
};

const uploadCropper = () => {
    // Запоминаем текущий аватар ДО загрузки нового
    previousPath.value = path.value ? rawPath.value : '';

    const formData = new FormData();
    formData.append('fileInput', croppedImage.value);

    axios
        .post(route('avatars.upload'), formData)
        .then((res) => {
            path.value = res.data.path;
            url.value = res.data.url;
            emit('cropped', res.data.path);

            // Старый файл удаляем ПОСЛЕ успешной загрузки нового
            if (previousPath.value) {
                const oldPath = previousPath.value;
                previousPath.value = '';
                deleteFile(oldPath);
            }
        })
        .catch((error) => {
            previousPath.value = '';
            console.log(error.response?.data?.message);
        });
};

const removeAvatar = () => {
    croppedImage.value = '';
    previewImage.value = '';
    url.value = '';
    path.value = '';

    if (fileInput.value) {
        fileInput.value.value = '';
    }

    emit('cropped', '');
};

const deleteCropper = () => {
    axios
        .delete(route('avatars.destroy', { path: rawPath.value }))
        .then(() => {
            removeAvatar();
            emit('delete');
        })
        .catch((error) => console.log(error.response?.data?.message));
};

// cropImage вызывает событие cropped асинхронно —
// загрузку запускает watch на croppedImage
const saveCrop = () => {
    cropper.value?.cropImage();
};

const resetZoom = () => {
    cropper.value?.resetZoom();
    zoomValue.value = 0;
};

const showMenuCropper = (event: Event) => {
    ctxCropper.value.show(event);
};

const showMenuAvatar = (event: Event) => {
    if (hasAvatar.value) {
        ctxAvatar.value.show(event);
    }
};

const menuCropper = [
    { label: 'Crop and Save', icon: 'pi pi-save', command: saveCrop },
    { label: 'Reset Zoom', icon: 'pi pi-search-minus', command: resetZoom },
    { label: 'Reset', icon: 'pi pi-trash', command: removeAvatar },
];

const menuAvatar = [
    { label: 'Remove avatar', icon: 'pi pi-trash', command: deleteCropper },
];
</script>-->
<script setup lang="ts">
import AvatarCropper from '@sakhnovkrg/vue-avatar-cropper';
import '@sakhnovkrg/vue-avatar-cropper/dist/index.css';
import axios from 'axios';
import { route } from 'ziggy-js';
import Avatar from 'primevue/avatar';
import ContextMenu from 'primevue/contextmenu';
import Message from 'primevue/message';
import Slider from 'primevue/slider';
import { computed, ref, watch } from 'vue';

interface Props {
    /** Аватар из БД: путь или полный URL */
    avatar?: string | null;
}

const props = defineProps<Props>();

const emit = defineEmits<{
    (e: 'cropped', value: string): void;
    (e: 'delete'): void;
}>();

const croppedImage = ref('');
const previewImage = ref('');
const url = ref('');

/**
 * Относительный путь на диске: "avatars/x.png".
 * Единственный источник истины: инициализируется из пропа,
 * обновляется ответом upload. Наружу (cropped) уходит именно он.
 */
const path = ref('');

// FIX: раньше path инициализировался как props.avatar как есть —
// полный URL из БД попадал в путь. Теперь вход нормализуется:
// "http://host/storage/avatars/x.png" | "/storage/avatars/x.png" → "avatars/x.png"
path.value = (() => {
    const raw = props.avatar || '';
    const match = raw.match(/\/storage\/(.+)$/);
    return match ? match[1] : raw.replace(/^\/+/, '');
})();

/** Путь аватара до загрузки нового; удаляется после успешной замены */
const previousPath = ref('');

// FIX: раньше отображение шло через path, который мог быть и путём, и URL.
// Теперь path — только для БД/destroy, displayUrl — только для рендера.
// Относительный путь → "/storage/..." от корня текущего хоста:
// работает и на myproject.loc, и на 192.168.0.110 без правок БД
const displayUrl = computed(() => {
    if (url.value) return url.value; // свежезагруженный — URL с бэкенда
    if (!path.value) return '';

    // страховка от старых записей с полным URL в БД
    if (/^https?:\/\//.test(path.value)) return path.value;

    return '/storage/' + path.value.replace(/^\/+/, '');
});

const cropper = ref<InstanceType<typeof AvatarCropper>>();
const fileInput = ref<HTMLInputElement>();
const zoomValue = ref(0);
const ctxCropper = ref();
const ctxAvatar = ref();

// FIX: критерий наличия аватара — только нормализованный path
const hasAvatar = computed(() => Boolean(path.value));

// FIX: раньше rawPath разбирал три вида входа; теперь path всегда
// нормализован, метод — чистая страховка от слешей на краях
const rawPath = computed(() => path.value.replace(/^\/+/, ''));

watch(zoomValue, (newValue, oldValue) => {
    if (!cropper.value) return;

    if (newValue > oldValue) {
        cropper.value.zoomIn();
    } else {
        cropper.value.zoomOut();
    }
});

const crop = (cropped: string) => {
    croppedImage.value = cropped;
    previewImage.value = '';
};

// Загрузка запускается только когда кроп реально готов
watch(croppedImage, (value) => {
    if (value) {
        uploadCropper();
        zoomValue.value = 0;
    }
});

const openFileDialog = () => {
    fileInput.value?.click();
};

const onFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];

    if (file && cropper.value) {
        cropper.value.loadImage(file);
        previewImage.value = URL.createObjectURL(file);
        target.value = '';
    }
};

/** Удаление файла по готовому пути на диске */
const deleteFile = (filePath: string) => {
    axios
        .delete(route('avatars.destroy', { path: filePath }))
        .catch((error) => console.log(error.response?.data?.message));
};

const uploadCropper = () => {
    // Запоминаем текущий аватар ДО загрузки нового
    previousPath.value = path.value;

    const formData = new FormData();
    formData.append('fileInput', croppedImage.value);

    axios
        .post(route('avatars.upload'), formData)
        .then((res) => {
            path.value = res.data.path;
            url.value = res.data.url;

            // FIX: было emit('cropped', url.value) — полный URL уходил
            // в форму и сохранялся в БД. Теперь уходит путь
            emit('cropped', res.data.path);

            // Старый файл удаляем ПОСЛЕ успешной загрузки нового
            if (previousPath.value) {
                const oldPath = previousPath.value;
                previousPath.value = '';
                deleteFile(oldPath);
            }
        })
        .catch((error) => {
            previousPath.value = '';
            console.log(error.response?.data?.message);
        });
};

const removeAvatar = () => {
    croppedImage.value = '';
    previewImage.value = '';
    url.value = '';
    path.value = '';

    if (fileInput.value) {
        fileInput.value.value = '';
    }

    emit('cropped', '');
};

const deleteCropper = () => {
    axios
        .delete(route('avatars.destroy', { path: rawPath.value }))
        .then(() => {
            removeAvatar();
            emit('delete');
        })
        .catch((error) => console.log(error.response?.data?.message));
};

// cropImage вызывает событие cropped асинхронно —
// загрузку запускает watch на croppedImage
const saveCrop = () => {
    cropper.value?.cropImage();
};

const resetZoom = () => {
    cropper.value?.resetZoom();
    zoomValue.value = 0;
};

const showMenuCropper = (event: Event) => {
    ctxCropper.value.show(event);
};

const showMenuAvatar = (event: Event) => {
    if (hasAvatar.value) {
        ctxAvatar.value.show(event);
    }
};

const menuCropper = [
    { label: 'Crop and Save', icon: 'pi pi-save', command: saveCrop },
    { label: 'Reset Zoom', icon: 'pi pi-search-minus', command: resetZoom },
    { label: 'Reset', icon: 'pi pi-trash', command: removeAvatar },
];

const menuAvatar = [
    { label: 'Remove avatar', icon: 'pi pi-trash', command: deleteCropper },
];
</script>

<template>
    <div class="max-w-md justify-self-center">
        <div class="flex flex-col items-center gap-4">
            <div class="group cursor-pointer" @click="openFileDialog">
                <div @contextmenu.prevent="showMenuAvatar" class="mobile-area">
                    <Avatar
                        v-if="!previewImage"
                        :image="croppedImage ? croppedImage : displayUrl"
                        :icon="!croppedImage && !path ? 'pi pi-camera' : undefined"
                        size="xlarge"
                        :class="{ 'h-full! w-full! !shadow-none': croppedImage || path }"
                        class="border-4 border-transparent shadow-[0_3px_1px_-2px_rgba(0,_0,_0,_0.2),_0_2px_2px_0_rgba(0,_0,_0,_0.14),_0_1px_5px_0_rgba(0,_0,_0,_0.12)] transition-all duration-300 group-hover:border-blue-500"
                        :pt="{
                            image: 'max-w-[64px] max-h-[64px] rounded-md shadow-[0_3px_1px_-2px_rgba(0,_0,_0,_0.2),_0_2px_2px_0_rgba(0,_0,_0,_0.14),_0_1px_5px_0_rgba(0,_0,_0,_0.12)]',
                        }"
                    />
                    <ContextMenu ref="ctxAvatar" :model="menuAvatar" />
                </div>
            </div>
        </div>

        <input
            ref="fileInput"
            name="fileInput"
            type="file"
            accept="image/*"
            @change="onFileChange"
            class="hidden"
        />

        <div v-show="previewImage" class="flex w-[200px] flex-col gap-4 sm:max-w-[150px]">
            <div @contextmenu.prevent="showMenuCropper" class="mobile-area">
                <AvatarCropper
                    ref="cropper"
                    :output-size="512"
                    :show-grid="true"
                    :show-circle="false"
                    @cropped="crop"
                    class="shadow-[0_3px_1px_-2px_rgba(0,_0,_0,_0.2),_0_2px_2px_0_rgba(0,_0,_0,_0.14),_0_1px_5px_0_rgba(0,_0,_0,_0.12)]"
                />
                <ContextMenu ref="ctxCropper" :model="menuCropper" />
                <Message
                    class="mt-2"
                    severity="secondary"
                    variant="simple"
                    :pt="{ text: 'text-center w-full' }"
                >Hold for 2sec</Message>
            </div>
            <div class="zoom-control mb-2">
                <Slider v-model="zoomValue" :min="0" :max="10" :step="1" class="zoom-slider" />
            </div>
        </div>
    </div>
</template>
