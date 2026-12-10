<script setup lang="ts">
import { Boxes } from '@lucide/vue';

withDefaults(
    defineProps<{
        title: string;
        description?: string;
    }>(),
    {
        description: 'Data akan muncul di sini setelah Anda menambahkannya.',
    },
);
</script>

<template>
    <div
        class="flex flex-col items-center justify-center rounded-xl border border-dashed px-6 py-12 text-center"
    >
        <div
            class="mb-3 flex size-12 items-center justify-center rounded-full bg-muted text-muted-foreground"
        >
            <Boxes class="size-6" />
        </div>
        <h3 class="text-base font-semibold">{{ title }}</h3>
        <p class="mt-1 max-w-md text-sm text-muted-foreground">
            {{ description }}
        </p>
        <div class="mt-4">
            <slot name="actions" />
        </div>
    </div>
</template>
