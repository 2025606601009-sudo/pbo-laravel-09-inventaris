<?php

namespace Tests\Feature\Inventory;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_menampilkan_ringkasan_inventaris(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $supplier = Supplier::factory()->create();
        $location = Location::factory()->create();

        Item::factory()->count(3)->create([
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
            'location_id' => $location->id,
        ]);
        Item::factory()->lowStock()->create([
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
            'location_id' => $location->id,
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->where('stats.items', 4)
                ->where('stats.categories', 1)
                ->where('stats.suppliers', 1)
                ->where('stats.low_stock', 1)
            );
    }

    public function test_laporan_stok_dapat_difilter_berdasarkan_status(): void
    {
        $user = User::factory()->create();
        Item::factory()->lowStock()->create(['name' => 'Barang Menipis']);
        Item::factory()->create(['name' => 'Barang Aman', 'stock' => 50, 'minimum_stock' => 5]);

        $this->actingAs($user)
            ->get('/reports/stock?status=menipis')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Reports/Stock')
                ->has('items.data', 1)
                ->where('items.data.0.name', 'Barang Menipis')
            );
    }
}
