<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save } from '@lucide/vue';
import { computed } from 'vue';
import FormField from '@/components/inventory/FormField.vue';
import TextareaInput from '@/components/inventory/TextareaInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import type { Supplier } from '@/types';

const props = defineProps<{
    supplier?: Supplier;
}>();

const form = useForm({
    name: props.supplier?.name ?? '',
    contact_person: props.supplier?.contact_person ?? '',
    phone: props.supplier?.phone ?? '',
    email: props.supplier?.email ?? '',
    address: props.supplier?.address ?? '',
});

const isEditing = computed(() => props.supplier !== undefined);

function submit(): void {
    if (props.supplier) {
        form.patch(`/suppliers/${props.supplier.id}`);
    } else {
        form.post('/suppliers');
    }
}
</script>

<template>
    <form class="grid gap-6" @submit.prevent="submit">
        <div class="rounded-xl border bg-card p-5 shadow-xs">
            <div class="grid gap-4 md:grid-cols-2">
                <FormField
                    label="Nama Supplier"
                    for="name"
                    :error="form.errors.name"
                    required
                >
                    <Input
                        id="name"
                        v-model="form.name"
                        placeholder="Contoh: PT Sumber Makmur"
                    />
                </FormField>

                <FormField
                    label="Nama Kontak"
                    for="contact_person"
                    :error="form.errors.contact_person"
                >
                    <Input
                        id="contact_person"
                        v-model="form.contact_person"
                        placeholder="Nama orang yang dapat dihubungi"
                    />
                </FormField>

                <FormField
                    label="Nomor Telepon"
                    for="phone"
                    :error="form.errors.phone"
                >
                    <Input id="phone" v-model="form.phone" placeholder="08xx-xxxx-xxxx" />
                </FormField>

                <FormField label="Email" for="email" :error="form.errors.email">
                    <Input
                        id="email"
                        v-model="form.email"
                        type="email"
                        placeholder="supplier@contoh.test"
                    />
                </FormField>

                <div class="md:col-span-2">
                    <FormField
                        label="Alamat"
                        for="address"
                        :error="form.errors.address"
                    >
                        <TextareaInput
                            id="address"
                            v-model="form.address"
                            placeholder="Alamat lengkap supplier (opsional)"
                        />
                    </FormField>
                </div>
            </div>
        </div>

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <Button variant="outline" as-child>
                <Link href="/suppliers">
                    <ArrowLeft class="size-4" />
                    Batal
                </Link>
            </Button>
            <Button type="submit" :disabled="form.processing">
                <Save class="size-4" />
                {{ isEditing ? 'Simpan Perubahan' : 'Simpan Supplier' }}
            </Button>
        </div>
    </form>
</template>
