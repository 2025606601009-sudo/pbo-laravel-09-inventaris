<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import LocationForm from '@/components/inventory/LocationForm.vue';
import PageHeader from '@/components/inventory/PageHeader.vue';
import type { Location } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Lokasi', href: '/locations' },
            { title: 'Edit Lokasi', href: '/locations' },
        ],
    },
});

defineProps<{
    location: Location;
}>();
</script>

<template>
    <Head :title="`Edit ${location.name}`" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Edit Lokasi"
            :description="`Perbarui data lokasi ${location.name}.`"
        />

        <LocationForm :location="location" />
    </div>
</template>
