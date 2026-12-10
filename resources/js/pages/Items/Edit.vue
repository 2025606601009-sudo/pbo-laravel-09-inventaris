<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import ItemForm from '@/components/inventory/ItemForm.vue';
import PageHeader from '@/components/inventory/PageHeader.vue';
import type { Category, Item, Location, Supplier } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Barang', href: '/items' },
            { title: 'Edit Barang', href: '/items' },
        ],
    },
});

defineProps<{
    item: Item;
    categories: Category[];
    suppliers: Supplier[];
    locations: Location[];
}>();
</script>

<template>
    <Head :title="`Edit ${item.name}`" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Edit Barang"
            :description="`Perbarui data ${item.name}. Stok tidak diubah dari form ini.`"
        />

        <ItemForm
            :item="item"
            :categories="categories"
            :suppliers="suppliers"
            :locations="locations"
        />
    </div>
</template>
