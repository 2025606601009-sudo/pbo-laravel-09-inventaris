<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save } from '@lucide/vue';
import { computed } from 'vue';
import FormField from '@/components/inventory/FormField.vue';
import SelectInput from '@/components/inventory/SelectInput.vue';
import TextareaInput from '@/components/inventory/TextareaInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { formatNumber } from '@/lib/format';
import type { Category, Item, Location, Supplier } from '@/types';

const props = defineProps<{
    item?: Item;
    suggestedCode?: string;
    categories: Category[];
    suppliers: Supplier[];
    locations: Location[];
}>();

type ItemFormData = {
    code: string;
    name: string;
    category_id: string;
    supplier_id: string;
    location_id: string;
    unit: string;
    stock: string;
    minimum_stock: string;
    description: string;
};

const form = useForm<ItemFormData>({
    code: props.item?.code ?? props.suggestedCode ?? '',
    name: props.item?.name ?? '',
    category_id: String(props.item?.category_id ?? ''),
    supplier_id: String(props.item?.supplier_id ?? ''),
    location_id: String(props.item?.location_id ?? ''),
    unit: props.item?.unit ?? 'pcs',
    stock: String(props.item?.stock ?? 0),
    minimum_stock: String(props.item?.minimum_stock ?? 0),
    description: props.item?.description ?? '',
});

const isEditing = computed(() => props.item !== undefined);

function submit(): void {
    if (props.item) {
        form.patch(`/items/${props.item.id}`);
    } else {
        form.post('/items');
    }
}
</script>

<template>
    <form class="grid gap-6" @submit.prevent="submit">
        <div class="rounded-xl border bg-card p-5 shadow-xs">
            <div class="grid gap-4 md:grid-cols-2">
                <FormField label="Kode Barang" for="code" :error="form.errors.code" required>
                    <Input
                        id="code"
                        v-model="form.code"
                        placeholder="Contoh: BRG-0001"
                        autocomplete="off"
                    />
                </FormField>

                <FormField label="Nama Barang" for="name" :error="form.errors.name" required>
                    <Input
                        id="name"
                        v-model="form.name"
                        placeholder="Contoh: Kertas HVS A4"
                    />
                </FormField>

                <FormField label="Kategori" for="category_id" :error="form.errors.category_id" required>
                    <SelectInput v-model="form.category_id" placeholder="Pilih kategori">
                        <option
                            v-for="category in categories"
                            :key="category.id"
                            :value="String(category.id)"
                        >
                            {{ category.name }}
                        </option>
                    </SelectInput>
                </FormField>

                <FormField label="Supplier" for="supplier_id" :error="form.errors.supplier_id" required>
                    <SelectInput v-model="form.supplier_id" placeholder="Pilih supplier">
                        <option
                            v-for="supplier in suppliers"
                            :key="supplier.id"
                            :value="String(supplier.id)"
                        >
                            {{ supplier.name }}
                        </option>
                    </SelectInput>
                </FormField>

                <FormField label="Lokasi Penyimpanan" for="location_id" :error="form.errors.location_id" required>
                    <SelectInput v-model="form.location_id" placeholder="Pilih lokasi">
                        <option
                            v-for="location in locations"
                            :key="location.id"
                            :value="String(location.id)"
                        >
                            {{ location.name }}
                        </option>
                    </SelectInput>
                </FormField>

                <FormField label="Satuan" for="unit" :error="form.errors.unit" required>
                    <Input id="unit" v-model="form.unit" placeholder="Contoh: pcs, box, rim" />
                </FormField>

                <FormField
                    v-if="!isEditing"
                    label="Jumlah Stok Awal"
                    for="stock"
                    :error="form.errors.stock"
                    required
                >
                    <Input id="stock" v-model="form.stock" type="number" min="0" />
                </FormField>

                <FormField
                    label="Stok Minimum"
                    for="minimum_stock"
                    :error="form.errors.minimum_stock"
                    required
                >
                    <Input
                        id="minimum_stock"
                        v-model="form.minimum_stock"
                        type="number"
                        min="0"
                    />
                </FormField>
            </div>

            <div
                v-if="isEditing && item"
                class="mt-4 rounded-lg border border-dashed bg-muted/40 p-3 text-sm"
            >
                Stok saat ini: <strong>{{ formatNumber(item.stock) }} {{ item.unit }}</strong>.
                Perubahan stok hanya dilakukan melalui transaksi stok masuk atau
                keluar agar riwayat tetap tercatat.
            </div>

            <div class="mt-4">
                <FormField label="Deskripsi" for="description" :error="form.errors.description">
                    <TextareaInput
                        id="description"
                        v-model="form.description"
                        placeholder="Keterangan tambahan tentang barang (opsional)"
                    />
                </FormField>
            </div>
        </div>

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <Button variant="outline" as-child>
                <Link :href="item ? `/items/${item.id}` : '/items'">
                    <ArrowLeft class="size-4" />
                    Batal
                </Link>
            </Button>
            <Button type="submit" :disabled="form.processing">
                <Save class="size-4" />
                {{ isEditing ? 'Simpan Perubahan' : 'Simpan Barang' }}
            </Button>
        </div>
    </form>
</template>
