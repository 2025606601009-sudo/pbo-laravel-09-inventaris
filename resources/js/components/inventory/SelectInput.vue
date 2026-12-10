<script setup lang="ts">
defineProps<{
    modelValue?: string | number | null;
    placeholder?: string;
}>();

const emit = defineEmits<{
    (e: 'update:modelValue', value: string): void;
}>();

function onChange(event: Event): void {
    const target = event.target as HTMLSelectElement;
    emit('update:modelValue', target.value);
}
</script>

<template>
    <select
        :value="modelValue ?? ''"
        class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
        @change="onChange"
    >
        <option value="">{{ placeholder ?? 'Pilih opsi' }}</option>
        <slot />
    </select>
</template>
