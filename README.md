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

Tabel ini menunjukkan hubungan materi praktikum dengan bagian proyek. Nomor mengikuti urutan pada lembar pemetaan tugas.

| No. | Materi | Penerapan pada proyek |
| --- | --- | --- |
| 1 | Pengenalan PBO dan Laravel | Struktur aplikasi Laravel ada di `app/`, `routes/`, `database/`, dan `resources/`; konfigurasi proyek ada di `composer.json` dan `.env.example`. |
| 2 | Class dan object | Model `Item`, `Category`, `Supplier`, `Location`, `StockMovement`, serta class domain transaksi stok. |
| 3 | Property dan method | Property dan method bisnis ada di `app/Domain/Stock/StockMovement.php`, model, dan service. |
| 4 | Constructor dan destructor | Constructor menginisialisasi transaksi pada `StockMovement` dan `StockAlert`. Destructor khusus tidak digunakan karena class tidak mengelola resource manual; indikator minimum tugas meminta class dengan constructor. |
| 5 | Encapsulation | Property transaksi menggunakan akses `protected`; pembuatan kode barang memakai constructor `private` pada `ItemCodeGenerator`. |
| 6 | Inheritance | `InboundStock` dan `OutboundStock` mewarisi `StockMovement`. |
| 7 | Polymorphism | Kedua subclass memiliki implementasi berbeda untuk `type()`, `ensureStockIsAvailable()`, dan `calculateNewStock()`. |
| 8 | Abstraction | `StockMovement` adalah abstract class yang menetapkan kerangka proses transaksi stok. |
| 9 | Interface | `StockAlertInterface` menjadi kontrak untuk class `StockAlert`. |
| 10 | Static, final, dan trait | Method static dipakai oleh `ItemCodeGenerator` dan `StockAlert`; class/method domain memakai `final`; `HasStockLevel` adalah trait pada model barang. |
| 11 | Exception handling | `InsufficientStockException` menolak stok keluar berlebih dan ditangani pada `StockMovementController`. |
| 12 | Relasi objek dan database | Enam tabel utama inventaris saling terkait melalui relasi Eloquent `belongsTo()` dan `hasMany()`, misalnya barang dengan kategori, supplier, lokasi, dan transaksi. |
| 13 | MVC dan integrasi Laravel | Route, controller, model, form request, service, dan halaman Vue melalui Inertia bekerja bersama untuk CRUD, autentikasi, pencarian, serta laporan. |
| 14 | Integrasi dan publikasi | Repository GitHub, riwayat commit, README, empat screenshot, serta file pengujian tersedia. Video demo belum diunggah; pengujian belum dijalankan dalam pemeriksaan ini. |

Logika transaksi, dashboard, pencarian barang, dan laporan dipisahkan ke `app/Services/` agar tanggung jawab controller tetap teratur.

## Struktur Utama

```text
app/          Logika aplikasi, model, controller, dan service
database/     Migration, factory, dan seeder
resources/    Halaman Vue, komponen, dan stylesheet
routes/       Rute aplikasi
tests/        Pengujian fitur
```
