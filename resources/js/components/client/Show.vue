<script setup lang="ts">
import FinanceCard from '@/components/client/profile/FinanceCard.vue';
import InfoCard from '@/components/client/profile/InfoCard.vue';
import ProfileCard from '@/components/client/profile/ProfileCard.vue';
import { useFullname } from '@/composables/useFullname';
import { Client } from '@/types';
import { computed, ref, watch } from 'vue';
import ProfileLayout from '@/layouts/profile/ProfileLayout.vue';
import { useScreenSize } from '@/composables/useScreenSize';

interface Props {
    /** Карточка клиента: обязательна — без неё drawer не имеет смысла */
    entity: Client;
    iconName?: string;
    label?: string;
    variant?: 'outlined' | 'text' | 'link';
}

// FIX: type-based props вместо runtime-объекта с PropType и валидатором:
// literal-тип variant проверяет TS, валидатор не нужен;
// route удалён — объявлен, но нигде не используется
const props = defineProps<Props>();

const { getFullname } = useFullname();

const visible = ref(false);

const { isLargeScreen } = useScreenSize();

// При переходе через брейкпоинт закрываем открытый drawer:
// мобильный drawer на десктопе не показывается (класс sm:hidden)
watch(isLargeScreen, () => {
    visible.value = false;
});

// FIX: добавлена защита от деления на ноль — раньше при records === 0
// возвращался Infinity, а не null
const aov = computed<number | null>(() => {
    const { total, records } = props.entity;
    if (typeof total === 'number' && typeof records === 'number' && records > 0) {
        return Math.trunc(total / records);
    }
    // FIXME подумать над логикой расчёта среднего чека. Может перенести в другое место
    return null;
});

// FIX: шаблон теперь гарантированно работает: entity обязательна,
// обращения props.entity.* без ?. корректны
</script>

<template>
    <Drawer
        v-model:visible="visible"
        :header="getFullname({ name: props.entity.name, surname: props.entity.surname })"
        :blockScroll="true"
        position="bottom"
        closeIcon="pi pi-chevron-down"
        :pt="{
            root: {
                class: 'sm:hidden! h-[100%]!',
            },
            content: {
                class: 'p-0!',
            },
            mask: {
                class: 'sm:hidden!',
            },
            header: {
                class: '!py-[0.5rem] ![text-shadow:_0.5px_0.5px_2px_rgba(0,0,0,0.5)]',
            },
            title: {
                class: '!text-lg',
            },
        }"
    >
        <ProfileLayout>
            <template #center-column>
                <ProfileCard :client="props.entity" />
                <InfoCard :client="props.entity" class="mt-2" />

                <FinanceCard title="Доходность" :data="{ total: props.entity.total, records: props.entity.records, aov: aov }" class="mt-2" />
            </template>
        </ProfileLayout>
        <!--        Если нужно отображение записей на мобильном разрешении, раскомментируй эту строку, а блок выше удали
              <ClientProfile :client="props.entity" />-->
    </Drawer>
    <Button @click="visible = true" :icon="iconName" :label="label" size="small" :variant="variant" />
</template>
