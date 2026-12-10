<script setup lang="ts">
defineProps<{
    modelValue?: string | null;
    placeholder?: string;
    rows?: number;
}>();

const emit = defineEmits<{
    (e: 'update:modelValue', value: string): void;
}>();

function onInput(event: Event): void {
    const target = event.target as HTMLTextAreaElement;
    emit('update:modelValue', target.value);
}
</script>

<template>
    <textarea
        :value="modelValue ?? ''"
        :rows="rows ?? 3"
        :placeholder="placeholder"
        class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
        @input="onInput"
    />
</template>
