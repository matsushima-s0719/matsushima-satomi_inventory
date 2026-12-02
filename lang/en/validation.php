<?php

return [
    'accepted' => ':attributeを承認してください。',
    'boolean' => ':attributeには、trueかfalseを指定してください。',
    'confirmed' => ':attributeと確認用入力が一致しません。',
    'current_password' => '現在のパスワードが正しくありません。',
    'date' => ':attributeには有効な日付を指定してください。',
    'email' => ':attributeには有効なメールアドレスを指定してください。',
    'exists' => '選択された:attributeは正しくありません。',
    'in' => '選択された:attributeは正しくありません。',
    'integer' => ':attributeには整数を指定してください。',
    'max' => [
        'array' => ':attributeの項目数は:max個以下にしてください。',
        'file' => ':attributeには:max KB以下のファイルを指定してください。',
        'numeric' => ':attributeには:max以下の数字を指定してください。',
        'string' => ':attributeは:max文字以内で入力してください。',
    ],
    'min' => [
        'array' => ':attributeの項目数は:min個以上にしてください。',
        'file' => ':attributeには:min KB以上のファイルを指定してください。',
        'numeric' => ':attributeには:min以上の数字を指定してください。',
        'string' => ':attributeは:min文字以上で入力してください。',
    ],
    'numeric' => ':attributeには数字を指定してください。',
    'password' => [
        'letters' => ':attributeには少なくとも1つの英字を含めてください。',
        'mixed' => ':attributeには少なくとも1つの大文字と小文字を含めてください。',
        'numbers' => ':attributeには少なくとも1つの数字を含めてください。',
        'symbols' => ':attributeには少なくとも1つの記号を含めてください。',
        'uncompromised' => '指定された:attributeは情報漏洩の危険があるため、別のものを指定してください。',
    ],
    'required' => ':attributeは必ず入力してください。',
    'string' => ':attributeには文字列を指定してください。',
    'unique' => '指定された:attributeは既に使用されています。',

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    'attributes' => [
        'name' => '名前',
        'email' => 'メールアドレス',
        'password' => 'パスワード',
        'item_code' => '商品コード',
        'category_id' => 'カテゴリ',
        'supplier_id' => '仕入先',
        'unit' => '単位',
        'price' => '単価',
        'stock' => '在庫数',
        'reorder_point' => '発注点',
        'description' => '備考',
        'contact_person' => '担当者名',
        'phone' => '電話番号',
        'address' => '住所',
        'item_id' => '商品',
        'type' => '区分',
        'quantity' => '数量',
        'note' => '備考',
    ],
];