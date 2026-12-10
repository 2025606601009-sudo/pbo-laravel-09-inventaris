<?php

namespace App\Domain\Stock;

/**
 * Transaksi stok keluar: mengurangi stok dan menolak jika tidak mencukupi.
 *
 * Perilaku berbeda dari InboundStock terlihat pada validasi stok dan
 * perhitungan stok baru.
 */
final class OutboundStock extends StockMovement
{
    public function type(): StockMovementType
    {
        return StockMovementType::Outbound;
    }

    protected function ensureStockIsAvailable(int $currentStock): void
    {
        if ($currentStock < $this->quantity) {
            throw InsufficientStockException::forItem($this->item, $this->quantity);
        }
    }

    protected function calculateNewStock(int $currentStock): int
    {
        return $currentStock - $this->quantity;
    }
}
