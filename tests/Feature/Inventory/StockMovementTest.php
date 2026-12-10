<?php

namespace Tests\Feature\Inventory;

use App\Domain\Stock\InsufficientStockException;
use App\Domain\Stock\StockMovementType;
use App\Models\Item;
use App\Models\User;
use App\Services\StockMovementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockMovementTest extends TestCase
{
    use RefreshDatabase;

    public function test_stok_masuk_menambah_stok_dan_menyimpan_riwayat(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create(['stock' => 5]);

        $movement = app(StockMovementService::class)->record(
            $item,
            StockMovementType::Inbound,
            4,
            $user,
            'Pembelian rutin',
        );

        $this->assertSame(9, $item->fresh()->stock);
        $this->assertSame(4, $movement->quantity);
        $this->assertSame(9, $movement->stock_after);
        $this->assertDatabaseHas('stock_movements', [
            'item_id' => $item->id,
            'user_id' => $user->id,
            'type' => 'masuk',
            'quantity' => 4,
            'stock_after' => 9,
        ]);
    }

    public function test_stok_keluar_mengurangi_stok(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create(['stock' => 10]);

        app(StockMovementService::class)->record(
            $item,
            StockMovementType::Outbound,
            3,
            $user,
        );

        $this->assertSame(7, $item->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'item_id' => $item->id,
            'type' => 'keluar',
            'quantity' => 3,
            'stock_after' => 7,
        ]);
    }

    public function test_stok_keluar_melebihi_stok_ditolak_dan_stok_tidak_berubah(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create(['stock' => 2]);

        try {
            app(StockMovementService::class)->record(
                $item,
                StockMovementType::Outbound,
                5,
                $user,
            );
            $this->fail('Transaksi stok keluar seharusnya ditolak.');
        } catch (InsufficientStockException $exception) {
            $this->assertSame(2, $exception->available);
            $this->assertSame(5, $exception->requested);
        }

        $this->assertSame(2, $item->fresh()->stock);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_pengguna_dapat_mencatat_transaksi_lewat_form(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create(['stock' => 10]);

        $response = $this->actingAs($user)->post('/movements', [
            'item_id' => $item->id,
            'type' => 'keluar',
            'quantity' => 3,
            'moved_at' => today()->toDateString(),
            'note' => 'Permintaan divisi umum',
        ]);

        $response->assertRedirect(route('movements.index'));
        $this->assertSame(7, $item->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'item_id' => $item->id,
            'user_id' => $user->id,
            'type' => 'keluar',
            'quantity' => 3,
        ]);
    }

    public function test_form_menolak_jumlah_keluar_yang_tidak_mencukupi(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create(['stock' => 1]);

        $response = $this->actingAs($user)
            ->from(route('movements.create'))
            ->post('/movements', [
                'item_id' => $item->id,
                'type' => 'keluar',
                'quantity' => 8,
                'moved_at' => today()->toDateString(),
            ]);

        $response->assertRedirect(route('movements.create'));
        $this->assertSame(1, $item->fresh()->stock);
        $this->assertDatabaseCount('stock_movements', 0);
    }
}
