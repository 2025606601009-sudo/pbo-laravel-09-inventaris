<?php

namespace App\Services;

use App\Domain\Stock\InboundStock;
use App\Domain\Stock\InsufficientStockException;
use App\Domain\Stock\OutboundStock;
use App\Domain\Stock\StockMovement;
use App\Domain\Stock\StockMovementType;
use App\Models\Item;
use App\Models\StockMovement as StockMovementModel;
use App\Models\User;
use Carbon\CarbonInterface;

/**
 * Service Layer untuk mencatat transaksi stok.
 *
 * Controller tidak perlu mengetahui cara memilih class domain atau cara
 * menyimpan stok. Semua logika bisnis transaksi berada di sini dan di
 * class StockMovement.
 */
final class StockMovementService
{
    /**
     * @throws InsufficientStockException
     */
    public function record(
        Item $item,
        StockMovementType $type,
        int $quantity,
        User $recordedBy,
        ?string $note = null,
        ?CarbonInterface $movedAt = null,
    ): StockMovementModel {
        $movement = match ($type) {
            StockMovementType::Inbound => new InboundStock($item, $quantity, $recordedBy, $note, $movedAt),
            StockMovementType::Outbound => new OutboundStock($item, $quantity, $recordedBy, $note, $movedAt),
        };

        return $movement->commit();
    }

    /**
     * Mengembalikan objek domain tanpa menyimpannya, berguna untuk pengujian
     * atau pengecekan aturan stok sebelum transaksi dijalankan.
     */
    public function make(
        Item $item,
        StockMovementType $type,
        int $quantity,
        User $recordedBy,
        ?string $note = null,
        ?CarbonInterface $movedAt = null,
    ): StockMovement {
        return match ($type) {
            StockMovementType::Inbound => new InboundStock($item, $quantity, $recordedBy, $note, $movedAt),
            StockMovementType::Outbound => new OutboundStock($item, $quantity, $recordedBy, $note, $movedAt),
        };
    }
}
