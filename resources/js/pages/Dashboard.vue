<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowDownToLine,
    ArrowUpFromLine,
    Boxes,
    ChartColumn,
    CircleGauge,
    MapPin,
    Package,
    Plus,
    Tags,
    Truck,
} from '@lucide/vue';
import { computed } from 'vue';
import EmptyState from '@/components/inventory/EmptyState.vue';
import PageHeader from '@/components/inventory/PageHeader.vue';
import StatCard from '@/components/inventory/StatCard.vue';
import StockBadge from '@/components/inventory/StockBadge.vue';
import { Button } from '@/components/ui/button';
import { formatDate, formatNumber } from '@/lib/format';
import type { DashboardStats, Item, StockMovement } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Dashboard', href: '/dashboard' }],
    },
});

defineProps<{
    stats: DashboardStats;
    lowStockItems: Item[];
    recentMovements: StockMovement[];
}>();

const page = usePage();
const isAdmin = computed(() => page.props.auth.user?.role === 'admin');
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Dashboard"
            description="Ringkasan kondisi persediaan barang saat ini."
        >
            <template #actions>
                <Button variant="outline" as-child>
                    <Link href="/movements/create">
                        <ArrowDownToLine class="size-4" />
                        Catat Transaksi
                    </Link>
                </Button>
                <Button v-if="isAdmin" as-child>
                    <Link href="/items/create">
                        <Plus class="size-4" />
                        Tambah Barang
                    </Link>
                </Button>
            </template>
        </PageHeader>

        <section class="relative isolate overflow-hidden rounded-2xl border bg-emerald-950 shadow-sm">
            <img
                src="https://images.unsplash.com/photo-1627309366653-2dedc084cdf1?auto=format&fit=crop&w=1500&q=80"
                alt="Rak-rak persediaan di gudang"
                class="absolute inset-0 -z-20 size-full object-cover opacity-60"
                loading="lazy"
            />
            <div class="absolute inset-0 -z-10 bg-gradient-to-r from-emerald-950 via-emerald-950/90 to-emerald-950/25" />
            <div class="max-w-2xl px-6 py-8 text-white sm:px-8 sm:py-10">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-emerald-200">Ruang kendali persediaan</p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">Semua pergerakan stok tercatat.</h2>
                <p class="mt-2 max-w-xl text-sm leading-6 text-emerald-50/85">Tinjau kondisi barang, cek peringatan minimum, dan catat transaksi dari satu dashboard.</p>
            </div>
        </section>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <StatCard
                title="Jumlah Barang"
                :value="formatNumber(stats.items)"
                description="Jenis barang yang terdaftar"
            >
                <template #icon>
                    <Package class="size-4 text-muted-foreground" />
                </template>
            </StatCard>

            <StatCard
                title="Jumlah Kategori"
                :value="formatNumber(stats.categories)"
                description="Kategori barang"
            >
                <template #icon>
                    <Tags class="size-4 text-muted-foreground" />
                </template>
            </StatCard>

            <StatCard
                title="Jumlah Supplier"
                :value="formatNumber(stats.suppliers)"
                description="Pemasok barang"
            >
                <template #icon>
                    <Truck class="size-4 text-muted-foreground" />
                </template>
            </StatCard>

            <StatCard
                title="Stok Menipis"
                :value="formatNumber(stats.low_stock)"
                description="Barang dengan stok sama dengan atau di bawah minimum"
                tone="warning"
            >
                <template #icon>
                    <CircleGauge class="size-4 text-amber-600" />
                </template>
            </StatCard>

            <StatCard
                title="Total Kuantitas Stok"
                :value="formatNumber(stats.total_stock)"
                description="Akumulasi stok seluruh barang"
            >
                <template #icon>
                    <Boxes class="size-4 text-muted-foreground" />
                </template>
            </StatCard>

            <StatCard
                title="Transaksi Hari Ini"
                :value="formatNumber(stats.movements_today)"
                description="Stok masuk dan keluar hari ini"
            >
                <template #icon>
                    <ChartColumn class="size-4 text-muted-foreground" />
                </template>
            </StatCard>
        </div>

        <div class="grid gap-6 xl:grid-cols-5">
            <section class="inventory-panel xl:col-span-2">
                <div class="flex items-center justify-between border-b px-5 py-4">
                    <div>
                        <h2 class="font-semibold">Peringatan Stok</h2>
                        <p class="text-sm text-muted-foreground">
                            Barang yang perlu segera ditambah stoknya.
                        </p>
                    </div>
                    <Link
                        href="/items?status=menipis"
                        class="text-sm font-medium underline-offset-4 hover:underline"
                    >
                        Lihat semua
                    </Link>
                </div>

                <div v-if="lowStockItems.length === 0" class="p-5">
                    <EmptyState
                        title="Semua stok aman"
                        description="Tidak ada barang yang berada pada atau di bawah stok minimum."
                    />
                </div>

                <ul v-else class="divide-y">
                    <li
                        v-for="item in lowStockItems"
                        :key="item.id"
                        class="flex items-center justify-between gap-3 px-5 py-3"
                    >
                        <div class="min-w-0">
                            <Link
                                :href="`/items/${item.id}`"
                                class="truncate font-medium hover:underline"
                            >
                                {{ item.name }}
                            </Link>
                            <p class="text-xs text-muted-foreground">
                                {{ item.code }} · {{ item.category?.name }} ·
                                {{ item.location?.name }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold">
                                {{ formatNumber(item.stock) }} {{ item.unit }}
                            </p>
                            <p class="text-xs text-muted-foreground">
                                min. {{ formatNumber(item.minimum_stock) }}
                            </p>
                        </div>
                        <StockBadge
                            :stock="item.stock"
                            :minimum="item.minimum_stock"
                        />
                    </li>
                </ul>
            </section>

            <section class="inventory-panel xl:col-span-3">
                <div class="flex items-center justify-between border-b px-5 py-4">
                    <div>
                        <h2 class="font-semibold">Transaksi Terbaru</h2>
                        <p class="text-sm text-muted-foreground">
                            Lima transaksi stok terakhir.
                        </p>
                    </div>
                    <Link
                        href="/movements"
                        class="text-sm font-medium underline-offset-4 hover:underline"
                    >
                        Lihat riwayat
                    </Link>
                </div>

                <div v-if="recentMovements.length === 0" class="p-5">
                    <EmptyState
                        title="Belum ada transaksi"
                        description="Transaksi stok masuk dan keluar akan tampil di sini."
                    >
                        <template #actions>
                            <Button size="sm" as-child>
                                <Link href="/movements/create">
                                    <Plus class="size-4" />
                                    Catat Transaksi Pertama
                                </Link>
                            </Button>
                        </template>
                    </EmptyState>
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="inventory-table">
                        <thead class="inventory-table-head">
                            <tr>
                                <th class="px-5 py-3 font-medium">Tanggal</th>
                                <th class="px-5 py-3 font-medium">Barang</th>
                                <th class="px-5 py-3 font-medium">Jenis</th>
                                <th class="px-5 py-3 text-right font-medium">Jumlah</th>
                                <th class="px-5 py-3 font-medium">Dicatat Oleh</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr v-for="movement in recentMovements" :key="movement.id">
                                <td class="whitespace-nowrap px-5 py-3">
                                    {{ formatDate(movement.moved_at) }}
                                </td>
                                <td class="px-5 py-3">
                                    <Link
                                        v-if="movement.item"
                                        :href="`/items/${movement.item.id}`"
                                        class="font-medium hover:underline"
                                    >
                                        {{ movement.item.name }}
                                    </Link>
                                    <span v-else>-</span>
                                </td>
                                <td class="px-5 py-3">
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
                                <td class="px-5 py-3 text-right font-medium">
                                    {{ movement.type === 'masuk' ? '+' : '-' }}{{
                                        formatNumber(movement.quantity)
                                    }}
                                </td>
                                <td class="px-5 py-3 text-muted-foreground">
                                    {{ movement.user?.name ?? '-' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <section class="flex flex-wrap items-center gap-3 rounded-xl border bg-muted/30 px-5 py-4 text-sm">
            <MapPin class="size-4 text-muted-foreground" />
            <span class="text-muted-foreground">
                Total lokasi penyimpanan:
                <strong class="text-foreground">{{ formatNumber(stats.locations) }}</strong>
            </span>
            <span class="text-muted-foreground">
                Barang habis:
                <strong class="text-foreground">{{ formatNumber(stats.out_of_stock) }}</strong>
            </span>
        </section>
    </div>
</template>
