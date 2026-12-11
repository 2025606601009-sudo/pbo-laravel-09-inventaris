<?php

namespace App\Domain\Stock;

use App\Models\Item;
use App\Models\StockMovement as StockMovementModel;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Abstract class kerangka proses pergerakan stok.
 *
 * Pola Template Method dipakai di method final commit():
 * 1. kunci baris barang,
 * 2. validasi aturan khusus subclass,
 * 3. hitung stok baru,
 * 4. simpan stok dan riwayat dalam satu database transaction.
 *
 * Property dibuat protected agar hanya subclass yang dapat mengakses data
 * internal, sesuai prinsip enkapsulasi.
 */
abstract class StockMovement
{
    protected Item $item;

    protected int $quantity;

    protected User $recordedBy;

    protected ?string $note;

    protected CarbonInterface $movedAt;

    public function __construct(
        Item $item,
        int $quantity,
        User $recordedBy,
        ?string $note = null,
        ?CarbonInterface $movedAt = null,
    ) {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Jumlah transaksi stok minimal 1.');
        }

        $this->item = $item;
        $this->quantity = $quantity;
        $this->recordedBy = $recordedBy;
        $this->note = $note;
        $this->movedAt = $movedAt ?? now();
    }

    /**
     * Jenis transaksi ditentukan oleh subclass.
     */
    abstract public function type(): StockMovementType;

    /**
     * Validasi khusus subclass sebelum stok diubah.
     */
    abstract protected function ensureStockIsAvailable(int $currentStock): void;

    /**
     * Perhitungan stok baru yang berbeda untuk masuk dan keluar.
     */
    abstract protected function calculateNewStock(int $currentStock): int;

    /**
     * Method final: alur utama tidak boleh diubah oleh subclass.
     */
    final public function commit(): StockMovementModel
    {
        return DB::transaction(function (): StockMovementModel {
            /** @var Item $lockedItem */
            $lockedItem = Item::query()
                ->lockForUpdate()
                ->findOrFail($this->item->getKey());

            $currentStock = (int) $lockedItem->stock;

            $this->ensureStockIsAvailable($currentStock);

            $newStock = $this->calculateNewStock($currentStock);

            $lockedItem->update(['stock' => $newStock]);

            /** @var StockMovementModel $movement */
            $movement = $lockedItem->stockMovements()->create([
                'user_id' => $this->recordedBy->getKey(),
                'type' => $this->type(),
                'quantity' => $this->quantity,
                'stock_after' => $newStock,
                'moved_at' => $this->movedAt->toDateString(),
                'note' => $this->note,
            ]);

            // Sinkronkan objek Item yang dipegang pemanggil dengan stok terbaru.
            $this->item->setAttribute('stock', $newStock);

            return $movement;
        });
    }

    public function item(): Item
    {
        return $this->item;
    }

    public function quantity(): int
    {
        return $this->quantity;
    }

    public function movedAt(): CarbonInterface
    {
        return $this->movedAt;
    }

    public function note(): ?string
    {
        return $this->note;
    }

    public function setNote(?string $note): void
    {
        $this->note = $note;
    }
}
