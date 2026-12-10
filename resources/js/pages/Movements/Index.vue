<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowDownToLine, ArrowUpFromLine, Plus, Search } from '@lucide/vue';
import { reactive } from 'vue';
import EmptyState from '@/components/inventory/EmptyState.vue';
import PageHeader from '@/components/inventory/PageHeader.vue';
import Pagination from '@/components/inventory/Pagination.vue';
import { Button } from '@/components/ui/button';
import { formatDate, formatNumber } from '@/lib/format';
import type { Item, MovementFilters, Paginated, StockMovement } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Riwayat Transaksi', href: '/movements' }],
    },
});

const props = defineProps<{
    movements: Paginated<StockMovement>;
    filters: MovementFilters;
    items: Item[];
}>();

const filterForm = reactive({
    item: String(props.filters.item ?? ''),
    type: props.filters.type ?? '',
    date_from: props.filters.date_from ?? '',
    date_to: props.filters.date_to ?? '',
});

function applyFilters(): void {
    const query: Record<string, string> = {};

    Object.entries(filterForm).forEach(([key, value]) => {
        if (value !== '') {
            query[key] = value;
        }
    });

    router.get('/movements', query, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}

function resetFilters(): void {
    filterForm.item = '';
    filterForm.type = '';
    filterForm.date_from = '';
    filterForm.date_to = '';

    router.get('/movements', {}, { preserveState: true, preserveScroll: true, replace: true });
}
</script>

<template>
    <Head title="Riwayat Transaksi" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Riwayat Transaksi Stok"
            description="Semua transaksi stok masuk dan keluar yang tercatat."
        >
            <template #actions>
                <Button variant="outline" as-child>
                    <Link href="/reports/movements">
                        <Search class="size-4" />
                        Laporan Transaksi
                    </Link>
                </Button>
                <Button as-child>
                    <Link href="/movements/create">
                        <Plus class="size-4" />
                        Catat Transaksi
                    </Link>
                </Button>
            </template>
        </PageHeader>

        <form
            class="grid gap-3 rounded-xl border bg-card p-4 shadow-xs md:grid-cols-5"
            @submit.prevent="applyFilters"
        >
            <select
                v-model="filterForm.item"
                class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
            >
                <option value="">Semua barang</option>
                <option
                    v-for="item in items"
                    :key="item.id"
                    :value="String(item.id)"
                >
                    {{ item.code }} — {{ item.name }}
                </option>
            </select>

            <select
                v-model="filterForm.type"
                class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
            >
                <option value="">Semua jenis</option>
                <option value="masuk">Stok Masuk</option>
                <option value="keluar">Stok Keluar</option>
            </select>

            <div>
                <label class="mb-1 block text-xs text-muted-foreground">Dari tanggal</label>
                <input
                    v-model="filterForm.date_from"
                    type="date"
                    class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                />
            </div>

            <div>
                <label class="mb-1 block text-xs text-muted-foreground">Sampai tanggal</label>
                <input
                    v-model="filterForm.date_to"
                    type="date"
                    class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
                />
            </div>

            <div class="flex items-end gap-2">
                <Button type="submit" class="w-full">
                    <Search class="size-4" />
                    Filter
                </Button>
                <Button type="button" variant="outline" @click="resetFilters">
                    Reset
                </Button>
            </div>
        </form>

        <div class="rounded-xl border bg-card shadow-xs">
            <div v-if="movements.data.length === 0" class="p-5">
                <EmptyState
                    title="Belum ada transaksi"
                    description="Transaksi stok masuk atau keluar akan tampil di sini setelah dicatat."
                >
                    <template #actions>
                        <Button as-child>
                            <Link href="/movements/create">
                                <Plus class="size-4" />
                                Catat Transaksi
                            </Link>
                        </Button>
                    </template>
                </EmptyState>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-muted/50 text-left text-xs uppercase text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 font-medium">Tanggal</th>
                            <th class="px-4 py-3 font-medium">Barang</th>
                            <th class="px-4 py-3 font-medium">Jenis</th>
                            <th class="px-4 py-3 text-right font-medium">Jumlah</th>
                            <th class="px-4 py-3 text-right font-medium">Stok Akhir</th>
                            <th class="px-4 py-3 font-medium">Dicatat Oleh</th>
                            <th class="px-4 py-3 font-medium">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="movement in movements.data" :key="movement.id">
                            <td class="whitespace-nowrap px-4 py-3">
                                {{ formatDate(movement.moved_at) }}
                            </td>
                            <td class="px-4 py-3">
                                <Link
                                    v-if="movement.item"
                                    :href="`/items/${movement.item.id}`"
                                    class="font-medium hover:underline"
                                >
                                    {{ movement.item.name }}
                                </Link>
                                <p class="font-mono text-xs text-muted-foreground">
                                    {{ movement.item?.code }}
                                </p>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-medium"
                                    :class="
                                        movement.type === 'masuk'
                                            ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300'
                                            : 'bg-red-50 text-red-700 dark:bg-red-950/40 dark:text-red-300'
                                    "
                                >
                                    <ArrowDownToLine
                                        v-if="movement.type === 'masuk'"
                                        class="size-3"
                                    />
                                    <ArrowUpFromLine v-else class="size-3" />
                                    {{ movement.type === 'masuk' ? 'Masuk' : 'Keluar' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-medium">
                                {{ movement.type === 'masuk' ? '+' : '-' }}{{
                                    formatNumber(movement.quantity)
                                }}
                                {{ movement.item?.unit }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                {{ formatNumber(movement.stock_after) }}
                            </td>
                            <td class="px-4 py-3 text-muted-foreground">
                                {{ movement.user?.name ?? '-' }}
                            </td>
                            <td class="max-w-xs px-4 py-3 text-muted-foreground">
                                {{ movement.note || '-' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="movements.data.length > 0" class="px-4 pb-4">
                <Pagination :paginator="movements" />
            </div>
        </div>
    </div>
</template>
