<?php

namespace App\Domain\Stock;

use App\Models\Item;
use DomainException;

/**
 * Custom exception ketika jumlah stok keluar melebihi stok tersedia.
 *
 * Exception ini ditangkap di StockMovementController lalu diubah menjadi
 * pesan kesalahan yang mudah dipahami pengguna.
 */
final class InsufficientStockException extends DomainException
{
    public function __construct(
        public readonly string $itemName,
        public readonly int $available,
        public readonly int $requested,
    ) {
        parent::__construct(sprintf(
            'Stok barang "%s" tidak mencukupi. Tersedia %d, diminta %d.',
            $itemName,
            $available,
            $requested,
        ));
    }

    public static function forItem(Item $item, int $requested): self
    {
        return new self($item->name, (int) $item->stock, $requested);
    }
}
