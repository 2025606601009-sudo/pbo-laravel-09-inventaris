<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowDownToLine,
    ArrowUpFromLine,
    CircleGauge,
    MapPin,
    Pencil,
    Trash,
    Truck,
    Tags,
} from '@lucide/vue';
import { computed } from 'vue';
import PageHeader from '@/components/inventory/PageHeader.vue';
import Pagination from '@/components/inventory/Pagination.vue';
import StockBadge from '@/components/inventory/StockBadge.vue';
import { Button } from '@/components/ui/button';
import { formatDate, formatNumber } from '@/lib/format';
import type { Item, Paginated, StockAlertInfo, StockMovement } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Barang', href: '/items' },
            { title: 'Detail Barang', href: '/items' },
        ],
    },
});

const props = defineProps<{
    item: Item;
    alert: StockAlertInfo;
    movements: Paginated<StockMovement>;
}>();

const page = usePage();
const isAdmin = computed(() => page.props.auth.user?.role === 'admin');

function deleteItem(): void {
    if (
        !window.confirm(
            `Hapus barang "${props.item.name}"? Tindakan ini tidak dapat dibatalkan.`,
        )
    ) {
        return;
    }

    router.delete(`/items/${props.item.id}`);
}
</script>

<template>
    <Head :title="item.name" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader :title="item.name" :description="`Kode barang: ${item.code}`">
            <template #actions>
                <Button variant="outline" as-child>
                    <Link href="/items">
                        <ArrowLeft class="size-4" />
                        Kembali
                    </Link>
                </Button>
                <Button as-child>
                    <Link :href="`/movements/create?item_id=${item.id}&type=masuk`">
                        <ArrowDownToLine class="size-4" />
                        Stok Masuk
                    </Link>
                </Button>
                <Button variant="outline" as-child>
                    <Link :href="`/movements/create?item_id=${item.id}&type=keluar`">
                        <ArrowUpFromLine class="size-4" />
                        Stok Keluar
                    </Link>
                </Button>
                <template v-if="isAdmin">
                    <Button variant="outline" as-child>
                        <Link :href="`/items/${item.id}/edit`">
                            <Pencil class="size-4" />
                            Ubah
                        </Link>
                    </Button>
                    <Button
                        variant="outline"
                        class="text-red-600 hover:text-red-700"
                        @click="deleteItem"
                    >
                        <Trash class="size-4" />
                        Hapus
                    </Button>
                </template>
            </template>
        </PageHeader>

        <div
            v-if="alert.is_low_stock"
            class="rounded-xl border px-5 py-4 text-sm"
            :class="
                alert.is_out_of_stock
                    ? 'border-red-200 bg-red-50 text-red-800 dark:border-red-900/60 dark:bg-red-950/40 dark:text-red-200'
                    : 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-200'
            "
        >
            <p class="font-semibold">
                {{ alert.is_out_of_stock ? 'Stok barang habis' : 'Stok barang menipis' }}
            </p>
            <p class="mt-1">
                Stok saat ini {{ formatNumber(item.stock) }} {{ item.unit }}, sedangkan
                stok minimum {{ formatNumber(alert.minimum_stock) }} {{ item.unit }}.
                <span v-if="alert.shortage > 0">
                    Kekurangan {{ formatNumber(alert.shortage) }} {{ item.unit }} dari batas minimum.
                </span>
            </p>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="rounded-xl border bg-card p-5 shadow-xs">
                <p class="text-sm text-muted-foreground">Stok Saat Ini</p>
                <p class="mt-2 text-4xl font-semibold">
                    {{ formatNumber(item.stock) }}
                    <span class="text-base font-normal text-muted-foreground">{{ item.unit }}</span>
                </p>
                <div class="mt-3">
                    <StockBadge :stock="item.stock" :minimum="item.minimum_stock" />
                </div>
            </div>

            <div class="rounded-xl border bg-card p-5 shadow-xs">
                <p class="flex items-center gap-2 text-sm text-muted-foreground">
                    <CircleGauge class="size-4" />
                    Stok Minimum
                </p>
                <p class="mt-2 text-2xl font-semibold">
                    {{ formatNumber(item.minimum_stock) }} {{ item.unit }}
                </p>
                <p class="mt-1 text-xs text-muted-foreground">
                    Peringatan muncul saat stok berada pada atau di bawah angka ini.
                </p>
            </div>

            <div class="rounded-xl border bg-card p-5 shadow-xs">
                <p class="flex items-center gap-2 text-sm text-muted-foreground">
                    <MapPin class="size-4" />
                    Lokasi Penyimpanan
                </p>
                <p class="mt-2 text-xl font-semibold">{{ item.location?.name ?? '-' }}</p>
                <p class="mt-1 text-xs text-muted-foreground">Satuan: {{ item.unit }}</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="rounded-xl border bg-card p-5 shadow-xs">
                <h2 class="font-semibold">Informasi Barang</h2>
                <dl class="mt-4 grid gap-3 text-sm">
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-muted-foreground">Kategori</dt>
                        <dd class="flex items-center gap-2 font-medium">
                            <Tags class="size-4 text-muted-foreground" />
                            {{ item.category?.name ?? '-' }}
                        </dd>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-muted-foreground">Supplier</dt>
                        <dd class="flex items-center gap-2 font-medium">
                            <Truck class="size-4 text-muted-foreground" />
                            {{ item.supplier?.name ?? '-' }}
                        </dd>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-muted-foreground">Kode</dt>
                        <dd class="font-mono font-medium">{{ item.code }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-muted-foreground">Deskripsi</dt>
                        <dd class="max-w-sm text-right font-medium">
                            {{ item.description || '-' }}
                        </dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-xl border bg-card p-5 shadow-xs">
                <h2 class="font-semibold">Ringkasan Transaksi</h2>
                <p class="mt-1 text-sm text-muted-foreground">
                    Total {{ formatNumber(movements.total) }} transaksi tercatat untuk barang ini.
                </p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <Button size="sm" as-child>
                        <Link :href="`/movements/create?item_id=${item.id}&type=masuk`">
                            <ArrowDownToLine class="size-4" />
                            Catat Stok Masuk
                        </Link>
                    </Button>
                    <Button size="sm" variant="outline" as-child>
                        <Link :href="`/movements/create?item_id=${item.id}&type=keluar`">
                            <ArrowUpFromLine class="size-4" />
                            Catat Stok Keluar
                        </Link>
                    </Button>
                </div>
            </section>
        </div>

        <section class="rounded-xl border bg-card shadow-xs">
            <div class="border-b px-5 py-4">
                <h2 class="font-semibold">Riwayat Transaksi Barang</h2>
                <p class="text-sm text-muted-foreground">
                    Semua pergerakan stok untuk barang ini.
                </p>
            </div>

            <div v-if="movements.data.length === 0" class="p-5 text-sm text-muted-foreground">
                Belum ada transaksi untuk barang ini.
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-muted/50 text-left text-xs uppercase text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 font-medium">Tanggal</th>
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
                                {{ item.unit }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                {{ formatNumber(movement.stock_after) }} {{ item.unit }}
                            </td>
                            <td class="px-4 py-3 text-muted-foreground">
                                {{ movement.user?.name ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-muted-foreground">
                                {{ movement.note || '-' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="movements.data.length > 0" class="px-4 pb-4">
                <Pagination :paginator="movements" />
            </div>
        </section>
    </div>
</template>
