<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PageHeader from '@/components/inventory/PageHeader.vue';
import SupplierForm from '@/components/inventory/SupplierForm.vue';
import type { Supplier } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Supplier', href: '/suppliers' },
            { title: 'Edit Supplier', href: '/suppliers' },
        ],
    },
});

defineProps<{
    supplier: Supplier;
}>();
</script>

<template>
    <Head :title="`Edit ${supplier.name}`" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Edit Supplier"
            :description="`Perbarui data supplier ${supplier.name}.`"
        />

        <SupplierForm :supplier="supplier" />
    </div>
</template>
