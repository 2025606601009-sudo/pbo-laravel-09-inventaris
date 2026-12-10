<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { MapPin, Pencil, Plus, Trash } from '@lucide/vue';
import EmptyState from '@/components/inventory/EmptyState.vue';
import PageHeader from '@/components/inventory/PageHeader.vue';
import Pagination from '@/components/inventory/Pagination.vue';
import { Button } from '@/components/ui/button';
import type { Location, Paginated } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Lokasi', href: '/locations' }],
    },
});

defineProps<{
    locations: Paginated<Location>;
}>();

function deleteLocation(location: Location): void {
    if (!window.confirm(`Hapus lokasi "${location.name}"?`)) {
        return;
    }

    router.delete(`/locations/${location.id}`, { preserveScroll: true });
}
</script>

<template>
    <Head title="Lokasi Penyimpanan" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Lokasi Penyimpanan"
            description="Catat tempat penyimpanan setiap barang."
        >
            <template #actions>
                <Button as-child>
                    <Link href="/locations/create">
                        <Plus class="size-4" />
                        Tambah Lokasi
                    </Link>
                </Button>
            </template>
        </PageHeader>

        <div class="inventory-panel">
            <div v-if="locations.data.length === 0" class="p-5">
                <EmptyState
                    title="Belum ada lokasi"
                    description="Tambahkan lokasi agar posisi barang mudah ditemukan."
                >
                    <template #actions>
                        <Button as-child>
                            <Link href="/locations/create">
                                <Plus class="size-4" />
                                Tambah Lokasi
                            </Link>
                        </Button>
                    </template>
                </EmptyState>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="inventory-table">
                    <thead class="inventory-table-head">
                        <tr>
                            <th class="px-4 py-3 font-medium">Nama Lokasi</th>
                            <th class="px-4 py-3 font-medium">Deskripsi</th>
                            <th class="px-4 py-3 text-center font-medium">Jumlah Barang</th>
                            <th class="px-4 py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="location in locations.data" :key="location.id">
                            <td class="px-4 py-3">
                                <span class="flex items-center gap-2 font-medium">
                                    <span class="flex size-8 items-center justify-center rounded-lg bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300"><MapPin class="size-4" /></span>
                                    {{ location.name }}
                                </span>
                            </td>
                            <td class="max-w-md px-4 py-3 text-muted-foreground">
                                {{ location.description || '-' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                {{ location.items_count ?? 0 }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    <Button size="icon-sm" variant="ghost" as-child>
                                        <Link
                                            :href="`/locations/${location.id}/edit`"
                                            :aria-label="`Ubah ${location.name}`"
                                        >
                                            <Pencil class="size-4" />
                                        </Link>
                                    </Button>
                                    <Button
                                        size="icon-sm"
                                        variant="ghost"
                                        class="text-red-600 hover:text-red-700"
                                        :aria-label="`Hapus ${location.name}`"
                                        @click="deleteLocation(location)"
                                    >
                                        <Trash class="size-4" />
                                    </Button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="locations.data.length > 0" class="px-4 pb-4">
                <Pagination :paginator="locations" />
            </div>
        </div>
    </div>
</template>
