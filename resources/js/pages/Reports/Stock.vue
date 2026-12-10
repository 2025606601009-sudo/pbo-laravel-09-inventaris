<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    Boxes,
    CircleGauge,
    Download,
    Package,
    Search,
    TrendingDown,
} from '@lucide/vue';
import { reactive } from 'vue';
import EmptyState from '@/components/inventory/EmptyState.vue';
import PageHeader from '@/components/inventory/PageHeader.vue';
import Pagination from '@/components/inventory/Pagination.vue';
import StatCard from '@/components/inventory/StatCard.vue';
import StockBadge from '@/components/inventory/StockBadge.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { formatNumber } from '@/lib/format';
import type {
    Category,
    Item,
    ItemFilters,
    Location,
    Paginated,
} from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Laporan Stok', href: '/reports/stock' }],
    },
});

const props = defineProps<{
    summary: {
        items: number;
        total_stock: number;
        low_stock: number;
        out_of_stock: number;
    };
    items: Paginated<Item>;
    filters: ItemFilters;
    categories: Category[];
    locations: Location[];
}>();

const filterForm = reactive({
    q: props.filters.q ?? '',
    category: String(props.filters.category ?? ''),
    location: String(props.filters.location ?? ''),
    status: props.filters.status ?? '',
});

function applyFilters(): void {
    const query: Record<string, string> = {};

    Object.entries(filterForm).forEach(([key, value]) => {
        if (value !== '') {
            query[key] = value;
        }
    });

    router.get('/reports/stock', query, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}

function resetFilters(): void {
    filterForm.q = '';
    filterForm.category = '';
    filterForm.location = '';
    filterForm.status = '';

    router.get(
        '/reports/stock',
        {},
        { preserveState: true, preserveScroll: true, replace: true },
    );
}

function printReport(): void {
    window.print();
}
</script>

<template>
    <Head title="Laporan Stok" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Laporan Stok"
            description="Rekap kondisi stok seluruh barang dengan filter kategori, lokasi, dan status."
        >
            <template #actions>
                <Button variant="outline" as-child>
                    <Link href="/items">
                        <Package class="size-4" />
                        Daftar Barang
                    </Link>
                </Button>
                <Button variant="outline" @click="printReport">
                    <Download class="size-4" />
                    Cetak
                </Button>
            </template>
        </PageHeader>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <StatCard
                title="Jenis Barang"
                :value="formatNumber(summary.items)"
                description="Total barang terdaftar"
            >
                <template #icon><Package class="size-4 text-muted-foreground" /></template>
            </StatCard>
            <StatCard
                title="Total Kuantitas"
                :value="formatNumber(summary.total_stock)"
                description="Akumulasi seluruh stok"
            >
                <template #icon><Boxes class="size-4 text-muted-foreground" /></template>
            </StatCard>
            <StatCard
                title="Stok Menipis"
                :value="formatNumber(summary.low_stock)"
                description="Termasuk barang habis"
                tone="warning"
            >
                <template #icon><CircleGauge class="size-4 text-amber-600" /></template>
            </StatCard>
            <StatCard
                title="Stok Habis"
                :value="formatNumber(summary.out_of_stock)"
                description="Barang dengan stok nol"
                tone="danger"
            >
                <template #icon><TrendingDown class="size-4 text-red-600" /></template>
            </StatCard>
        </div>

        <form
            class="grid gap-3 rounded-xl border bg-card p-4 shadow-xs md:grid-cols-5"
            @submit.prevent="applyFilters"
        >
            <div class="md:col-span-2">
                <Input v-model="filterForm.q" placeholder="Cari nama atau kode barang..." />
            </div>

            <select
                v-model="filterForm.category"
                class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
            >
                <option value="">Semua kategori</option>
                <option v-for="c in categories" :key="c.id" :value="String(c.id)">
                    {{ c.name }}
                </option>
            </select>

            <select
                v-model="filterForm.location"
                class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
            >
                <option value="">Semua lokasi</option>
                <option v-for="l in locations" :key="l.id" :value="String(l.id)">
                    {{ l.name }}
                </option>
            </select>

            <select
                v-model="filterForm.status"
                class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
            >
                <option value="">Semua status</option>
                <option value="aman">Aman</option>
                <option value="menipis">Menipis</option>
                <option value="habis">Habis</option>
            </select>

            <div class="flex gap-2 md:col-span-5">
                <Button type="submit">
                    <Search class="size-4" />
                    Terapkan Filter
                </Button>
                <Button type="button" variant="outline" @click="resetFilters">Reset</Button>
            </div>
        </form>

        <div class="rounded-xl border bg-card shadow-xs">
            <div v-if="items.data.length === 0" class="p-5">
                <EmptyState
                    title="Tidak ada data stok"
                    description="Belum ada barang yang sesuai dengan filter laporan."
                />
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-muted/50 text-left text-xs uppercase text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 font-medium">Kode</th>
                            <th class="px-4 py-3 font-medium">Nama Barang</th>
                            <th class="px-4 py-3 font-medium">Kategori</th>
                            <th class="px-4 py-3 font-medium">Lokasi</th>
                            <th class="px-4 py-3 text-right font-medium">Stok</th>
                            <th class="px-4 py-3 text-right font-medium">Minimum</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="item in items.data" :key="item.id">
                            <td class="whitespace-nowrap px-4 py-3 font-mono text-xs">
                                {{ item.code }}
                            </td>
                            <td class="px-4 py-3 font-medium">{{ item.name }}</td>
                            <td class="px-4 py-3">{{ item.category?.name ?? '-' }}</td>
                            <td class="px-4 py-3">{{ item.location?.name ?? '-' }}</td>
                            <td class="px-4 py-3 text-right font-semibold">
                                {{ formatNumber(item.stock) }} {{ item.unit }}
                            </td>
                            <td class="px-4 py-3 text-right text-muted-foreground">
                                {{ formatNumber(item.minimum_stock) }}
                            </td>
                            <td class="px-4 py-3">
                                <StockBadge
                                    :stock="item.stock"
                                    :minimum="item.minimum_stock"
                                />
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="items.data.length > 0" class="px-4 pb-4">
                <Pagination :paginator="items" />
            </div>
        </div>
    </div>
</template>
