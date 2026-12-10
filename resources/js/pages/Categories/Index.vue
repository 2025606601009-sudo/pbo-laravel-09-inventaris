<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Pencil, Plus, Tags, Trash } from '@lucide/vue';
import EmptyState from '@/components/inventory/EmptyState.vue';
import PageHeader from '@/components/inventory/PageHeader.vue';
import Pagination from '@/components/inventory/Pagination.vue';
import { Button } from '@/components/ui/button';
import type { Category, Paginated } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Kategori', href: '/categories' }],
    },
});

defineProps<{
    categories: Paginated<Category>;
}>();

function deleteCategory(category: Category): void {
    if (!window.confirm(`Hapus kategori "${category.name}"?`)) {
        return;
    }

    router.delete(`/categories/${category.id}`, { preserveScroll: true });
}
</script>

<template>
    <Head title="Kategori" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Kategori Barang"
            description="Kelompokkan barang berdasarkan kategori."
        >
            <template #actions>
                <Button as-child>
                    <Link href="/categories/create">
                        <Plus class="size-4" />
                        Tambah Kategori
                    </Link>
                </Button>
            </template>
        </PageHeader>

        <div class="inventory-panel">
            <div v-if="categories.data.length === 0" class="p-5">
                <EmptyState
                    title="Belum ada kategori"
                    description="Tambahkan kategori pertama agar barang dapat dikelompokkan."
                >
                    <template #actions>
                        <Button as-child>
                            <Link href="/categories/create">
                                <Plus class="size-4" />
                                Tambah Kategori
                            </Link>
                        </Button>
                    </template>
                </EmptyState>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="inventory-table">
                    <thead class="inventory-table-head">
                        <tr>
                            <th class="px-4 py-3 font-medium">Nama Kategori</th>
                            <th class="px-4 py-3 font-medium">Deskripsi</th>
                            <th class="px-4 py-3 text-center font-medium">Jumlah Barang</th>
                            <th class="px-4 py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="category in categories.data" :key="category.id">
                            <td class="px-4 py-3">
                                <span class="flex items-center gap-2 font-medium">
                                    <span class="flex size-8 items-center justify-center rounded-lg bg-violet-100 text-violet-700 dark:bg-violet-950 dark:text-violet-300"><Tags class="size-4" /></span>
                                    {{ category.name }}
                                </span>
                            </td>
                            <td class="max-w-md px-4 py-3 text-muted-foreground">
                                {{ category.description || '-' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                {{ category.items_count ?? 0 }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    <Button size="icon-sm" variant="ghost" as-child>
                                        <Link
                                            :href="`/categories/${category.id}/edit`"
                                            :aria-label="`Ubah ${category.name}`"
                                        >
                                            <Pencil class="size-4" />
                                        </Link>
                                    </Button>
                                    <Button
                                        size="icon-sm"
                                        variant="ghost"
                                        class="text-red-600 hover:text-red-700"
                                        :aria-label="`Hapus ${category.name}`"
                                        @click="deleteCategory(category)"
                                    >
                                        <Trash class="size-4" />
                                    </Button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="categories.data.length > 0" class="px-4 pb-4">
                <Pagination :paginator="categories" />
            </div>
        </div>
    </div>
</template>
