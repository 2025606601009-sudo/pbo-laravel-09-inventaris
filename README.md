# Sistem Manajemen Inventaris

Aplikasi web untuk membantu toko mencatat barang, memantau persediaan, dan melihat transaksi stok dalam satu tempat. Dibuat dengan Laravel, Inertia.js, dan Vue.

## Identitas

| Keterangan | Isi |
| --- | --- |
| Nama | Khoiria Ulfa |
| NPM | 2025606601009 |
| Kelas | A |
| Semester | 3 |
| Mata Kuliah | Pemrograman Berorientasi Objek |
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

- PHP 8.5.13 dan Laravel 13.46.0
- Vue 3, TypeScript, Inertia.js, dan Tailwind CSS
- Database konfigurasi bawaan: SQLite; MySQL dapat digunakan setelah konfigurasi `.env` dan migrasi.

> Catatan database: proyek ini dikembangkan dengan SQLite. XAMPP pada lingkungan pengembangan menyediakan MariaDB 10.1.10; versi ini tidak dicatat sebagai MySQL dan belum dipakai oleh aplikasi.

## Menjalankan di Lokal

Pastikan PHP versi yang didukung proyek, Composer, Node.js, dan npm tersedia. Dari folder proyek:

```bash
composer install
npm install
```

Siapkan file lingkungan. Konfigurasi bawaan menggunakan SQLite; pastikan file `database/database.sqlite` tersedia. Lalu jalankan:

```bash
copy .env.example .env
php artisan key:generate
php artisan migrate
```

Untuk menggunakan MySQL yang kompatibel, buat database `inventaris_khoiria`, lalu ubah nilai berikut pada `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventaris_khoiria
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan `php artisan migrate` setelah konfigurasi database. Kemudian jalankan aplikasi:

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
| 1 | Pengenalan PBO dan Laravel | Struktur Laravel: `app/`, `routes/web.php`, `database/`, `resources/`; konfigurasi: `composer.json`, `.env.example`. |
| 2 | Class dan object | Domain: `app/Domain/Stock/StockMovement.php`, `app/Domain/Stock/InboundStock.php`, `app/Domain/Stock/OutboundStock.php`, `app/Domain/Stock/StockAlert.php`; model: `app/Models/Item.php`, `app/Models/Category.php`, `app/Models/Supplier.php`, `app/Models/Location.php`. |
| 3 | Property dan method | Property dan getter/setter transaksi: `app/Domain/Stock/StockMovement.php`; perilaku status stok: `app/Models/Concerns/HasStockLevel.php`. |
| 4 | Constructor dan destructor | `__construct()` menginisialisasi state di `app/Domain/Stock/StockMovement.php` dan `app/Domain/Stock/StockAlert.php`. Destructor khusus tidak digunakan karena tidak ada resource manual yang perlu dibersihkan; standar minimum tugas meminta constructor. |
| 5 | Encapsulation | Property `protected` dan getter/setter `note()`/`setNote()` di `app/Domain/Stock/StockMovement.php`; constructor `private` di `app/Domain/Inventory/ItemCodeGenerator.php`. |
| 6 | Inheritance | `app/Domain/Stock/InboundStock.php` dan `OutboundStock.php` mewarisi `StockMovement.php`. |
| 7 | Polymorphism | Subclass mengubah perilaku `type()`, `ensureStockIsAvailable()`, dan `calculateNewStock()` di `app/Domain/Stock/InboundStock.php` dan `app/Domain/Stock/OutboundStock.php`. |
| 8 | Abstraction | `app/Domain/Stock/StockMovement.php` adalah abstract class dan tidak dapat diinstansiasi langsung. |
| 9 | Interface | Kontrak `app/Domain/Stock/StockAlertInterface.php` diimplementasikan oleh `app/Domain/Stock/StockAlert.php`. |
| 10 | Static, final, dan trait | Static: `app/Domain/Inventory/ItemCodeGenerator.php`, `app/Domain/Stock/StockAlert.php`; final class/method: `app/Domain/Stock/StockMovement.php`, `InboundStock.php`, `OutboundStock.php`; trait: `app/Models/Concerns/HasStockLevel.php`. |
| 11 | Exception handling | `app/Domain/Stock/InsufficientStockException.php` ditangani dengan `try/catch` di `app/Http/Controllers/StockMovementController.php`. |
| 12 | Relasi objek dan database | Relasi Eloquent ada di `app/Models/Item.php`, `Category.php`, `Supplier.php`, `Location.php`, `StockMovement.php`, dan `User.php`; tabel dibuat di `database/migrations/`. |
| 13 | MVC dan Service Layer | Route: `routes/web.php`; controller/request: `app/Http/`; logika: `app/Services/`; model: `app/Models/`; tampilan: `resources/js/pages/`. |
| 14 | Testing dan publikasi | Test inventaris: `tests/Feature/Inventory/ItemManagementTest.php`, `StockMovementTest.php`, dan `ReportTest.php`; repository, riwayat commit, README, dan screenshot tersedia. Hasil terakhir yang dijalankan: 56 tes lulus. Video demo belum diunggah. |

Logika transaksi, dashboard, pencarian barang, dan laporan dipisahkan ke `app/Services/` agar tanggung jawab controller tetap teratur.

## Struktur Utama

```text
app/          Logika aplikasi, model, controller, dan service
database/     Migration, factory, dan seeder
resources/    Halaman Vue, komponen, dan stylesheet
routes/       Rute aplikasi
tests/        Pengujian fitur
```
