<?php

namespace App\Domain\Stock;

use App\Models\Item;

/**
 * Kontrak untuk pemeriksaan kondisi stok minimum.
 *
 * Interface membuat aturan peringatan stok bisa dipakai oleh class lain
 * tanpa terikat pada satu implementasi konkret.
 */
interface StockAlertInterface
{
    public function item(): Item;

    public function isLowStock(): bool;

    public function isOutOfStock(): bool;

    public function minimumStock(): int;

    /**
     * Kekurangan stok terhadap batas minimum (0 jika stok masih aman).
     */
    public function shortage(): int;
}
