<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import {
    ArrowDownToLine,
    ArrowLeft,
    ArrowUpFromLine,
    CircleGauge,
    Save,
} from '@lucide/vue';
import { computed } from 'vue';
import EmptyState from '@/components/inventory/EmptyState.vue';
import FormField from '@/components/inventory/FormField.vue';
import PageHeader from '@/components/inventory/PageHeader.vue';
import SelectInput from '@/components/inventory/SelectInput.vue';
import TextareaInput from '@/components/inventory/TextareaInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { formatNumber } from '@/lib/format';
import type { Item } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Riwayat Transaksi', href: '/movements' },
            { title: 'Catat Transaksi', href: '/movements/create' },
        ],
    },
});

const props = defineProps<{
    items: Item[];
    selectedItem: number | null;
    selectedType: string;
    today: string;
}>();

const page = usePage();
const isAdmin = computed(() => page.props.auth.user?.role === 'admin');

const form = useForm({
    item_id: String(props.selectedItem ?? ''),
    type: props.selectedType,
    quantity: '1',
    moved_at: props.today,
    note: '',
});

const selectedItem = computed(() =>
    props.items.find((item) => item.id === Number(form.item_id)),
);

const projectedStock = computed(() => {
    if (!selectedItem.value) {
        return null;
    }

    const quantity = Number(form.quantity || 0);

    return form.type === 'masuk'
        ? selectedItem.value.stock + quantity
        : selectedItem.value.stock - quantity;
});

const insufficient = computed(() => {
    if (!selectedItem.value || form.type !== 'keluar') {
        return false;
    }

    return Number(form.quantity || 0) > selectedItem.value.stock;
});

function submit(): void {
    form.post('/movements');
}
</script>

<template>
    <Head title="Catat Transaksi Stok" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Catat Transaksi Stok"
            description="Pilih barang, jenis transaksi, dan jumlahnya. Stok akan diperbarui otomatis."
        >
            <template #actions>
                <Button variant="outline" as-child>
                    <Link href="/movements">
                        <ArrowLeft class="size-4" />
                        Kembali
                    </Link>
                </Button>
            </template>
        </PageHeader>

        <div v-if="items.length === 0" class="rounded-xl border bg-card p-5">
            <EmptyState
                title="Belum ada barang"
                description="Transaksi stok memerlukan data barang. Tambahkan barang terlebih dahulu."
            >
                <template #actions>
                    <Button v-if="isAdmin" as-child>
                        <Link href="/items/create">Tambah Barang</Link>
                    </Button>
                </template>
            </EmptyState>
        </div>

        <form v-else class="grid gap-6" @submit.prevent="submit">
            <div class="rounded-xl border bg-card p-5 shadow-xs">
                <div class="grid gap-5">
                    <FormField
                        label="Barang"
                        for="item_id"
                        :error="form.errors.item_id"
                        required
                    >
                        <SelectInput v-model="form.item_id" placeholder="Pilih barang">
                            <option
                                v-for="item in items"
                                :key="item.id"
                                :value="String(item.id)"
                            >
                                {{ item.code }} — {{ item.name }} (stok
                                {{ item.stock }} {{ item.unit }})
                            </option>
                        </SelectInput>
                    </FormField>

                    <div class="grid gap-2">
                        <p class="text-sm font-medium">
                            Jenis Transaksi <span class="text-red-500">*</span>
                        </p>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label
                                class="flex cursor-pointer items-start gap-3 rounded-lg border p-4 transition-colors"
                                :class="
                                    form.type === 'masuk'
                                        ? 'border-emerald-500 bg-emerald-50/60 dark:bg-emerald-950/30'
                                        : 'hover:bg-muted/40'
                                "
                            >
                                <input
                                    v-model="form.type"
                                    type="radio"
                                    value="masuk"
                                    class="mt-1"
                                />
                                <span>
                                    <span class="flex items-center gap-2 font-medium">
                                        <ArrowDownToLine class="size-4 text-emerald-600" />
                                        Stok Masuk
                                    </span>
                                    <span class="mt-1 block text-xs text-muted-foreground">
                                        Menambah jumlah stok barang.
                                    </span>
                                </span>
                            </label>

                            <label
                                class="flex cursor-pointer items-start gap-3 rounded-lg border p-4 transition-colors"
                                :class="
                                    form.type === 'keluar'
                                        ? 'border-red-500 bg-red-50/60 dark:bg-red-950/30'
                                        : 'hover:bg-muted/40'
                                "
                            >
                                <input
                                    v-model="form.type"
                                    type="radio"
                                    value="keluar"
                                    class="mt-1"
                                />
                                <span>
                                    <span class="flex items-center gap-2 font-medium">
                                        <ArrowUpFromLine class="size-4 text-red-600" />
                                        Stok Keluar
                                    </span>
                                    <span class="mt-1 block text-xs text-muted-foreground">
                                        Mengurangi stok jika jumlahnya mencukupi.
                                    </span>
                                </span>
                            </label>
                        </div>
                        <p v-if="form.errors.type" class="text-sm text-red-600">
                            {{ form.errors.type }}
                        </p>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <FormField
                            label="Jumlah"
                            for="quantity"
                            :error="form.errors.quantity"
                            required
                        >
                            <Input
                                id="quantity"
                                v-model="form.quantity"
                                type="number"
                                min="1"
                            />
                        </FormField>

                        <FormField
                            label="Tanggal Transaksi"
                            for="moved_at"
                            :error="form.errors.moved_at"
                            required
                        >
                            <Input
                                id="moved_at"
                                v-model="form.moved_at"
                                type="date"
                                :max="today"
                            />
                        </FormField>
                    </div>

                    <FormField
                        label="Catatan"
                        for="note"
                        :error="form.errors.note"
                    >
                        <TextareaInput
                            id="note"
                            v-model="form.note"
                            placeholder="Contoh: Pembelian rutin bulan Desember atau permintaan divisi umum"
                        />
                    </FormField>
                </div>
            </div>

            <div
                v-if="selectedItem"
                class="rounded-xl border bg-muted/30 p-5 text-sm"
            >
                <p class="flex items-center gap-2 font-medium">
                    <CircleGauge class="size-4" />
                    Ringkasan Stok
                </p>
                <div class="mt-3 grid gap-2 sm:grid-cols-3">
                    <p>
                        Stok saat ini:
                        <strong>{{ formatNumber(selectedItem.stock) }} {{ selectedItem.unit }}</strong>
                    </p>
                    <p>
                        Jumlah transaksi:
                        <strong>{{ formatNumber(form.quantity) }} {{ selectedItem.unit }}</strong>
                    </p>
                    <p>
                        Stok setelah transaksi:
                        <strong
                            :class="{
                                'text-red-600 dark:text-red-400': insufficient,
                            }"
                        >
                            {{ projectedStock !== null ? formatNumber(projectedStock) : '-' }}
                            {{ selectedItem.unit }}
                        </strong>
                    </p>
                </div>
                <p
                    v-if="insufficient"
                    class="mt-3 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-red-700 dark:border-red-900/60 dark:bg-red-950/40 dark:text-red-300"
                >
                    Jumlah keluar melebihi stok tersedia. Sistem akan menolak
                    transaksi ini.
                </p>
            </div>

            <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <Button variant="outline" as-child>
                    <Link href="/movements">
                        <ArrowLeft class="size-4" />
                        Batal
                    </Link>
                </Button>
                <Button type="submit" :disabled="form.processing">
                    <Save class="size-4" />
                    Simpan Transaksi
                </Button>
            </div>
        </form>
    </div>
</template>
