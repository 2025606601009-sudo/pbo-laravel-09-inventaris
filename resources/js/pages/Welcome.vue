<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeftRight,
    ChartColumn,
    CircleGauge,
    Package,
    Image as ImageIcon,
    Play,
} from '@lucide/vue';
import { dashboard, login, register } from '@/routes';

const features = [
    {
        title: 'Data barang teratur',
        description: 'Kelola barang, kategori, supplier, dan lokasi penyimpanan dalam satu tempat.',
        icon: Package,
        image: 'https://images.unsplash.com/photo-1624831466206-5b15053baabb?auto=format&fit=crop&w=900&q=80',
        imageAlt: 'Deretan produk toko tersusun di rak',
        photoCredit: 'Ravi Sharma',
        photoSource: 'https://unsplash.com/photos/assorted-food-packs-on-shelf-HJ8Pptkz0Gk',
        color: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300',
    },
    {
        title: 'Transaksi stok tercatat',
        description: 'Catat stok masuk dan keluar. Jumlah stok mengikuti transaksi yang tersimpan.',
        icon: ArrowLeftRight,
        image: 'https://images.unsplash.com/photo-1627309366653-2dedc084cdf1?auto=format&fit=crop&w=900&q=80',
        imageAlt: 'Barang-barang tertata di rak penyimpanan',
        photoCredit: 'Jacques Dillies',
        photoSource: 'https://unsplash.com/photos/warehouse-shelving-with-cardboard-boxes-jcav1COVvOc',
        color: 'bg-sky-100 text-sky-700 dark:bg-sky-950 dark:text-sky-300',
    },
    {
        title: 'Laporan mudah dibaca',
        description: 'Telusuri laporan stok dan riwayat transaksi dengan filter yang tersedia.',
        icon: ChartColumn,
        image: 'https://images.unsplash.com/photo-1581239125411-f5e754e060c4?auto=format&fit=crop&w=900&q=80',
        imageAlt: 'Perlengkapan kantor yang tertata di atas meja',
        photoCredit: 'K8',
        photoSource: 'https://unsplash.com/photos/black-and-silver-laptop-computer-beside-white-printer-paper-on-brown-wooden-table-TB3CxSMHqmY',
        color: 'bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300',
    },
    {
        title: 'Peringatan stok minimum',
        description: 'Kenali barang yang perlu segera diperiksa sebelum stok habis.',
        icon: CircleGauge,
        image: 'https://images.unsplash.com/photo-1636462061046-33ffdc7a0993?auto=format&fit=crop&w=900&q=80',
        imageAlt: 'Perangkat elektronik yang dikemas untuk penyimpanan',
        photoCredit: 'Sam Grozyan',
        photoSource: 'https://unsplash.com/photos/a-person-holding-a-box-with-a-cell-phone-in-it-Ieqk8rP1sv8',
        color: 'bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300',
    },
];

const gallery = [
    {
        title: 'Rak tersusun, barang mudah dicari',
        image: 'https://images.unsplash.com/photo-1627309366653-2dedc084cdf1?auto=format&fit=crop&w=1100&q=85',
        alt: 'Rak gudang dengan stok barang tersusun',
        credit: 'Jacques Dillies',
        source: 'https://unsplash.com/photos/warehouse-shelving-with-cardboard-boxes-jcav1COVvOc',
    },
    {
        title: 'Setiap barang punya catatan',
        image: 'https://images.unsplash.com/photo-1724709162875-fe100dd0e04b?auto=format&fit=crop&w=1100&q=85',
        alt: 'Kotak-kotak persediaan di area penyimpanan',
        credit: 'Eric Prouzet',
        source: 'https://unsplash.com/photos/a-room-filled-with-lots-of-boxes-and-boxes-d-1zXZmbAWc',
    },
    {
        title: 'Alur stok lebih mudah dipantau',
        image: 'https://images.unsplash.com/photo-1749244768351-2726dc23d26c?auto=format&fit=crop&w=1100&q=85',
        alt: 'Lorong gudang dengan rak persediaan',
        credit: 'Russ Murray',
        source: 'https://unsplash.com/photos/a-warehouse-is-filled-with-shelves-and-boxes-M7G_m5XJ-go',
    },
];

const categories = [
    {
        title: 'Barang toko',
        image: 'https://images.unsplash.com/photo-1624831466206-5b15053baabb?auto=format&fit=crop&w=700&q=80',
        alt: 'Aneka produk yang tersusun di rak toko',
        tone: 'from-amber-500/70',
    },
    {
        title: 'Elektronik',
        image: 'https://images.unsplash.com/photo-1636462061046-33ffdc7a0993?auto=format&fit=crop&w=700&q=80',
        alt: 'Perangkat elektronik dalam kemasan',
        tone: 'from-indigo-500/70',
    },
    {
        title: 'Perlengkapan kerja',
        image: 'https://images.unsplash.com/photo-1581239125411-f5e754e060c4?auto=format&fit=crop&w=700&q=80',
        alt: 'Perlengkapan tulis di meja kerja',
        tone: 'from-sky-500/70',
    },
    {
        title: 'Stok gudang',
        image: 'https://images.unsplash.com/photo-1749244768351-2726dc23d26c?auto=format&fit=crop&w=700&q=80',
        alt: 'Rak-rak dan stok barang di dalam gudang',
        tone: 'from-emerald-600/70',
    },
];
</script>

<template>
    <Head title="Sistem Manajemen Inventaris" />

    <div class="min-h-screen bg-background text-foreground">
        <header class="sticky top-0 z-20 border-b bg-card/95 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8">
                <a href="#atas" class="flex items-center gap-3 font-semibold tracking-tight">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-primary text-primary-foreground shadow-sm"><Package class="size-5" /></span>
                    <span>Sistem Inventaris<span class="block text-xs font-normal text-muted-foreground">Kelola stok lebih mudah</span></span>
                </a>
                <nav class="flex items-center gap-2">
                    <template v-if="$page.props.auth.user">
                        <Link :href="dashboard()" class="rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground shadow-sm transition hover:bg-primary/90">Buka Dashboard</Link>
                    </template>
                    <template v-else>
                        <Link :href="login()" class="rounded-lg px-4 py-2.5 text-sm font-medium transition hover:bg-accent">Masuk</Link>
                        <Link :href="register()" class="rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground shadow-sm transition hover:bg-primary/90">Daftar</Link>
                    </template>
                </nav>
            </div>
        </header>

        <main id="atas" class="mx-auto max-w-7xl px-5 py-8 sm:px-8 sm:py-12">
            <section class="grid overflow-hidden rounded-[2rem] border bg-card shadow-sm lg:min-h-[510px] lg:grid-cols-[0.9fr_1.1fr]">
                <div class="flex flex-col justify-center bg-gradient-to-br from-emerald-50 via-white to-lime-50 px-7 py-12 dark:from-emerald-950/40 dark:via-card dark:to-lime-950/20 sm:px-12 lg:py-16">
                    <p class="inline-flex w-fit items-center gap-2 rounded-full border border-emerald-200 bg-white/80 px-3.5 py-2 text-xs font-semibold text-emerald-800 shadow-xs dark:border-emerald-900 dark:bg-card dark:text-emerald-300">
                        <span class="size-2 rounded-full bg-emerald-500" /> Tugas PBO · Sistem Manajemen Inventaris
                    </p>
                    <h1 class="mt-6 max-w-xl text-4xl font-bold leading-[1.08] tracking-tight sm:text-5xl xl:text-6xl">
                        Stok tertata,<br /><span class="text-emerald-700 dark:text-emerald-400">kerja lebih tenang.</span>
                    </h1>
                    <p class="mt-5 max-w-lg text-base leading-7 text-muted-foreground sm:text-lg">
                        Catat barang, pantau stok masuk dan keluar, lalu lihat informasi persediaan dalam satu aplikasi yang mudah dipahami.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <Link :href="$page.props.auth.user ? dashboard() : login()" class="rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 dark:bg-emerald-600 dark:hover:bg-emerald-500">
                            {{ $page.props.auth.user ? 'Buka Dashboard' : 'Masuk ke Aplikasi' }}
                        </Link>
                        <a href="#fitur" class="rounded-xl border bg-white/80 px-5 py-3 text-sm font-semibold transition hover:bg-white dark:bg-card dark:hover:bg-accent">Jelajahi fitur</a>
                    </div>
                    <div class="mt-8 flex flex-wrap gap-x-5 gap-y-2 text-xs font-medium text-muted-foreground">
                        <span class="inline-flex items-center gap-2"><Package class="size-4 text-emerald-700" /> Data barang terpusat</span>
                        <span class="inline-flex items-center gap-2"><ArrowLeftRight class="size-4 text-emerald-700" /> Riwayat stok jelas</span>
                    </div>
                </div>

                <div class="relative min-h-[330px] overflow-hidden bg-emerald-950 sm:min-h-[440px]">
                    <img
                        src="https://images.unsplash.com/photo-1749244768351-2726dc23d26c?auto=format&fit=crop&w=1800&q=85"
                        alt="Lorong gudang dengan rak barang tersusun untuk pengelolaan inventaris"
                        class="absolute inset-0 size-full object-cover"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/85 via-emerald-950/15 to-emerald-950/10" />
                    <div class="absolute inset-x-0 bottom-0 p-6 sm:p-9">
                        <div class="ml-auto max-w-sm rounded-2xl border border-white/50 bg-white/95 p-5 shadow-xl backdrop-blur dark:border-white/10 dark:bg-slate-950/90">
                            <div class="flex items-center justify-between gap-4">
                                <div><p class="text-sm font-semibold">Pantau persediaan</p><p class="mt-1 text-xs text-muted-foreground">Informasi penting tanpa berputar-putar</p></div>
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300"><ChartColumn class="size-5" /></span>
                            </div>
                            <div class="mt-4 grid grid-cols-2 gap-3">
                                <div class="rounded-xl bg-emerald-50 p-3 dark:bg-emerald-950/60"><p class="text-[11px] text-muted-foreground">Aktivitas</p><p class="mt-1 text-sm font-semibold">Stok masuk & keluar</p></div>
                                <div class="rounded-xl bg-amber-50 p-3 dark:bg-amber-950/40"><p class="text-[11px] text-muted-foreground">Pengingat</p><p class="mt-1 text-sm font-semibold">Batas stok minimum</p></div>
                            </div>
                        </div>
                        <a href="https://unsplash.com/photos/a-warehouse-is-filled-with-shelves-and-boxes-M7G_m5XJ-go" target="_blank" rel="noreferrer" class="mt-3 block text-right text-[11px] text-white/80 hover:text-white">Foto gudang: Russ Murray / Unsplash</a>
                    </div>
                </div>
            </section>

            <section class="py-14 sm:py-16">
                <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div><p class="text-sm font-bold uppercase tracking-[0.16em] text-primary">Kategori inventaris</p><h2 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">Barang apa saja bisa dicatat?</h2></div>
                    <p class="max-w-lg text-sm leading-6 text-muted-foreground">Contoh kategori untuk memberi gambaran penggunaan. Foto bersifat ilustrasi; data barang dan stok di aplikasi mengikuti isian pengelola.</p>
                </div>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4">
                    <article v-for="category in categories" :key="category.title" class="group relative aspect-[1.2] overflow-hidden rounded-2xl border bg-muted shadow-xs sm:aspect-[1.1]">
                        <img :src="category.image" :alt="category.alt" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-105" />
                        <div class="absolute inset-0 bg-gradient-to-t" :class="`${category.tone} via-slate-950/10 to-slate-950/5`" />
                        <h3 class="absolute inset-x-0 bottom-0 p-4 text-sm font-semibold text-white drop-shadow sm:text-base">{{ category.title }}</h3>
                    </article>
                </div>
            </section>

            <section id="fitur" class="py-16 sm:py-20">
                <div class="mb-8 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                    <div class="max-w-2xl"><p class="text-sm font-bold uppercase tracking-[0.16em] text-emerald-700 dark:text-emerald-400">Fitur utama</p><h2 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Semua kebutuhan inventaris, lebih teratur.</h2></div>
                    <p class="max-w-md text-sm leading-6 text-muted-foreground">Dirancang untuk membantu pencatatan persediaan tetap rapi dan aktivitas stok mudah ditelusuri.</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <article v-for="feature in features" :key="feature.title" class="group overflow-hidden rounded-2xl border bg-card shadow-xs transition duration-200 hover:-translate-y-1 hover:shadow-lg">
                        <div class="relative h-40 overflow-hidden bg-muted">
                            <img :src="feature.image" :alt="feature.imageAlt" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-105" />
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/55 to-transparent" />
                            <span class="absolute bottom-3 left-4 flex size-9 items-center justify-center rounded-xl bg-white/95 shadow-sm" :class="feature.color"><component :is="feature.icon" class="size-4" /></span>
                        </div>
                        <div class="p-5">
                            <h3 class="font-semibold">{{ feature.title }}</h3>
                            <p class="mt-2 text-sm leading-6 text-muted-foreground">{{ feature.description }}</p>
                            <a :href="feature.photoSource" target="_blank" rel="noreferrer" class="mt-4 inline-block text-[11px] text-muted-foreground underline-offset-4 hover:text-primary hover:underline">Foto {{ feature.photoCredit }} / Unsplash</a>
                        </div>
                    </article>
                </div>
            </section>

            <section class="pb-16 sm:pb-20">
                <div class="mb-7 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div><p class="text-sm font-bold uppercase tracking-[0.16em] text-emerald-700 dark:text-emerald-400">Ruang inventaris</p><h2 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">Lebih dari sekadar daftar barang.</h2></div>
                    <p class="max-w-lg text-sm leading-6 text-muted-foreground">Gambaran ruang penyimpanan yang rapi membantu menjelaskan tujuan aplikasi: mencatat, mencari, dan memantau persediaan.</p>
                </div>
                <div class="grid gap-4 md:grid-cols-3">
                    <article v-for="photo in gallery" :key="photo.title" class="group overflow-hidden rounded-2xl border bg-card shadow-xs transition hover:-translate-y-1 hover:shadow-md">
                        <div class="relative h-52 overflow-hidden bg-emerald-950 sm:h-60">
                            <img :src="photo.image" :alt="photo.alt" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-105" />
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/10 to-transparent" />
                            <h3 class="absolute inset-x-0 bottom-0 p-5 text-lg font-semibold text-white">{{ photo.title }}</h3>
                        </div>
                        <div class="flex items-center justify-between gap-3 px-5 py-3 text-xs text-muted-foreground">
                            <span>Foto: {{ photo.credit }} / Unsplash</span>
                            <a :href="photo.source" target="_blank" rel="noreferrer" class="font-medium text-primary hover:underline">Sumber foto</a>
                        </div>
                    </article>
                </div>
            </section>

            <section class="mb-14 rounded-3xl border bg-card p-6 sm:p-9">
                <div class="max-w-2xl"><p class="text-sm font-bold uppercase tracking-[0.16em] text-emerald-700 dark:text-emerald-400">Dokumentasi tugas</p><h2 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">Bukti proyek akan dilengkapi</h2><p class="mt-2 text-sm leading-6 text-muted-foreground">Bagian ini mengingatkan bukti yang perlu ditambahkan sebelum tugas dikumpulkan. Belum ada tautan demo atau berkas screenshot yang dipasang.</p></div>
                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    <div class="flex gap-4 rounded-2xl bg-muted/70 p-5"><span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-sky-100 text-sky-700 dark:bg-sky-950 dark:text-sky-300"><ImageIcon class="size-5" /></span><div><h3 class="font-semibold">Screenshot aplikasi</h3><p class="mt-1 text-sm leading-6 text-muted-foreground">Belum diunggah. Simpan bukti halaman aplikasi ke folder <code class="rounded bg-background px-1.5 py-0.5">docs/screenshots/</code> dan cantumkan pada README.</p></div></div>
                    <div class="flex gap-4 rounded-2xl bg-muted/70 p-5"><span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300"><Play class="size-5" /></span><div><h3 class="font-semibold">Video demonstrasi</h3><p class="mt-1 text-sm leading-6 text-muted-foreground">Belum diunggah. Rekam alur penggunaan, unggah ke YouTube atau Google Drive, lalu tambahkan tautannya ke README.</p></div></div>
                </div>
            </section>
        </main>

        <footer class="border-t bg-card">
            <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-6 text-sm text-muted-foreground sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <span>Sistem Manajemen Inventaris · Tugas PBO Laravel</span>
                <span>Dibangun dengan Laravel, Inertia, dan Vue.</span>
            </div>
        </footer>
    </div>
</template>
