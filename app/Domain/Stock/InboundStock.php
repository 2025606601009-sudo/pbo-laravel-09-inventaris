<?php

namespace App\Domain\Stock;

/**
 * Transaksi stok masuk: menambah jumlah stok barang.
 *
 * Class ini mewarisi seluruh proses dari StockMovement dan hanya
 * mengimplementasikan perbedaan perilakunya.
 */
final class InboundStock extends StockMovement
{
    public function type(): StockMovementType
    {
        return StockMovementType::Inbound;
    }

    protected function ensureStockIsAvailable(int $currentStock): void
    {
        // Stok masuk selalu boleh dicatat, tidak perlu validasi tambahan.
    }

    protected function calculateNewStock(int $currentStock): int
    {
        return $currentStock + $this->quantity;
    }
}
