<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeftRight,
    ChartColumn,
    CircleGauge,
    Package,
} from '@lucide/vue';
import { dashboard, login, register } from '@/routes';

const features = [
    {
        title: 'Data Barang Rapi',
        description:
            'Kelola barang, kategori, supplier, dan lokasi penyimpanan dalam satu tempat.',
        icon: Package,
    },
    {
        title: 'Transaksi Stok Tercatat',
        description:
            'Catat stok masuk dan keluar. Stok diperbarui otomatis dan riwayatnya tersimpan.',
        icon: ArrowLeftRight,
    },
    {
        title: 'Laporan Lengkap',
        description:
            'Pantau laporan stok serta riwayat transaksi dengan filter tanggal dan barang.',
        icon: ChartColumn,
    },
    {
        title: 'Peringatan Stok Minimum',
        description:
            'Dapatkan tanda peringatan ketika jumlah stok menyentuh batas minimum.',
        icon: CircleGauge,
    },
];
</script>

<template>
    <Head title="Sistem Manajemen Inventaris" />

    <div class="min-h-screen bg-background text-foreground">
        <header class="border-b">
            <div
                class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4"
            >
                <div class="flex items-center gap-2 font-semibold">
                    <span
                        class="flex size-8 items-center justify-center rounded-md bg-primary text-primary-foreground"
                    >
                        <Package class="size-4" />
                    </span>
                    Sistem Inventaris
                </div>
                <nav class="flex items-center gap-2">
                    <template v-if="$page.props.auth.user">
                        <Link
                            :href="dashboard()"
                            class="rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90"
                        >
                            Buka Dashboard
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            :href="login()"
                            class="rounded-md px-4 py-2 text-sm font-medium hover:bg-accent"
                        >
                            Masuk
                        </Link>
                        <Link
                            :href="register()"
                            class="rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90"
                        >
                            Daftar
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-6 py-16">
            <div class="max-w-2xl">
                <p
                    class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-medium text-muted-foreground"
                >
                    Tugas Mata Kuliah Pemrograman Berorientasi Objek
                </p>
                <h1 class="mt-4 text-4xl font-semibold tracking-tight sm:text-5xl">
                    Sistem Manajemen Inventaris
                </h1>
                <p class="mt-4 text-base text-muted-foreground sm:text-lg">
                    Aplikasi pencatatan persediaan barang untuk mengelola data
                    barang, transaksi stok masuk dan keluar, serta laporan stok
                    secara terpusat.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <Link
                        :href="$page.props.auth.user ? dashboard() : login()"
                        class="rounded-md bg-primary px-5 py-2.5 text-sm font-medium text-primary-foreground hover:bg-primary/90"
                    >
                        {{ $page.props.auth.user ? 'Buka Dashboard' : 'Masuk ke Aplikasi' }}
                    </Link>
                    <a
                        href="#fitur"
                        class="rounded-md border px-5 py-2.5 text-sm font-medium hover:bg-accent"
                    >
                        Lihat Fitur
                    </a>
                </div>
            </div>

            <section id="fitur" class="mt-16 grid gap-4 sm:grid-cols-2">
                <div
                    v-for="feature in features"
                    :key="feature.title"
                    class="rounded-xl border bg-card p-6 shadow-xs"
                >
                    <div
                        class="flex size-10 items-center justify-center rounded-lg bg-muted text-foreground"
                    >
                        <component :is="feature.icon" class="size-5" />
                    </div>
                    <h2 class="mt-4 font-semibold">{{ feature.title }}</h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        {{ feature.description }}
                    </p>
                </div>
            </section>
        </main>

        <footer class="border-t">
            <div
                class="mx-auto max-w-6xl px-6 py-6 text-sm text-muted-foreground"
            >
                Sistem Manajemen Inventaris &middot; Dibuat dengan Laravel,
                Inertia, dan Vue.
            </div>
        </footer>
    </div>
</template>
