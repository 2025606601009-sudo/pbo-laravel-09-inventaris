<script setup lang="ts">
defineProps<{
    label: string;
    for?: string;
    error?: string;
    required?: boolean;
}>();
</script>

<template>
    <div class="grid gap-2">
        <label :for="$props.for" class="text-sm font-medium">
            {{ label }}
            <span v-if="required" class="text-red-500">*</span>
        </label>
        <slot />
        <p v-if="error" class="text-sm text-red-600 dark:text-red-400">
            {{ error }}
        </p>
    </div>
</template>
