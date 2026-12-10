# Sistem Manajemen Inventaris

Aplikasi web untuk membantu toko mencatat barang, memantau persediaan, dan melihat transaksi stok dalam satu tempat. Dibuat dengan Laravel, Inertia.js, dan Vue.

## Identitas

| Keterangan | Isi |
| --- | --- |
| Nama | Khoiria Ulfa |
| NPM | 2025606601009 |
| Kelas | A |
| Semester | 3 |
| Mata Kuliah | Pemograman Berorientasi Objek |
| Dosen | Bakoro, S.Kom., M.T.I. |
| Tahun akademik | 2025–sekarang |

## Tautan Proyek

- Repository GitHub: [pbo-laravel-09-inventaris](https://github.com/2025606601009-sudo/pbo-laravel-09-inventaris)
- Video demonstrasi: **Belum diunggah**
  
## Fitur

- Dashboard ringkas dengan informasi barang dan stok menipis.
- Pengelolaan barang, kategori, supplier, dan lokasi penyimpanan.
- Pencatatan stok masuk dan keluar beserta riwayatnya.
- Peringatan untuk stok menipis atau habis.
- Laporan stok dan transaksi dengan pencarian serta filter.
- Hak akses admin untuk pengelolaan data master.

  ## Tampilan Aplikasi

### Beranda
![Beranda aplikasi inventaris](docs/screenshots/beranda.png)

### Login
![Halaman login](docs/screenshots/login.png)

### Dashboard
![Dashboard inventaris](docs/screenshots/dashboard.png)

### Riwayat Transaksi
![Riwayat transaksi stok](docs/screenshots/transaksi.png)

## Teknologi

- PHP dan Laravel
- Vue 3, TypeScript, Inertia.js
- Tailwind CSS
- SQLite (bawaan), dengan dukungan konfigurasi MySQL/PostgreSQL

## Menjalankan di Lokal

Pastikan PHP versi yang didukung proyek, Composer, Node.js, dan npm tersedia. Dari folder proyek:

```bash
composer install
npm install
```

Siapkan file lingkungan dan database, lalu jalankan migrasi:

```bash
copy .env.example .env
php artisan key:generate
php artisan migrate
```

Untuk SQLite, pastikan `database/database.sqlite` tersedia. Jalankan aplikasi:

```bash
composer dev
```

Buka alamat lokal yang ditampilkan Herd atau server pengembangan. Daftarkan akun melalui aplikasi. Untuk memberikan akses admin pada akun tersebut:

```bash
php artisan inventory:make-admin alamat@email.test
```

## Data Contoh

Data contoh bersifat opsional. Untuk menambahkannya:

```bash
php artisan db:seed --class=InventorySampleSeeder
```

Seeder mengisi kategori, supplier, lokasi, barang, dan riwayat transaksi contoh; seeder tidak menghapus data yang sudah ada.

## Penerapan PBO

- **Class, object, enkapsulasi, constructor:** model dan domain stok di `app/Models/` dan `app/Domain/Stock/`.
- **Inheritance dan polymorphism:** `InboundStock` dan `OutboundStock` mewarisi `StockMovement`.
- **Abstraction dan interface:** `StockMovement` dan `StockAlertInterface`.
- **Trait, static, final, exception:** digunakan pada pengelolaan level stok, pembuatan kode barang, dan validasi transaksi.
- **Service layer:** logika transaksi, dashboard, pencarian, dan laporan berada di `app/Services/`.

## Struktur Utama

```text
app/          Logika aplikasi, model, controller, dan service
database/     Migration, factory, dan seeder
resources/    Halaman Vue, komponen, dan stylesheet
routes/       Rute aplikasi
tests/        Pengujian fitur
```
