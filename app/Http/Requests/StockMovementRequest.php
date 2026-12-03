<?php

namespace App\Http\Requests;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StockMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'item_id'  => ['required', 'exists:items,id'],
            'type'     => ['required', 'in:in,out'],
            'quantity' => ['required', 'integer', 'min:1'],
            'note'     => ['nullable', 'string', 'max:255'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            if ($this->input('type') === 'out') {
                $item = Item::find($this->input('item_id'));
                $quantity = (int) $this->input('quantity');

                if ($item && $quantity > $item->stock) {
                    $validator->errors()->add(
                        'quantity',
                        "在庫数が不足しています（現在の在庫数：{$item->stock}）。"
                    );
                }
            }
        });
    }

    public function attributes(): array
    {
        return [
            'item_id'  => '商品',
            'type'     => '種別',
            'quantity' => '数量',
            'note'     => '備考',
        ];
    }
}