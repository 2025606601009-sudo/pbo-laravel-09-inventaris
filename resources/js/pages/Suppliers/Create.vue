<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PageHeader from '@/components/inventory/PageHeader.vue';
import SupplierForm from '@/components/inventory/SupplierForm.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Supplier', href: '/suppliers' },
            { title: 'Tambah Supplier', href: '/suppliers/create' },
        ],
    },
});
</script>

<template>
    <Head title="Tambah Supplier" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Tambah Supplier"
            description="Simpan informasi pemasok barang."
        />

        <SupplierForm />
    </div>
</template>
