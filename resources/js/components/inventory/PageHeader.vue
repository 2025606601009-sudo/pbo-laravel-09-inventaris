<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
    title: string;
    description?: string;
}>();

const visual = computed(() => {
    const context = `${props.title} ${props.description ?? ''}`.toLowerCase();

    if (context.includes('supplier') || context.includes('pemasok')) {
        return {
            eyebrow: 'Jaringan pemasok',
            image: 'https://images.unsplash.com/photo-1627309366653-2dedc084cdf1?auto=format&fit=crop&w=1500&q=80',
            overlay: 'from-blue-950/95 via-blue-900/80 to-blue-900/25',
            accent: 'text-sky-200',
        };
    }

    if (context.includes('laporan') || context.includes('rekap')) {
        return {
            eyebrow: 'Analisis persediaan',
            image: 'https://images.unsplash.com/photo-1581239125411-f5e754e060c4?auto=format&fit=crop&w=1500&q=80',
            overlay: 'from-violet-950/95 via-violet-900/80 to-violet-900/20',
            accent: 'text-violet-200',
        };
    }

    if (context.includes('transaksi') || context.includes('pergerakan')) {
        return {
            eyebrow: 'Arus barang',
            image: 'https://images.unsplash.com/photo-1724709162875-fe100dd0e04b?auto=format&fit=crop&w=1500&q=80',
            overlay: 'from-orange-950/95 via-orange-900/75 to-amber-900/20',
            accent: 'text-amber-200',
        };
    }

    if (context.includes('lokasi') || context.includes('gudang')) {
        return {
            eyebrow: 'Ruang penyimpanan',
            image: 'https://images.unsplash.com/photo-1749244768351-2726dc23d26c?auto=format&fit=crop&w=1500&q=80',
            overlay: 'from-indigo-950/95 via-indigo-900/80 to-sky-900/20',
            accent: 'text-sky-200',
        };
    }

    if (context.includes('kategori')) {
        return {
            eyebrow: 'Pengelompokan barang',
            image: 'https://images.unsplash.com/photo-1624831466206-5b15053baabb?auto=format&fit=crop&w=1500&q=80',
            overlay: 'from-rose-950/95 via-rose-900/80 to-orange-900/20',
            accent: 'text-rose-200',
        };
    }

    return {
        eyebrow: 'Katalog persediaan',
        image: 'https://images.unsplash.com/photo-1749244768351-2726dc23d26c?auto=format&fit=crop&w=1500&q=80',
        overlay: 'from-emerald-950/95 via-emerald-900/80 to-teal-900/20',
        accent: 'text-emerald-200',
    };
});
</script>

<template>
    <section
        v-if="title.toLowerCase() !== 'dashboard'"
        class="relative isolate overflow-hidden rounded-2xl border bg-slate-950 shadow-sm sm:rounded-3xl"
    >
        <img
            :src="visual.image"
            alt=""
            aria-hidden="true"
            class="absolute inset-0 -z-20 size-full object-cover"
            loading="lazy"
        />
        <div class="absolute inset-0 -z-10 bg-gradient-to-r" :class="visual.overlay" />
        <div class="relative flex min-h-44 flex-col justify-between gap-6 p-5 sm:min-h-52 sm:flex-row sm:items-end sm:p-8">
            <div class="max-w-2xl text-white">
                <p class="text-xs font-semibold uppercase tracking-[0.18em]" :class="visual.accent">
                    {{ visual.eyebrow }}
                </p>
                <h1 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">{{ title }}</h1>
                <p v-if="description" class="mt-2 max-w-xl text-sm leading-6 text-white/80">
                    {{ description }}
                </p>
            </div>
            <div v-if="$slots.actions" class="flex w-fit flex-wrap items-center gap-2 rounded-xl border border-white/70 bg-white/95 p-2 shadow-lg backdrop-blur">
                <slot name="actions" />
            </div>
        </div>
    </section>

    <div v-else class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight">{{ title }}</h1>
            <p v-if="description" class="mt-1 text-sm text-muted-foreground">{{ description }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2"><slot name="actions" /></div>
    </div>
</template>
