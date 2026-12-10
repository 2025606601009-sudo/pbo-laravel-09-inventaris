<?php

namespace Database\Seeders;

use App\Domain\Stock\StockMovementType;
use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\Supplier;
use App\Models\User;
use App\Services\StockMovementService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Data contoh inventaris untuk mencoba fitur aplikasi.
 *
 * Seeder ini aman dijalankan berulang kali:
 * - kategori, supplier, dan lokasi dicari berdasarkan nama (firstOrCreate);
 * - barang dicek berdasarkan kode, jika sudah ada maka dilewati;
 * - riwayat stok hanya dibuat bersama barang baru, sehingga stok tidak
 *   bertambah dua kali saat seeder dijalankan ulang.
 *
 * Seeder tidak menghapus, mengubah, atau mereset data/akun yang sudah ada.
 */
class InventorySampleSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $recorder = $this->resolveRecorder();
            $categories = $this->seedCategories();
            $suppliers = $this->seedSuppliers();
            $locations = $this->seedLocations();

            $movementService = app(StockMovementService::class);
            $created = 0;
            $skipped = 0;

            foreach ($this->items() as $data) {
                // Kode barang dipakai sebagai penanda idempotensi. Jika barang
                // sudah ada (misalnya hasil seeder sebelumnya), lewati tanpa
                // menambah stok atau riwayat baru.
                if (Item::query()->where('code', $data['code'])->exists()) {
                    $skipped++;

                    continue;
                }

                $item = Item::query()->create([
                    'code' => $data['code'],
                    'name' => $data['name'],
                    'category_id' => $categories[$data['category']]->id,
                    'supplier_id' => $suppliers[$data['supplier']]->id,
                    'location_id' => $locations[$data['location']]->id,
                    'unit' => $data['unit'],
                    'stock' => 0,
                    'minimum_stock' => $data['minimum_stock'],
                    'description' => $data['description'],
                ]);

                // Riwayat dibuat lewat service agar stok, aturan stok minimum,
                // dan pencatatan transaksi mengikuti logika aplikasi.
                foreach ($data['movements'] as $movement) {
                    $movementService->record(
                        $item,
                        $movement['type'],
                        $movement['quantity'],
                        $recorder,
                        $movement['note'],
                        Carbon::now()->subDays($movement['days_ago']),
                    );
                }

                $created++;
            }

            $this->command?->info(
                "Seeder inventaris selesai: {$created} barang contoh ditambahkan, {$skipped} dilewati karena sudah ada."
            );
        });
    }

    /**
     * Menentukan user pencatat transaksi.
     *
     * Akun yang sudah ada tidak diubah. Jika belum ada user sama sekali,
     * dibuat satu akun petugas contoh agar kolom user_id transaksi terisi.
     */
    private function resolveRecorder(): User
    {
        $recorder = User::query()
            ->where('role', User::ROLE_ADMIN)
            ->orderBy('id')
            ->first()
            ?? User::query()->orderBy('id')->first();

        if ($recorder !== null) {
            return $recorder;
        }

        $petugas = User::query()->create([
            'name' => 'Petugas Contoh',
            'email' => 'petugas.contoh@inventaris.test',
            'password' => Str::password(20),
            'role' => User::ROLE_USER,
        ]);

        $petugas->forceFill(['email_verified_at' => now()])->save();

        return $petugas;
    }

    /**
     * @return array<string, Category>
     */
    private function seedCategories(): array
    {
        $data = [
            'Aksesoris Komputer' => 'Perlengkapan pendukung komputer dan workstation.',
            'Kabel & Adaptor' => 'Kabel penghubung dan adaptor perangkat.',
            'Media Penyimpanan' => 'Perangkat penyimpanan data portabel.',
            'Perangkat Display' => 'Monitor, proyektor, dan perangkat tampilan.',
        ];

        $categories = [];

        foreach ($data as $name => $description) {
            $categories[$name] = Category::query()->firstOrCreate(
                ['name' => $name],
                ['description' => $description],
            );
        }

        return $categories;
    }

    /**
     * @return array<string, Supplier>
     */
    private function seedSuppliers(): array
    {
        $data = [
            'PT Digital Sarana' => [
                'contact_person' => 'Rizky Pratama',
                'phone' => '0812-1111-2233',
                'email' => 'sales@digitalsarana.test',
                'address' => 'Jl. Soekarno Hatta No. 45, Bandung',
            ],
            'CV Teknologi Mandiri' => [
                'contact_person' => 'Dewi Lestari',
                'phone' => '0813-4455-6677',
                'email' => 'order@teknologimandiri.test',
                'address' => 'Jl. Buah Batu No. 88, Bandung',
            ],
            'Toko Komputer Nusantara' => [
                'contact_person' => 'Agus Setiawan',
                'phone' => '0821-9988-7700',
                'email' => 'halo@komputernusantara.test',
                'address' => 'Jl. Cihampelas No. 120, Bandung',
            ],
        ];

        $suppliers = [];

        foreach ($data as $name => $attributes) {
            $suppliers[$name] = Supplier::query()->firstOrCreate(
                ['name' => $name],
                $attributes,
            );
        }

        return $suppliers;
    }

    /**
     * @return array<string, Location>
     */
    private function seedLocations(): array
    {
        $data = [
            'Gudang IT' => 'Rak penyimpanan perangkat komputer dan aksesoris.',
            'Ruang Administrasi' => 'Lemari penyimpanan media dan perlengkapan kantor.',
            'Ruang Rapat' => 'Perangkat display yang dipakai untuk presentasi.',
        ];

        $locations = [];

        foreach ($data as $name => $description) {
            $locations[$name] = Location::query()->firstOrCreate(
                ['name' => $name],
                ['description' => $description],
            );
        }

        return $locations;
    }

    /**
     * Daftar barang contoh beserta riwayat stok masuk/keluar.
     *
     * Stok akhir dihitung dari total masuk dikurangi total keluar. Beberapa
     * barang sengaja dibuat berada pada atau di bawah stok minimum agar
     * peringatan stok dapat diuji.
     *
     * @return array<int, array{
     *     code: string,
     *     name: string,
     *     category: string,
     *     supplier: string,
     *     location: string,
     *     unit: string,
     *     minimum_stock: int,
     *     description: string,
     *     movements: array<int, array{
     *         type: StockMovementType,
     *         quantity: int,
     *         days_ago: int,
     *         note: string
     *     }>
     * }>
     */
    private function items(): array
    {
        return [
            [
                'code' => 'BRG-1001',
                'name' => 'Mouse Wireless',
                'category' => 'Aksesoris Komputer',
                'supplier' => 'PT Digital Sarana',
                'location' => 'Gudang IT',
                'unit' => 'unit',
                'minimum_stock' => 10,
                'description' => 'Mouse nirkabel 2,4 GHz untuk workstation kantor.',
                'movements' => [
                    ['type' => StockMovementType::Inbound, 'quantity' => 40, 'days_ago' => 30, 'note' => 'Pembelian awal perlengkapan komputer.'],
                    ['type' => StockMovementType::Outbound, 'quantity' => 8, 'days_ago' => 12, 'note' => 'Permintaan divisi desain.'],
                ],
            ],
            [
                'code' => 'BRG-1002',
                'name' => 'Keyboard Mechanical',
                'category' => 'Aksesoris Komputer',
                'supplier' => 'PT Digital Sarana',
                'location' => 'Gudang IT',
                'unit' => 'unit',
                'minimum_stock' => 5,
                'description' => 'Keyboard mekanikal 87 tombol untuk kebutuhan input data.',
                'movements' => [
                    ['type' => StockMovementType::Inbound, 'quantity' => 20, 'days_ago' => 28, 'note' => 'Pembelian awal perlengkapan komputer.'],
                    ['type' => StockMovementType::Outbound, 'quantity' => 5, 'days_ago' => 9, 'note' => 'Penggantian keyboard rusak di ruang administrasi.'],
                ],
            ],
            [
                'code' => 'BRG-1003',
                'name' => 'Kabel HDMI 2 Meter',
                'category' => 'Kabel & Adaptor',
                'supplier' => 'CV Teknologi Mandiri',
                'location' => 'Gudang IT',
                'unit' => 'pcs',
                'minimum_stock' => 10,
                'description' => 'Kabel HDMI male-to-male untuk monitor dan proyektor.',
                'movements' => [
                    ['type' => StockMovementType::Inbound, 'quantity' => 10, 'days_ago' => 25, 'note' => 'Pembelian kabel untuk ruang rapat.'],
                    ['type' => StockMovementType::Outbound, 'quantity' => 7, 'days_ago' => 6, 'note' => 'Pemasangan proyektor di ruang rapat.'],
                ],
            ],
            [
                'code' => 'BRG-1004',
                'name' => 'Flashdisk 64GB',
                'category' => 'Media Penyimpanan',
                'supplier' => 'CV Teknologi Mandiri',
                'location' => 'Ruang Administrasi',
                'unit' => 'pcs',
                'minimum_stock' => 8,
                'description' => 'Flashdisk USB 3.0 berkapasitas 64 GB untuk distribusi data.',
                'movements' => [
                    ['type' => StockMovementType::Inbound, 'quantity' => 15, 'days_ago' => 21, 'note' => 'Pembelian media penyimpanan kantor.'],
                    ['type' => StockMovementType::Outbound, 'quantity' => 7, 'days_ago' => 4, 'note' => 'Dibagikan untuk dokumentasi kegiatan.'],
                ],
            ],
            [
                'code' => 'BRG-1005',
                'name' => 'Monitor LED 24 Inci',
                'category' => 'Perangkat Display',
                'supplier' => 'Toko Komputer Nusantara',
                'location' => 'Gudang IT',
                'unit' => 'unit',
                'minimum_stock' => 2,
                'description' => 'Monitor LED full HD 24 inci untuk meja kerja staf.',
                'movements' => [
                    ['type' => StockMovementType::Inbound, 'quantity' => 6, 'days_ago' => 18, 'note' => 'Pembelian monitor untuk penambahan workstation.'],
                    ['type' => StockMovementType::Outbound, 'quantity' => 1, 'days_ago' => 3, 'note' => 'Pemasangan monitor di meja staf baru.'],
                ],
            ],
            [
                'code' => 'BRG-1006',
                'name' => 'Proyektor Mini',
                'category' => 'Perangkat Display',
                'supplier' => 'Toko Komputer Nusantara',
                'location' => 'Ruang Rapat',
                'unit' => 'unit',
                'minimum_stock' => 2,
                'description' => 'Proyektor portabel untuk presentasi dan rapat internal.',
                'movements' => [
                    ['type' => StockMovementType::Inbound, 'quantity' => 3, 'days_ago' => 14, 'note' => 'Pembelian proyektor untuk ruang rapat.'],
                    ['type' => StockMovementType::Outbound, 'quantity' => 2, 'days_ago' => 2, 'note' => 'Dipinjam untuk kegiatan pelatihan di luar kantor.'],
                ],
            ],
        ];
    }
}
