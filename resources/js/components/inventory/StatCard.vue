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

const iconClasses: Record<string, string> = {
    default: 'bg-sky-50 text-sky-700 dark:bg-sky-950/50 dark:text-sky-300',
    success: 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300',
    warning: 'bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300',
    danger: 'bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300',
};

function iconClass(tone: string, title: string): string {
    if (tone !== 'default') return iconClasses[tone] ?? iconClasses.default;

    const label = title.toLowerCase();
    if (label.includes('supplier')) return 'bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300';
    if (label.includes('kategori')) return 'bg-violet-50 text-violet-700 dark:bg-violet-950/50 dark:text-violet-300';
    if (label.includes('kuantitas') || label.includes('stok')) return 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300';
    if (label.includes('transaksi')) return 'bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300';
    return iconClasses.default;
}

function borderClass(tone: string, title: string): string {
    if (tone === 'warning') return 'border-t-2 border-t-amber-400';
    if (tone === 'danger') return 'border-t-2 border-t-rose-400';
    if (tone === 'success') return 'border-t-2 border-t-emerald-400';

    const label = title.toLowerCase();
    if (label.includes('supplier')) return 'border-t-2 border-t-amber-400';
    if (label.includes('kategori')) return 'border-t-2 border-t-violet-400';
    if (label.includes('kuantitas') || label.includes('stok')) return 'border-t-2 border-t-emerald-400';
    if (label.includes('transaksi')) return 'border-t-2 border-t-rose-400';
    return 'border-t-2 border-t-sky-400';
}
</script>

<template>
    <div class="group rounded-xl border bg-card p-5 shadow-xs transition duration-200 hover:-translate-y-0.5 hover:shadow-md" :class="borderClass(tone, title)">
        <div class="flex items-start justify-between gap-3">
            <p class="text-sm font-medium text-muted-foreground">{{ title }}</p>
            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl transition group-hover:scale-105" :class="iconClass(tone, title)">
                <slot name="icon" />
            </span>
        </div>
        <p class="mt-3 text-3xl font-semibold tracking-tight" :class="toneClasses[tone]">
            {{ value }}
        </p>
        <p v-if="description" class="mt-1 text-xs text-muted-foreground">
            {{ description }}
        </p>
    </div>
</template>
