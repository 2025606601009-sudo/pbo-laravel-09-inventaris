<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import CategoryForm from '@/components/inventory/CategoryForm.vue';
import PageHeader from '@/components/inventory/PageHeader.vue';
import type { Category } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Kategori', href: '/categories' },
            { title: 'Edit Kategori', href: '/categories' },
        ],
    },
});

defineProps<{
    category: Category;
}>();
</script>

<template>
    <Head :title="`Edit ${category.name}`" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Edit Kategori"
            :description="`Perbarui data kategori ${category.name}.`"
        />

        <CategoryForm :category="category" />
    </div>
</template>
