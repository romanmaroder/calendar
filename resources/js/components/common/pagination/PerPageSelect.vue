<script setup lang="ts">
export type PerPageValue = number | 'all';

export interface PerPageOption {
    label: string;
    value: PerPageValue;
}

interface Props {
    modelValue: PerPageValue;
    options?: PerPageOption[];
    ariaLabel?: string;
}

withDefaults(defineProps<Props>(), {
    options: () => [
        { label: '1', value: 1 },
        { label: '5', value: 5 },
        { label: '10', value: 10 },
        { label: '20', value: 20 },
        { label: '50', value: 50 },
        { label: 'Все', value: 'all' },
    ],
});

const emit = defineEmits<{
    'update:modelValue': [value: PerPageValue];
}>();
</script>

<template>
    <Select
        :model-value="modelValue"
        :options="options"
        option-label="label"
        option-value="value"
        size="small"
        class="w-22"
        :aria-label="ariaLabel"
        @update:model-value="(value) => emit('update:modelValue', value)"
    />
</template>
