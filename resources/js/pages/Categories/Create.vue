<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import CategoryForm from '@/components/inventory/CategoryForm.vue';
import PageHeader from '@/components/inventory/PageHeader.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Kategori', href: '/categories' },
            { title: 'Tambah Kategori', href: '/categories/create' },
        ],
    },
});
</script>

<template>
    <Head title="Tambah Kategori" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Tambah Kategori"
            description="Buat kategori baru untuk mengelompokkan barang."
        />

        <CategoryForm />
    </div>
</template>
