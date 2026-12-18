<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $itemId = $this->route('item')?->id;

        $rules = [
            'name'          => ['required', 'string', 'max:100'],
            'category_id'   => ['required', 'exists:categories,id'],
            'supplier_id'   => ['required', 'exists:suppliers,id'],
            'unit'          => ['required', 'string', 'max:20'],
            'price'         => ['required', 'integer', 'min:0', 'max:1000000'],
            'reorder_point' => ['required', 'integer', 'min:0', 'max:9999'],
            'description'   => ['nullable', 'string', 'max:1000'],
        ];

        // 新規登録時のみ、商品コードと初期在庫数をチェックする
        if ($this->isMethod('post')) {
            $rules['item_code'] = [
                'required',
                'string',
                'max:50',
                'regex:/^ITM-\d{4}$/',
                Rule::unique('items', 'item_code')->ignore($itemId),
            ];
            $rules['stock'] = ['required', 'integer', 'min:0'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'item_code.required'      => '商品コードは必須です。',
            'item_code.max'           => '商品コードは50文字以内で入力してください。',
            'item_code.regex'         => '商品コードは「ITM-」＋数字4桁（例：ITM-0001）の形式で入力してください。',
            'item_code.unique'        => 'この商品コードはすでに登録されています。',
            'name.required'           => '商品名は必須です。',
            'name.max'                => '商品名は100文字以内で入力してください。',
            'category_id.required'    => 'カテゴリを選択してください。',
            'category_id.exists'      => '選択されたカテゴリが正しくありません。',
            'supplier_id.required'    => '仕入先を選択してください。',
            'supplier_id.exists'      => '選択された仕入先が正しくありません。',
            'unit.required'           => '単位は必須です。',
            'unit.max'                => '単位は20文字以内で入力してください。',
            'stock.required'          => '初期在庫数は必須です。',
            'stock.integer'           => '初期在庫数は整数で入力してください。',
            'stock.min'               => '初期在庫数は0以上で入力してください。',
            'price.required'          => '単価は必須です。',
            'price.integer'           => '単価は整数で入力してください。',
            'price.min'               => '単価は0以上で入力してください。',
            'price.max'               => '単価は1,000,000円以下で入力してください。',
            'reorder_point.required'  => '発注点は必須です。',
            'reorder_point.integer'   => '発注点は整数で入力してください。',
            'reorder_point.min'       => '発注点は0以上で入力してください。',
            'reorder_point.max'       => '発注点は9,999以下で入力してください。', // ← ここを1行追加
            'description.max'         => '備考は1000文字以内で入力してください。',
        ];
    }
}