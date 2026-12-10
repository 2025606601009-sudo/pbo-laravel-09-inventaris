<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import LocationForm from '@/components/inventory/LocationForm.vue';
import PageHeader from '@/components/inventory/PageHeader.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Lokasi', href: '/locations' },
            { title: 'Tambah Lokasi', href: '/locations/create' },
        ],
    },
});
</script>

<template>
    <Head title="Tambah Lokasi" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Tambah Lokasi"
            description="Buat lokasi penyimpanan baru."
        />

        <LocationForm />
    </div>
</template>
