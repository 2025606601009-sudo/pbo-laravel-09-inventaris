# Sistem Manajemen Inventaris

Aplikasi web untuk mencatat dan mengelola persediaan barang. Sistem ini dibuat
sebagai tugas mata kuliah **Pemrograman Berorientasi Objek (PBO)** dengan
memanfaatkan Laravel, Inertia, dan Vue.

Aplikasi mencakup pengelolaan data barang, kategori, supplier, dan lokasi
penyimpanan, pencatatan transaksi stok masuk/keluar, peringatan stok minimum,
serta laporan stok dan riwayat transaksi. Seluruh antarmuka menggunakan bahasa
Indonesia.

## Identitas Mahasiswa
| Keterangan | Isi |
| --- | --- |
| Nama Mahasiswa | Khoiria Ulfa |
| NPM | 2025606601009 |
| Kelas | PBO-A |
| Mata Kuliah | Pemrograman Berorientasi Objek |
| Dosen Pengampu | Bakoro, S.Kom., M.T.I. (periksa ejaan resmi) |
| Tahun Akademik | 2025–sekarang |

## Teknologi yang Digunakan

- **PHP 8.3+** (diuji pada PHP 8.5.13) dan **Laravel 13.46**
- **Laravel Fortify 1.45** untuk autentikasi (login, registrasi, verifikasi email)
- **Inertia.js 3.8** (server) dan **@inertiajs/vue3 3.11** sebagai penghubung
  backend dan frontend
- **Vue 3.5** dengan **TypeScript**
- **Tailwind CSS 4.3**
- **Laravel Wayfinder 0.1.23** untuk helper route di frontend
- **SQLite 3.54** sebagai basis data bawaan (dapat diganti MySQL/PostgreSQL)
- **Lucide** untuk ikon antarmuka

## Fitur Utama

1. **Autentikasi dan Role**
   - Registrasi publik selalu membuat akun dengan role `user`.
   - Admin dapat mengelola data master dan data barang.
   - User biasa dapat melihat barang, mencatat transaksi, dan membuka laporan.
2. **Dashboard**
   - Jumlah barang, kategori, supplier, dan lokasi.
   - Jumlah stok menipis dan stok habis.
   - Total kuantitas stok serta transaksi hari ini.
   - Daftar barang berstok menipis dan transaksi terbaru.
3. **Pengelolaan Data Master (admin)**
   - CRUD kategori, supplier, dan lokasi penyimpanan.
   - Data master yang masih dipakai barang tidak dapat dihapus.
4. **Pengelolaan Barang**
   - CRUD barang dengan kode unik, nama, kategori, supplier, lokasi, satuan,
     stok, dan stok minimum.
   - Kode barang otomatis berformat `BRG-0001`.
   - Pencarian berdasarkan nama/kode serta filter kategori, lokasi, dan status
     stok.
   - Stok setelah barang dibuat hanya berubah melalui transaksi stok.
5. **Transaksi Stok**
   - Pencatatan stok masuk dan stok keluar.
   - Stok dan riwayat transaksi disimpan dalam satu database transaction.
   - Transaksi keluar yang melebihi stok tersedia ditolak dengan pesan yang
     jelas.
   - Setiap transaksi menyimpan pencatat dan tanggal transaksi.
6. **Peringatan Stok Minimum**
   - Barang diberi status **Aman**, **Menipis**, atau **Habis**.
   - Peringatan tampil di dashboard, daftar barang, dan detail barang.
7. **Laporan**
   - Laporan stok dengan filter kategori, lokasi, dan status stok.
   - Laporan transaksi dengan filter barang, jenis, dan rentang tanggal.
   - Ringkasan total barang masuk, keluar, dan selisihnya.
   - Tombol cetak memanfaatkan fitur print browser.

## Struktur Basis Data

| Tabel | Keterangan |
| --- | --- |
| `users` | Akun pengguna beserta kolom `role` (`admin`/`user`) |
| `categories` | Kategori barang |
| `suppliers` | Data pemasok barang |
| `locations` | Lokasi penyimpanan barang |
| `items` | Data barang, stok, dan stok minimum |
| `stock_movements` | Riwayat transaksi stok masuk/keluar |

## Persyaratan

- PHP 8.3 atau lebih baru beserta ekstensi standar Laravel
- Composer
- Node.js 20+ dan npm
- SQLite (bawaan) atau MySQL/PostgreSQL

## Cara Instalasi

1. Masuk ke folder proyek, lalu pasang dependensi PHP dan JavaScript.

   ```bash
   composer install
   npm install
   ```

2. Salin berkas konfigurasi lingkungan.

   ```bash
   # Windows (Command Prompt / PowerShell)
   copy .env.example .env

   # Linux / macOS
   cp .env.example .env
   ```

3. Buat application key.

   ```bash
   php artisan key:generate
   ```

4. Siapkan basis data SQLite. Berkas `database/database.sqlite` harus ada.

   ```bash
   # Windows PowerShell
   New-Item -ItemType File -Force database/database.sqlite

   # Linux / macOS
   touch database/database.sqlite
   ```

   Jika memakai MySQL, ubah `DB_CONNECTION`, `DB_HOST`, `DB_PORT`,
   `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env`.

5. Jalankan migrasi.

   ```bash
   php artisan migrate
   ```

6. (Opsional) Isi data contoh inventaris. Seeder ini idempotent sehingga aman
   dijalankan berulang kali. Penjelasan lengkap ada pada bagian
   [Data Contoh (Seeder)](#data-contoh-seeder).

   ```bash
   php artisan db:seed --class=InventorySampleSeeder
   ```

7. Jalankan server pengembangan beserta Vite.

   ```bash
   composer dev
   ```

   Atau jalankan secara terpisah:

   ```bash
   php artisan serve
   npm run dev
   ```

8. Buka aplikasi, daftarkan akun melalui halaman **Daftar**, lalu jadikan akun
   tersebut admin.

   ```bash
   php artisan inventory:make-admin alamat@email.test
   ```

   Perintah di atas mengubah role akun menjadi `admin`. Setelah itu admin dapat
   mengakses menu **Kategori**, **Supplier**, dan **Lokasi** di sidebar serta
   menambah atau mengubah barang.

## Data Contoh (Seeder)

File seeder: `database/seeders/InventorySampleSeeder.php`.

Jalankan dengan perintah:

```bash
php artisan db:seed --class=InventorySampleSeeder
```

Data yang ditambahkan:

- 4 kategori, 3 supplier, dan 3 lokasi penyimpanan.
- 6 barang contoh: Mouse Wireless, Keyboard Mechanical, Kabel HDMI 2 Meter,
  Flashdisk 64GB, Monitor LED 24 Inci, dan Proyektor Mini.
- 12 transaksi stok masuk/keluar sebagai riwayat awal.
- 3 barang berstok menipis agar peringatan stok minimum dapat diuji:
  Kabel HDMI 2 Meter (3/10), Flashdisk 64GB (8/8), dan Proyektor Mini (1/2).

Sifat seeder:

- **Idempotent**: kategori/supplier/lokasi dicari dengan `firstOrCreate`
  berdasarkan nama, sedangkan barang dicek berdasarkan kode unik. Pada
  percobaan kedua, seeder menambahkan 0 barang dan melewati barang yang sudah
  ada sehingga tidak ada data atau transaksi ganda.
- **Tidak merusak data**: tidak memakai `migrate:fresh`, `db:wipe`, truncate,
  reset, atau penghapusan data. Akun yang sudah ada tidak diubah.
- Transaksi contoh dicatat memakai akun admin yang sudah tersedia. Bila belum
  ada user sama sekali, seeder membuat akun pencatat "Petugas Contoh" dengan
  role `user`; akun tersebut hanya dipakai sebagai `user_id` riwayat stok.
- `DatabaseSeeder` sengaja dibiarkan kosong agar data contoh hanya masuk saat
  perintah di atas dijalankan secara eksplisit.

## Akun dan Role

- Pendaftaran publik melalui `/register` selalu menghasilkan role `user`.
- Role admin diberikan melalui perintah Artisan di atas, bukan dari form
  registrasi. Ini mencegah pengguna biasa menaikkan hak aksesnya sendiri.
- Hak akses admin dijaga oleh middleware `EnsureUserIsAdmin` (alias `admin`)
  dan aturan `authorize()` pada form request.

## Pemetaan Materi PBO ke Kode

| No | Materi PBO | Penerapan pada Proyek |
| --- | --- | --- |
| 1 | Class dan Object | `app/Models/Item.php`, `app/Models/Category.php`, `app/Models/StockMovement.php` |
| 2 | Property dan Attribute | `app/Domain/Stock/StockMovement.php` (property `item`, `quantity`, `recordedBy`, `note`, `movedAt`) |
| 3 | Constructor | `StockMovement::__construct()` dan `StockAlert::__construct()` |
| 4 | Method | `StockMovement::commit()`, `StockAlert::shortage()`, `ItemCodeGenerator::nextCode()` |
| 5 | Enkapsulasi | Property `protected` pada `StockMovement`; constructor `private` pada `ItemCodeGenerator` |
| 6 | Inheritance (Pewarisan) | `InboundStock` dan `OutboundStock` mewarisi `StockMovement` |
| 7 | Polymorphism | `type()`, `ensureStockIsAvailable()`, dan `calculateNewStock()` diimplementasikan berbeda oleh tiap subclass |
| 8 | Abstract Class | `app/Domain/Stock/StockMovement.php` |
| 9 | Interface | `app/Domain/Stock/StockAlertInterface.php` dengan implementasi `StockAlert.php` |
| 10 | Final Class dan Final Method | `final class StockAlert`, `final class InboundStock`, `final class OutboundStock`, serta `final public function commit()` |
| 11 | Static Member | `ItemCodeGenerator::nextCode()` dan `StockAlert::for()` |
| 12 | Trait | `app/Models/Concerns/HasStockLevel.php` (`isLowStock()`, `scopeLowStock()`, dan lainnya) |
| 13 | Exception Handling | `InsufficientStockException` dilempar oleh `OutboundStock` dan ditangkap dengan `try/catch` di `StockMovementController` |
| 14 | Service Layer dan Pemisahan Tanggung Jawab | `app/Services/StockMovementService.php`, `DashboardService.php`, `ItemQueryService.php`, `StockReportService.php`; controller hanya mengatur request dan response |

### Alur Transaksi Stok

1. `StockMovementController@store` memvalidasi input melalui
   `StockMovementRequest`.
2. `StockMovementService` memilih class domain `InboundStock` atau
   `OutboundStock`.
3. Method `StockMovement::commit()` menjalankan template method:
   mengunci baris barang, memvalidasi stok, menghitung stok baru, lalu
   menyimpan perubahan stok dan riwayat dalam satu `DB::transaction`.
4. Jika stok keluar melebihi stok tersedia, `OutboundStock` melempar
   `InsufficientStockException`.
5. Controller menangkap exception tersebut dan menampilkan pesan kesalahan
   berbahasa Indonesia tanpa mengubah stok.

## Struktur Folder Penting

```text
app/
├── Console/Commands/MakeAdminCommand.php
├── Domain/
│   ├── Inventory/ItemCodeGenerator.php
│   └── Stock/
│       ├── InboundStock.php
│       ├── InsufficientStockException.php
│       ├── OutboundStock.php
│       ├── StockAlert.php
│       ├── StockAlertInterface.php
│       ├── StockMovement.php
│       └── StockMovementType.php
├── Http/
│   ├── Controllers/ (Dashboard, Item, Category, Supplier, Location, StockMovement, Report)
│   ├── Middleware/EnsureUserIsAdmin.php
│   └── Requests/ (validasi berbahasa Indonesia)
├── Models/
│   ├── Concerns/HasStockLevel.php
│   ├── Category.php, Supplier.php, Location.php, Item.php
│   └── StockMovement.php, User.php
└── Services/
    ├── DashboardService.php
    ├── ItemQueryService.php
    ├── StockMovementService.php
    └── StockReportService.php

resources/js/
├── components/inventory/ (komponen tabel, form, badge, pagination)
├── pages/ (Dashboard, Items, Categories, Suppliers, Locations, Movements, Reports)
└── types/inventory.ts

database/
├── migrations/ (users role, categories, suppliers, locations, items, stock_movements)
├── factories/ (data uji)
├── seeders/DatabaseSeeder.php (sengaja kosong)
└── seeders/InventorySampleSeeder.php (data contoh idempotent)

tests/Feature/Inventory/ (pengujian dasar transaksi, hak akses, dan laporan)
```

## Pengujian

Proyek menyertakan beberapa pengujian fitur dasar:

- `tests/Feature/Inventory/StockMovementTest.php`
- `tests/Feature/Inventory/ItemManagementTest.php`
- `tests/Feature/Inventory/ReportTest.php`

Jalankan pengujian dengan:

```bash
php artisan test
```

> Catatan: pengujian tidak dijalankan otomatis saat pembuatan proyek. Jalankan
> perintah di atas secara manual bila diperlukan.

## Daftar Screenshot dan Video yang Perlu Dilampirkan

Simpan screenshot di folder `docs/screenshots/` (buat foldernya) dan tautkan
video demonstrasi pada laporan.

### Screenshot

1. `01-landing-page.png` — halaman awal aplikasi.
2. `02-halaman-login.png` — halaman masuk.
3. `03-halaman-register.png` — halaman pendaftaran akun.
4. `04-dashboard-admin.png` — dashboard setelah login sebagai admin.
5. `05-daftar-barang.png` — daftar barang beserta filter.
6. `06-tambah-barang.png` — form tambah barang.
7. `07-detail-barang.png` — detail barang dan peringatan stok menipis.
8. `08-edit-barang.png` — form edit barang.
9. `09-transaksi-stok-masuk.png` — form pencatatan stok masuk.
10. `10-transaksi-stok-keluar.png` — form pencatatan stok keluar.
11. `11-riwayat-transaksi.png` — halaman riwayat transaksi.
12. `12-laporan-stok.png` — laporan stok dengan filter.
13. `13-laporan-transaksi.png` — laporan transaksi dengan filter tanggal.
14. `14-data-kategori.png` — halaman kategori (admin).
15. `15-data-supplier.png` — halaman supplier (admin).
16. `16-data-lokasi.png` — halaman lokasi (admin).
17. `17-tampilan-mobile.png` — tampilan responsif pada layar ponsel.
18. `18-pesan-stok-tidak-cukup.png` — pesan kesalahan saat stok keluar
    melebihi stok tersedia.

### Video Demonstrasi

Status: **belum diunggah**. Setelah video selesai direkam, unggah secara terpisah
ke YouTube atau Google Drive dan ganti teks tautan di bawah. Jangan memasukkan
tautan sebelum videonya benar-benar tersedia.

Rekam video singkat (5–10 menit) yang memperlihatkan alur:

1. Registrasi akun baru dan login.
2. Menjadikan akun sebagai admin melalui perintah `inventory:make-admin`.
3. Menambah kategori, supplier, dan lokasi.
4. Menambah barang beserta stok awal.
5. Mencatat stok masuk dan stok keluar.
6. Mencoba stok keluar melebihi stok tersedia dan menunjukkan pesan error.
7. Membuka dashboard, laporan stok, dan laporan transaksi.
8. Menunjukkan tampilan responsif pada layar kecil.

Tautan video demo: **Belum tersedia — tambahkan URL YouTube/Google Drive setelah diunggah.**

## Panduan Commit Git Bertahap

Proyek ini **tidak** melakukan commit atau push otomatis. Repository tugas:
https://github.com/2025606601009-sudo/pbo-laravel-09-inventaris. Jalankan
perintah berikut secara manual jika ingin menyimpan riwayat pekerjaan.

1. Inisialisasi repository (hanya sekali, jika belum ada).

   ```bash
   git init
   ```

2. Periksa berkas yang berubah sebelum menyimpan.

   ```bash
   git status
   ```

3. Simpan pekerjaan secara bertahap agar riwayat mudah ditinjau.

   ```bash
   git add composer.json composer.lock package.json package-lock.json vite.config.ts tsconfig.json
   git commit -m "chore: siapkan dependensi dan konfigurasi proyek"

   git add database/migrations
   git commit -m "feat: tambahkan migration inventaris dan role pengguna"

   git add app/Models app/Domain app/Services app/Console app/Http
   git commit -m "feat: implementasikan domain, service, dan pengelolaan inventaris"

   git add routes
   git commit -m "feat: daftarkan route dan middleware admin"

   git add resources
   git commit -m "feat: bangun antarmuka inventaris dengan Inertia dan Vue"

   git add database/seeders database/factories
   git commit -m "feat: tambahkan factory dan seeder data contoh"

   git add tests
   git commit -m "test: tambahkan pengujian fitur inventaris"

   git add README.md
   git commit -m "docs: lengkapi dokumentasi dan pemetaan PBO"
   ```

4. Hubungkan ke repository daring dan unggah secara manual.

   ```bash
   git remote add origin https://github.com/2025606601009-sudo/pbo-laravel-09-inventaris.git
   git branch -M main
   git push -u origin main
   ```

## Lisensi

Proyek ini menggunakan lisensi MIT mengikuti Laravel Starter Kit.
