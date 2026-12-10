<?php

namespace App\Http\Requests\Item;

use Illuminate\Validation\Rule;

class UpdateItemRequest extends ItemRequest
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
                Rule::unique('items', 'code')->ignore($this->ignoredItemId()),
            ],
        ];
    }
}
