<script setup lang="ts">
withDefaults(
    defineProps<{
        title: string;
        value: string | number;
        description?: string;
        tone?: 'default' | 'success' | 'warning' | 'danger';
    }>(),
    {
        tone: 'default',
    },
);

const toneClasses: Record<string, string> = {
    default: 'text-foreground',
    success: 'text-emerald-600 dark:text-emerald-400',
    warning: 'text-amber-600 dark:text-amber-400',
    danger: 'text-red-600 dark:text-red-400',
};
</script>

<template>
    <div class="rounded-xl border bg-card p-5 shadow-xs">
        <div class="flex items-start justify-between gap-3">
            <p class="text-sm font-medium text-muted-foreground">{{ title }}</p>
            <slot name="icon" />
        </div>
        <p class="mt-3 text-3xl font-semibold tracking-tight" :class="toneClasses[tone]">
            {{ value }}
        </p>
        <p v-if="description" class="mt-1 text-xs text-muted-foreground">
            {{ description }}
        </p>
    </div>
</template>
