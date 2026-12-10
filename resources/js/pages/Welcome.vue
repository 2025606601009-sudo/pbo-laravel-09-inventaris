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
        <header class="border-b bg-card/80 backdrop-blur">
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

        <main class="mx-auto max-w-6xl px-6 py-10 sm:py-16">
            <section class="relative isolate overflow-hidden rounded-3xl border bg-gradient-to-br from-primary/10 via-card to-chart-2/10 px-6 py-12 shadow-xs sm:px-12 sm:py-16">
                <div class="absolute -right-20 -top-24 -z-10 size-80 rounded-full bg-primary/10 blur-3xl" />
                <div class="grid items-center gap-10 lg:grid-cols-[1.15fr_0.85fr]">
                    <div class="max-w-2xl">
                        <p class="inline-flex items-center gap-2 rounded-full border bg-card/80 px-3 py-1.5 text-xs font-semibold text-primary shadow-xs">
                            <span class="size-2 rounded-full bg-primary" />
                            Inventaris tertata, operasional lebih mudah
                        </p>
                        <h1 class="mt-6 text-4xl font-bold tracking-tight sm:text-5xl lg:text-6xl">
                            Semua stok, <span class="text-primary">terpantau</span> dalam satu tempat.
                        </h1>
                        <p class="mt-5 max-w-xl text-base leading-7 text-muted-foreground sm:text-lg">
                            Kelola barang, catat pergerakan stok, dan temukan informasi yang dibutuhkan tanpa berpindah-pindah catatan.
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
                        <p class="mt-5 text-xs text-muted-foreground">Sistem Manajemen Inventaris · Tugas PBO Laravel</p>
                    </div>
                    <div class="rounded-2xl border bg-card/90 p-5 shadow-lg shadow-primary/5 sm:p-6">
                        <div class="flex items-center justify-between border-b pb-4">
                            <div>
                                <p class="text-sm font-semibold">Ringkasan persediaan</p>
                                <p class="mt-1 text-xs text-muted-foreground">Informasi penting dalam sekejap</p>
                            </div>
                            <span class="flex size-10 items-center justify-center rounded-xl bg-primary/10 text-primary"><Package class="size-5" /></span>
                        </div>
                        <div class="mt-5 space-y-3">
                            <div class="flex items-center gap-3 rounded-xl bg-muted/70 p-3">
                                <span class="flex size-9 items-center justify-center rounded-lg bg-chart-2/15 text-chart-2"><Package class="size-4" /></span>
                                <div class="min-w-0 flex-1"><p class="text-sm font-medium">Data barang</p><p class="text-xs text-muted-foreground">Tersusun menurut kategori dan lokasi</p></div>
                                <span class="text-xs font-medium text-primary">Rapi</span>
                            </div>
                            <div class="flex items-center gap-3 rounded-xl bg-muted/70 p-3">
                                <span class="flex size-9 items-center justify-center rounded-lg bg-chart-3/20 text-amber-700 dark:text-chart-3"><ArrowLeftRight class="size-4" /></span>
                                <div class="min-w-0 flex-1"><p class="text-sm font-medium">Pergerakan stok</p><p class="text-xs text-muted-foreground">Barang masuk dan keluar tercatat</p></div>
                                <span class="text-xs font-medium text-primary">Terpantau</span>
                            </div>
                            <div class="flex items-center gap-3 rounded-xl bg-muted/70 p-3">
                                <span class="flex size-9 items-center justify-center rounded-lg bg-chart-4/15 text-chart-4"><CircleGauge class="size-4" /></span>
                                <div class="min-w-0 flex-1"><p class="text-sm font-medium">Batas minimum</p><p class="text-xs text-muted-foreground">Peringatan saat stok perlu dicek</p></div>
                                <span class="text-xs font-medium text-primary">Siaga</span>
                            </div>
                        </div>
                        <div class="mt-5 flex items-center gap-2 border-t pt-4 text-xs text-muted-foreground"><ChartColumn class="size-4 text-primary" /> Laporan membantu memantau kondisi persediaan</div>
                    </div>
                </div>
            </section>

            <section id="fitur" class="mt-16">
                <div class="mb-7 max-w-xl">
                    <p class="text-sm font-semibold text-primary">Fitur utama</p>
                    <h2 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">Pekerjaan inventaris jadi lebih teratur</h2>
                    <p class="mt-2 text-sm leading-6 text-muted-foreground">Fitur yang dibutuhkan untuk menjaga data barang dan aktivitas stok tetap jelas.</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                <div
                    v-for="feature in features"
                    :key="feature.title"
                    class="group rounded-2xl border bg-card p-6 shadow-xs transition duration-200 hover:-translate-y-0.5 hover:shadow-md"
                >
                    <div
                        class="flex size-11 items-center justify-center rounded-xl bg-primary/10 text-primary transition group-hover:bg-primary group-hover:text-primary-foreground"
                    >
                        <component :is="feature.icon" class="size-5" />
                    </div>
                    <h2 class="mt-4 font-semibold">{{ feature.title }}</h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        {{ feature.description }}
                    </p>
                </div>
                </div>
            </section>
        </main>

        <footer class="border-t">
            <div
                class="mx-auto max-w-6xl px-6 py-6 text-sm text-muted-foreground"
            >
                Sistem Manajemen Inventaris &middot; Laravel, Inertia, dan Vue.
            </div>
        </footer>
    </div>
</template>
