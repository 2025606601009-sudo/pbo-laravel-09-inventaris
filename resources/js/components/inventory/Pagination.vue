<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps<{
    paginator: {
        current_page: number;
        last_page: number;
        from: number | null;
        to: number | null;
        total: number;
    };
}>();

const page = usePage();

const pages = computed<(number | string)[]>(() => {
    const current = props.paginator.current_page;
    const last = props.paginator.last_page;

    if (last <= 7) {
        return Array.from({ length: last }, (_, index) => index + 1);
    }

    const result: (number | string)[] = [1];
    const start = Math.max(2, current - 1);
    const end = Math.min(last - 1, current + 1);

    if (start > 2) {
        result.push('...');
    }

    for (let number = start; number <= end; number++) {
        result.push(number);
    }

    if (end < last - 1) {
        result.push('...');
    }

    result.push(last);

    return result;
});

function hrefFor(pageNumber: number): string {
    const url = new URL(page.url, window.location.origin);
    url.searchParams.set('page', String(pageNumber));

    return url.pathname + url.search;
}
</script>

<template>
    <div
        v-if="paginator.last_page > 1"
        class="flex flex-col gap-3 border-t pt-4 sm:flex-row sm:items-center sm:justify-between"
    >
        <p class="text-sm text-muted-foreground">
            Menampilkan {{ paginator.from ?? 0 }}–{{ paginator.to ?? 0 }} dari
            {{ paginator.total }} data
        </p>
        <div class="flex flex-wrap items-center gap-1">
            <Link
                v-if="paginator.current_page > 1"
                :href="hrefFor(paginator.current_page - 1)"
                preserve-scroll
                class="rounded-md border px-3 py-1.5 text-sm hover:bg-accent"
            >
                Sebelumnya
            </Link>
            <template v-for="(item, index) in pages" :key="`${item}-${index}`">
                <span
                    v-if="item === '...'"
                    class="px-2 text-sm text-muted-foreground"
                >
                    …
                </span>
                <Link
                    v-else
                    :href="hrefFor(Number(item))"
                    preserve-scroll
                    class="min-w-8 rounded-md border px-3 py-1.5 text-center text-sm hover:bg-accent"
                    :class="{
                        'border-primary bg-primary text-primary-foreground hover:bg-primary/90':
                            item === paginator.current_page,
                    }"
                >
                    {{ item }}
                </Link>
            </template>
            <Link
                v-if="paginator.current_page < paginator.last_page"
                :href="hrefFor(paginator.current_page + 1)"
                preserve-scroll
                class="rounded-md border px-3 py-1.5 text-sm hover:bg-accent"
            >
                Berikutnya
            </Link>
        </div>
    </div>
</template>
