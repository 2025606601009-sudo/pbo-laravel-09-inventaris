<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Trait perilaku stok yang dipakai ulang oleh model Item.
 *
 * Trait dipilih agar aturan "stok menipis" tidak ditulis berulang di
 * controller, service, maupun view.
 */
trait HasStockLevel
{
    /**
     * Barang dianggap menipis jika stok sama dengan atau di bawah batas minimum.
     */
    public function isLowStock(): bool
    {
        return (int) $this->stock <= (int) $this->minimum_stock;
    }

    /**
     * Barang dianggap habis jika stoknya nol.
     */
    public function isOutOfStock(): bool
    {
        return (int) $this->stock === 0;
    }

    /**
     * Label status stok untuk ditampilkan di antarmuka.
     */
    public function stockStatus(): string
    {
        if ($this->isOutOfStock()) {
            return 'Habis';
        }

        if ($this->isLowStock()) {
            return 'Menipis';
        }

        return 'Aman';
    }

    /**
     * Scope Eloquent: hanya barang dengan stok menipis atau habis.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('stock', '<=', 'minimum_stock');
    }

    /**
     * Scope Eloquent: hanya barang yang stoknya habis.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeOutOfStock(Builder $query): Builder
    {
        return $query->where('stock', 0);
    }

    /**
     * Scope Eloquent: hanya barang dengan stok di atas batas minimum.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeStockSafe(Builder $query): Builder
    {
        return $query->whereColumn('stock', '>', 'minimum_stock');
    }
}
