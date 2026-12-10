<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ArrowDownToLine,
    ArrowLeftRight,
    ArrowUpFromLine,
    ClipboardList,
    Download,
    Search,
} from '@lucide/vue';
import { computed, reactive } from 'vue';
import EmptyState from '@/components/inventory/EmptyState.vue';
import PageHeader from '@/components/inventory/PageHeader.vue';
import Pagination from '@/components/inventory/Pagination.vue';
import StatCard from '@/components/inventory/StatCard.vue';
import { Button } from '@/components/ui/button';
import { formatDate, formatNumber } from '@/lib/format';
import type {
    Item,
    MovementFilters,
    Paginated,
    StockMovement,
} from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Laporan Transaksi', href: '/reports/movements' }],
    },
});

const props = defineProps<{
    movements: Paginated<StockMovement>;
    totals: { masuk: number; keluar: number };
    filters: MovementFilters;
    items: Item[];
}>();

const filterForm = reactive({
    item: String(props.filters.item ?? ''),
    type: props.filters.type ?? '',
    date_from: props.filters.date_from ?? '',
    date_to: props.filters.date_to ?? '',
});

const netTotal = computed(() => props.totals.masuk - props.totals.keluar);

function applyFilters(): void {
    const query: Record<string, string> = {};

    Object.entries(filterForm).forEach(([key, value]) => {
        if (value !== '') {
            query[key] = value;
        }
    });

    router.get('/reports/movements', query, {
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

    router.get(
        '/reports/movements',
        {},
        { preserveState: true, preserveScroll: true, replace: true },
    );
}

function printReport(): void {
    window.print();
}
</script>

<template>
    <Head title="Laporan Transaksi" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Laporan Riwayat Transaksi"
            description="Filter transaksi berdasarkan barang, jenis, dan rentang tanggal."
        >
            <template #actions>
                <Button variant="outline" as-child>
                    <Link href="/movements">
                        <ClipboardList class="size-4" />
                        Riwayat Transaksi
                    </Link>
                </Button>
                <Button variant="outline" @click="printReport">
                    <Download class="size-4" />
                    Cetak
                </Button>
            </template>
        </PageHeader>

        <div class="grid gap-4 sm:grid-cols-3">
            <StatCard
                title="Total Barang Masuk"
                :value="formatNumber(totals.masuk)"
                description="Sesuai filter aktif"
                tone="success"
            >
                <template #icon><ArrowDownToLine class="size-4 text-emerald-600" /></template>
            </StatCard>
            <StatCard
                title="Total Barang Keluar"
                :value="formatNumber(totals.keluar)"
                description="Sesuai filter aktif"
                tone="danger"
            >
                <template #icon><ArrowUpFromLine class="size-4 text-red-600" /></template>
            </StatCard>
            <StatCard
                title="Selisih Masuk - Keluar"
                :value="formatNumber(netTotal)"
                description="Perubahan kuantitas bersih"
            >
                <template #icon><ArrowLeftRight class="size-4 text-muted-foreground" /></template>
            </StatCard>
        </div>

        <form
            class="grid gap-3 rounded-xl border bg-card p-4 shadow-xs md:grid-cols-5"
            @submit.prevent="applyFilters"
        >
            <select
                v-model="filterForm.item"
                class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
            >
                <option value="">Semua barang</option>
                <option v-for="item in items" :key="item.id" :value="String(item.id)">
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
                <Button type="button" variant="outline" @click="resetFilters">Reset</Button>
            </div>
        </form>

        <div class="rounded-xl border bg-card shadow-xs">
            <div v-if="movements.data.length === 0" class="p-5">
                <EmptyState
                    title="Tidak ada transaksi"
                    description="Belum ada transaksi yang sesuai dengan filter tanggal atau barang."
                />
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
                                <span class="font-medium">{{ movement.item?.name ?? '-' }}</span>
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
