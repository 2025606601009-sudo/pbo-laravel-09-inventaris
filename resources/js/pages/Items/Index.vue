<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { Eye, Pencil, Plus, Search, Trash } from '@lucide/vue';
import { computed, reactive } from 'vue';
import EmptyState from '@/components/inventory/EmptyState.vue';
import PageHeader from '@/components/inventory/PageHeader.vue';
import Pagination from '@/components/inventory/Pagination.vue';
import StockBadge from '@/components/inventory/StockBadge.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { formatNumber } from '@/lib/format';
import type { Category, Item, ItemFilters, Location, Paginated } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Barang', href: '/items' }],
    },
});

const props = defineProps<{
    items: Paginated<Item>;
    filters: ItemFilters;
    categories: Category[];
    locations: Location[];
}>();

const page = usePage();
const isAdmin = computed(() => page.props.auth.user?.role === 'admin');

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

    router.get('/items', query, {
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

    router.get('/items', {}, { preserveState: true, preserveScroll: true, replace: true });
}

function deleteItem(item: Item): void {
    if (!window.confirm(`Hapus barang "${item.name}"? Tindakan ini tidak dapat dibatalkan.`)) {
        return;
    }

    router.delete(`/items/${item.id}`, { preserveScroll: true });
}
</script>

<template>
    <Head title="Daftar Barang" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Daftar Barang"
            description="Cari, filter, dan kelola seluruh barang inventaris."
        >
            <template #actions>
                <Button variant="outline" as-child>
                    <Link href="/reports/stock">
                        <Search class="size-4" />
                        Laporan Stok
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

        <form
            class="grid gap-3 rounded-xl border bg-card p-4 shadow-xs md:grid-cols-5"
            @submit.prevent="applyFilters"
        >
            <div class="md:col-span-2">
                <Input
                    v-model="filterForm.q"
                    placeholder="Cari nama atau kode barang..."
                />
            </div>

            <select
                v-model="filterForm.category"
                class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
            >
                <option value="">Semua kategori</option>
                <option
                    v-for="category in categories"
                    :key="category.id"
                    :value="String(category.id)"
                >
                    {{ category.name }}
                </option>
            </select>

            <select
                v-model="filterForm.location"
                class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
            >
                <option value="">Semua lokasi</option>
                <option
                    v-for="location in locations"
                    :key="location.id"
                    :value="String(location.id)"
                >
                    {{ location.name }}
                </option>
            </select>

            <select
                v-model="filterForm.status"
                class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50"
            >
                <option value="">Semua status stok</option>
                <option value="aman">Aman</option>
                <option value="menipis">Menipis</option>
                <option value="habis">Habis</option>
            </select>

            <div class="flex gap-2 md:col-span-5">
                <Button type="submit">
                    <Search class="size-4" />
                    Terapkan Filter
                </Button>
                <Button type="button" variant="outline" @click="resetFilters">
                    Reset
                </Button>
            </div>
        </form>

        <div class="rounded-xl border bg-card shadow-xs">
            <div v-if="items.data.length === 0" class="p-5">
                <EmptyState
                    title="Barang tidak ditemukan"
                    description="Belum ada barang yang sesuai. Ubah filter atau tambahkan barang baru."
                >
                    <template #actions>
                        <Button v-if="isAdmin" as-child>
                            <Link href="/items/create">
                                <Plus class="size-4" />
                                Tambah Barang
                            </Link>
                        </Button>
                    </template>
                </EmptyState>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-muted/50 text-left text-xs uppercase text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 font-medium">Kode</th>
                            <th class="px-4 py-3 font-medium">Nama Barang</th>
                            <th class="px-4 py-3 font-medium">Kategori</th>
                            <th class="px-4 py-3 font-medium">Lokasi</th>
                            <th class="px-4 py-3 font-medium">Supplier</th>
                            <th class="px-4 py-3 font-medium">Stok</th>
                            <th class="px-4 py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="item in items.data" :key="item.id" class="hover:bg-muted/30">
                            <td class="whitespace-nowrap px-4 py-3 font-mono text-xs">
                                {{ item.code }}
                            </td>
                            <td class="px-4 py-3">
                                <Link :href="`/items/${item.id}`" class="font-medium hover:underline">
                                    {{ item.name }}
                                </Link>
                                <p class="text-xs text-muted-foreground">
                                    Min. stok {{ formatNumber(item.minimum_stock) }} {{ item.unit }}
                                </p>
                            </td>
                            <td class="px-4 py-3">{{ item.category?.name ?? '-' }}</td>
                            <td class="px-4 py-3">{{ item.location?.name ?? '-' }}</td>
                            <td class="px-4 py-3">{{ item.supplier?.name ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold">
                                        {{ formatNumber(item.stock) }} {{ item.unit }}
                                    </span>
                                    <StockBadge
                                        :stock="item.stock"
                                        :minimum="item.minimum_stock"
                                    />
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    <Button size="icon-sm" variant="ghost" as-child>
                                        <Link
                                            :href="`/items/${item.id}`"
                                            :aria-label="`Lihat ${item.name}`"
                                        >
                                            <Eye class="size-4" />
                                        </Link>
                                    </Button>
                                    <template v-if="isAdmin">
                                        <Button size="icon-sm" variant="ghost" as-child>
                                            <Link
                                                :href="`/items/${item.id}/edit`"
                                                :aria-label="`Ubah ${item.name}`"
                                            >
                                                <Pencil class="size-4" />
                                            </Link>
                                        </Button>
                                        <Button
                                            size="icon-sm"
                                            variant="ghost"
                                            class="text-red-600 hover:text-red-700"
                                            :aria-label="`Hapus ${item.name}`"
                                            @click="deleteItem(item)"
                                        >
                                            <Trash class="size-4" />
                                        </Button>
                                    </template>
                                </div>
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
