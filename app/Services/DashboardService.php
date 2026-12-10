<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Collection;

/**
 * Service penyusun data dashboard.
 *
 * Controller hanya memanggil service ini lalu mengirim hasilnya ke Inertia.
 */
final class DashboardService
{
    public function __construct(private readonly StockReportService $reports) {}

    /**
     * @return array{
     *     items: int, total_stock: int, low_stock: int, out_of_stock: int,
     *     categories: int, suppliers: int, locations: int, movements_today: int
     * }
     */
    public function summary(): array
    {
        return [
            ...$this->reports->stockSummary(),
            'categories' => Category::query()->count(),
            'suppliers' => Supplier::query()->count(),
            'locations' => Location::query()->count(),
            'movements_today' => StockMovement::query()
                ->whereDate('moved_at', today())
                ->count(),
        ];
    }

    /**
     * @return Collection<int, Item>
     */
    public function lowStockItems(int $limit = 5): Collection
    {
        return Item::query()
            ->with(['category', 'location'])
            ->lowStock()
            ->orderBy('stock')
            ->orderBy('name')
            ->limit($limit)
            ->get();
    }

    /**
     * @return Collection<int, StockMovement>
     */
    public function recentMovements(int $limit = 5): Collection
    {
        return StockMovement::query()
            ->with(['item', 'user'])
            ->latest('moved_at')
            ->latest('id')
            ->limit($limit)
            ->get();
    }
}
