<?php

namespace App\Http\Requests\Item;

use Illuminate\Validation\Rule;

class CreateItemRequest extends ItemRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ...$this->baseRules(),
            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Za-z0-9._\/-]+$/',
                Rule::unique('items', 'code'),
            ],
            // Stok awal hanya diisi saat membuat barang. Setelah itu stok
            // berubah hanya melalui transaksi masuk/keluar.
            'stock' => ['required', 'integer', 'min:0'],
        ];
    }
}
