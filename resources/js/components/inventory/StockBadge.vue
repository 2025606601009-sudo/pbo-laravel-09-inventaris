<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
    stock: number;
    minimum: number;
}>();

const status = computed(() => {
    if (props.stock <= 0) {
        return 'Habis';
    }

    if (props.stock <= props.minimum) {
        return 'Menipis';
    }

    return 'Aman';
});

const classes = computed(() => {
    if (status.value === 'Habis') {
        return 'border-red-200 bg-red-50 text-red-700 dark:border-red-900/60 dark:bg-red-950/40 dark:text-red-300';
    }

    if (status.value === 'Menipis') {
        return 'border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-300';
    }

    return 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-900/60 dark:bg-emerald-950/40 dark:text-emerald-300';
});
</script>

<template>
    <span
        class="inline-flex items-center rounded-full border px-2 py-0.5 text-xs font-medium"
        :class="classes"
    >
        {{ status }}
    </span>
</template>
