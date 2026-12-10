<?php

namespace App\Services;

use App\Models\Item;
use App\Models\StockMovement;
use App\Models\StockMovement as StockMovementModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Service untuk laporan stok dan riwayat transaksi.
 *
 * Query dan agregat laporan tidak ditulis di controller agar kode tetap
 * rapi dan mudah dipelajari.
 */
final class StockReportService
{
    public function __construct(private readonly ItemQueryService $items) {}

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, Item>
     */
    public function stockPaginator(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->items->paginate($filters, $perPage);
    }

    /**
     * Ringkasan stok untuk dashboard dan halaman laporan.
     *
     * @return array{items: int, total_stock: int, low_stock: int, out_of_stock: int}
     */
    public function stockSummary(): array
    {
        return [
            'items' => Item::query()->count(),
            'total_stock' => (int) Item::query()->sum('stock'),
            'low_stock' => Item::query()->lowStock()->count(),
            'out_of_stock' => Item::query()->outOfStock()->count(),
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Builder<StockMovementModel>
     */
    public function movementQuery(array $filters): Builder
    {
        return StockMovement::query()
            ->with(['item.category', 'item.location', 'user'])
            ->when(
                filled($filters['item'] ?? null),
                fn (Builder $query) => $query->where('item_id', $filters['item']),
            )
            ->when(
                filled($filters['type'] ?? null),
                fn (Builder $query) => $query->where('type', $filters['type']),
            )
            ->betweenDates(
                filled($filters['date_from'] ?? null) ? (string) $filters['date_from'] : null,
                filled($filters['date_to'] ?? null) ? (string) $filters['date_to'] : null,
            )
            ->latest('moved_at')
            ->latest('id');
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, StockMovementModel>
     */
    public function movementPaginator(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->movementQuery($filters)
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Total jumlah barang masuk dan keluar sesuai filter.
     *
     * @param  array<string, mixed>  $filters
     * @return array{masuk: int, keluar: int}
     */
    public function movementTotals(array $filters): array
    {
        /** @var Collection<string, int|string> $totals */
        $totals = $this->movementQuery($filters)
            ->reorder()
            ->selectRaw('type, SUM(quantity) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return [
            'masuk' => (int) ($totals['masuk'] ?? 0),
            'keluar' => (int) ($totals['keluar'] ?? 0),
        ];
    }
}
