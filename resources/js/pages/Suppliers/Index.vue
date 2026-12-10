<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Pencil, Plus, Trash, Truck } from '@lucide/vue';
import EmptyState from '@/components/inventory/EmptyState.vue';
import PageHeader from '@/components/inventory/PageHeader.vue';
import Pagination from '@/components/inventory/Pagination.vue';
import { Button } from '@/components/ui/button';
import type { Paginated, Supplier } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Supplier', href: '/suppliers' }],
    },
});

defineProps<{
    suppliers: Paginated<Supplier>;
}>();

function deleteSupplier(supplier: Supplier): void {
    if (!window.confirm(`Hapus supplier "${supplier.name}"?`)) {
        return;
    }

    router.delete(`/suppliers/${supplier.id}`, { preserveScroll: true });
}
</script>

<template>
    <Head title="Supplier" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Supplier"
            description="Kelola data pemasok barang inventaris."
        >
            <template #actions>
                <Button as-child>
                    <Link href="/suppliers/create">
                        <Plus class="size-4" />
                        Tambah Supplier
                    </Link>
                </Button>
            </template>
        </PageHeader>

        <div class="rounded-xl border bg-card shadow-xs">
            <div v-if="suppliers.data.length === 0" class="p-5">
                <EmptyState
                    title="Belum ada supplier"
                    description="Tambahkan supplier agar setiap barang memiliki pemasok yang jelas."
                >
                    <template #actions>
                        <Button as-child>
                            <Link href="/suppliers/create">
                                <Plus class="size-4" />
                                Tambah Supplier
                            </Link>
                        </Button>
                    </template>
                </EmptyState>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-muted/50 text-left text-xs uppercase text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 font-medium">Nama Supplier</th>
                            <th class="px-4 py-3 font-medium">Kontak</th>
                            <th class="px-4 py-3 font-medium">Telepon / Email</th>
                            <th class="px-4 py-3 text-center font-medium">Jumlah Barang</th>
                            <th class="px-4 py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="supplier in suppliers.data" :key="supplier.id">
                            <td class="px-4 py-3">
                                <span class="flex items-center gap-2 font-medium">
                                    <Truck class="size-4 text-muted-foreground" />
                                    {{ supplier.name }}
                                </span>
                                <p class="max-w-xs truncate text-xs text-muted-foreground">
                                    {{ supplier.address || 'Alamat belum diisi' }}
                                </p>
                            </td>
                            <td class="px-4 py-3">{{ supplier.contact_person || '-' }}</td>
                            <td class="px-4 py-3">
                                <p>{{ supplier.phone || '-' }}</p>
                                <p class="text-xs text-muted-foreground">
                                    {{ supplier.email || '-' }}
                                </p>
                            </td>
                            <td class="px-4 py-3 text-center">
                                {{ supplier.items_count ?? 0 }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    <Button size="icon-sm" variant="ghost" as-child>
                                        <Link
                                            :href="`/suppliers/${supplier.id}/edit`"
                                            :aria-label="`Ubah ${supplier.name}`"
                                        >
                                            <Pencil class="size-4" />
                                        </Link>
                                    </Button>
                                    <Button
                                        size="icon-sm"
                                        variant="ghost"
                                        class="text-red-600 hover:text-red-700"
                                        :aria-label="`Hapus ${supplier.name}`"
                                        @click="deleteSupplier(supplier)"
                                    >
                                        <Trash class="size-4" />
                                    </Button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="suppliers.data.length > 0" class="px-4 pb-4">
                <Pagination :paginator="suppliers" />
            </div>
        </div>
    </div>
</template>
