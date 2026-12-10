<?php

namespace App\Domain\Stock;

use App\Models\Item;

/**
 * Implementasi konkret pemeriksaan stok minimum.
 *
 * Class ini final agar aturan peringatan stok tidak diubah sembarangan
 * melalui inheritance. Data tetap diambil dari model Item melalui relasi.
 */
final class StockAlert implements StockAlertInterface
{
    public function __construct(private readonly Item $item) {}

    /**
     * Factory statis yang memudahkan pemakaian: StockAlert::for($item).
     */
    public static function for(Item $item): self
    {
        return new self($item);
    }

    public function item(): Item
    {
        return $this->item;
    }

    public function isLowStock(): bool
    {
        return $this->item->isLowStock();
    }

    public function isOutOfStock(): bool
    {
        return $this->item->isOutOfStock();
    }

    public function minimumStock(): int
    {
        return (int) $this->item->minimum_stock;
    }

    public function shortage(): int
    {
        return max(0, $this->minimumStock() - (int) $this->item->stock);
    }
}
