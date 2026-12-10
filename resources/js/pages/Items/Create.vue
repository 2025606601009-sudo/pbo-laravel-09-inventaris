<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import ItemForm from '@/components/inventory/ItemForm.vue';
import PageHeader from '@/components/inventory/PageHeader.vue';
import type { Category, Location, Supplier } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Barang', href: '/items' },
            { title: 'Tambah Barang', href: '/items/create' },
        ],
    },
});

defineProps<{
    suggestedCode: string;
    categories: Category[];
    suppliers: Supplier[];
    locations: Location[];
}>();
</script>

<template>
    <Head title="Tambah Barang" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Tambah Barang"
            description="Isi data barang baru. Stok awal dapat diisi sekali di sini."
        />

        <ItemForm
            :suggested-code="suggestedCode"
            :categories="categories"
            :suppliers="suppliers"
            :locations="locations"
        />
    </div>
</template>
