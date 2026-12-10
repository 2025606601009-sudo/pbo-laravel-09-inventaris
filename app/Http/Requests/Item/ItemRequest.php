<?php

namespace App\Http\Requests\Item;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Aturan validasi dasar barang yang dipakai ulang oleh request create/update.
 */
abstract class ItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * @return array<string, mixed>
     */
    protected function baseRules(): array
    {
        return [
            'code' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9._\/-]+$/'],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'location_id' => ['required', 'integer', 'exists:locations,id'],
            'unit' => ['required', 'string', 'max:20'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'code' => 'kode barang',
            'name' => 'nama barang',
            'category_id' => 'kategori',
            'supplier_id' => 'supplier',
            'location_id' => 'lokasi',
            'unit' => 'satuan',
            'stock' => 'jumlah stok',
            'minimum_stock' => 'stok minimum',
            'description' => 'deskripsi',
        ];
    }

    protected function ignoredItemId(): int|string|null
    {
        $item = $this->route('item');

        return $item instanceof Item ? $item->getKey() : $item;
    }
}
