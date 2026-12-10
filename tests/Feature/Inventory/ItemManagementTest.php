<?php

namespace Tests\Feature\Inventory;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get('/items')->assertRedirect(route('login'));
    }

    public function test_pengguna_biasa_dapat_melihat_daftar_barang(): void
    {
        $user = User::factory()->create();
        Item::factory()->count(2)->create();

        $this->actingAs($user)->get('/items')->assertOk();
    }

    public function test_pengguna_biasa_tidak_boleh_membuka_form_tambah_barang(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/items/create')->assertForbidden();
    }

    public function test_pengguna_biasa_tidak_boleh_mengelola_kategori(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/categories')->assertForbidden();
        $this->actingAs($user)->get('/suppliers')->assertForbidden();
        $this->actingAs($user)->get('/locations')->assertForbidden();
    }

    public function test_admin_dapat_menambah_barang_baru(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        $supplier = Supplier::factory()->create();
        $location = Location::factory()->create();

        $response = $this->actingAs($admin)->post('/items', [
            'code' => 'BRG-9001',
            'name' => 'Kertas HVS A4',
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
            'location_id' => $location->id,
            'unit' => 'rim',
            'stock' => 25,
            'minimum_stock' => 5,
            'description' => 'Kertas untuk keperluan administrasi.',
        ]);

        $item = Item::query()->where('code', 'BRG-9001')->first();

        $this->assertNotNull($item);
        $response->assertRedirect(route('items.show', $item));
        $this->assertDatabaseHas('items', [
            'code' => 'BRG-9001',
            'name' => 'Kertas HVS A4',
            'stock' => 25,
            'minimum_stock' => 5,
        ]);
    }

    public function test_admin_dapat_menambah_kategori(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post('/categories', [
            'name' => 'Alat Tulis Kantor',
            'description' => 'Perlengkapan administrasi.',
        ]);

        $response->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Alat Tulis Kantor']);
    }

    public function test_kategori_tidak_dapat_dihapus_jika_masih_dipakai_barang(): void
    {
        $admin = User::factory()->admin()->create();
        $item = Item::factory()->create();

        $response = $this->actingAs($admin)->delete("/categories/{$item->category_id}");

        $response->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', ['id' => $item->category_id]);
    }
}
