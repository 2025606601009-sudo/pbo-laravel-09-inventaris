<?php

namespace App\Http\Requests;

use App\Domain\Stock\StockMovementType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StockMovementRequest extends FormRequest
{
    /**
     * Semua pengguna yang sudah login boleh mencatat transaksi stok.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'type' => ['required', Rule::in(array_column(StockMovementType::cases(), 'value'))],
            'quantity' => ['required', 'integer', 'min:1'],
            'moved_at' => ['required', 'date', 'before_or_equal:today'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'item_id' => 'barang',
            'type' => 'jenis transaksi',
            'quantity' => 'jumlah',
            'moved_at' => 'tanggal transaksi',
            'note' => 'catatan',
        ];
    }
}
