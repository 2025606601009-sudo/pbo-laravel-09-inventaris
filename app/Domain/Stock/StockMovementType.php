<?php

namespace App\Domain\Stock;

/**
 * Enum jenis transaksi stok.
 *
 * Nilai enum disimpan langsung ke kolom stock_movements.type.
 */
enum StockMovementType: string
{
    case Inbound = 'masuk';
    case Outbound = 'keluar';

    /**
     * Label berbahasa Indonesia untuk antarmuka.
     */
    public function label(): string
    {
        return match ($this) {
            self::Inbound => 'Stok Masuk',
            self::Outbound => 'Stok Keluar',
        };
    }

    /**
     * Apakah transaksi ini menambah stok?
     */
    public function isInbound(): bool
    {
        return $this === self::Inbound;
    }
}
