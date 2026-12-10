<?php

namespace App\Services;

use App\Models\Item;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * Service untuk membangun query daftar barang beserta filter.
 *
 * Dengan memusatkan filter di service, halaman daftar barang dan laporan
 * stok memakai aturan pencarian yang sama.
 */
final class ItemQueryService
{
    /**
     * @param  array<string, mixed>  $filters
     * @return Builder<Item>
     */
    public function query(array $filters): Builder
    {
        $search = trim((string) ($filters['q'] ?? ''));

        return Item::query()
            ->with(['category', 'supplier', 'location'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when(
                filled($filters['category'] ?? null),
                fn (Builder $query) => $query->where('category_id', $filters['category']),
            )
            ->when(
                filled($filters['location'] ?? null),
                fn (Builder $query) => $query->where('location_id', $filters['location']),
            )
            ->when(
                ($filters['status'] ?? null) === 'menipis',
                fn (Builder $query) => $query->lowStock(),
            )
            ->when(
                ($filters['status'] ?? null) === 'habis',
                fn (Builder $query) => $query->outOfStock(),
            )
            ->when(
                ($filters['status'] ?? null) === 'aman',
                fn (Builder $query) => $query->stockSafe(),
            )
            ->orderBy('name');
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, Item>
     */
    public function paginate(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        return $this->query($filters)
            ->paginate($perPage)
            ->withQueryString();
    }
}
