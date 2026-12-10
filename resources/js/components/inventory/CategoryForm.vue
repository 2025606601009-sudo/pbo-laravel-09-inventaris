<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save } from '@lucide/vue';
import { computed } from 'vue';
import FormField from '@/components/inventory/FormField.vue';
import TextareaInput from '@/components/inventory/TextareaInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import type { Category } from '@/types';

const props = defineProps<{
    category?: Category;
}>();

const form = useForm({
    name: props.category?.name ?? '',
    description: props.category?.description ?? '',
});

const isEditing = computed(() => props.category !== undefined);

function submit(): void {
    if (props.category) {
        form.patch(`/categories/${props.category.id}`);
    } else {
        form.post('/categories');
    }
}
</script>

<template>
    <form class="grid gap-6" @submit.prevent="submit">
        <div class="rounded-xl border bg-card p-5 shadow-xs">
            <div class="grid gap-4">
                <FormField
                    label="Nama Kategori"
                    for="name"
                    :error="form.errors.name"
                    required
                >
                    <Input
                        id="name"
                        v-model="form.name"
                        placeholder="Contoh: Alat Tulis Kantor"
                    />
                </FormField>

                <FormField
                    label="Deskripsi"
                    for="description"
                    :error="form.errors.description"
                >
                    <TextareaInput
                        id="description"
                        v-model="form.description"
                        placeholder="Keterangan singkat kategori (opsional)"
                    />
                </FormField>
            </div>
        </div>

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <Button variant="outline" as-child>
                <Link href="/categories">
                    <ArrowLeft class="size-4" />
                    Batal
                </Link>
            </Button>
            <Button type="submit" :disabled="form.processing">
                <Save class="size-4" />
                {{ isEditing ? 'Simpan Perubahan' : 'Simpan Kategori' }}
            </Button>
        </div>
    </form>
</template>
