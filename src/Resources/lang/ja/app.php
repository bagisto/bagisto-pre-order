<?php

return [
    'acl' => [
        'notify-customer' => '顧客に通知',
        'pre-order' => '予約注文',
    ],

    'admin' => [
        'configuration' => [
            'info' => '予約オプションを設定します。',
            'title' => '予約',

            'settings' => [
                'info' => '予約オプションを設定します。',
                'title' => '設定',
            ],

            'system' => [
                'accept-until' => '予約注文の受付期限',
                'auto-cancel-days' => '未払い残額を取り消すまでの日数',
                'complete-payment' => '完全な支払い',
                'default-message' => '今すぐ予約注文して、入荷時に残額をお支払いください。',
                'enable-automatic-mail' => '自動メールを有効にする',
                'enable-pre-order' => '予約を有効にする',
                'max-qty' => '予約注文の最大数量',
                'message' => 'メッセージ',
                'partial-payment' => '部分支払い',
                'pre-order-percent' => '予約パーセント',
                'pre-order-type' => '予約タイプ',

                'general' => [
                    'info' => '予約タイプ、予約パーセンテージ、およびメッセージを設定します。',
                    'title' => '一般',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'キャンセル',
            'complete-payment' => '完全支払い',
            'completed' => '完了',
            'customer-email' => '顧客メールアドレス',
            'customer-name' => '顧客名',
            'date' => '日付',
            'email-sent' => 'メール送信済み',
            'id' => 'ID',
            'no' => 'いいえ',
            'not-applicable' => '該当なし',
            'notify-customer' => '顧客に通知',
            'order-id' => '注文ID',
            'paid-amount' => '支払金額',
            'partial-payment' => '一部支払い',
            'payment-order-id' => '支払い注文ID',
            'pending' => '保留中',
            'pre-order-type' => '事前注文タイプ',
            'processing' => '処理中',
            'product-name' => '製品名',
            'reference-order' => '参照注文',
            'remaining-amount' => '残高',
            'status' => 'ステータス',
            'yes' => 'はい',
        ],

        'layouts' => [
            'pre-order' => '予約注文',
        ],

        'orders' => [
            'amount' => '金額',
            'awaiting-payment' => '支払い待ち',
            'balance' => '残額',
            'not-raised' => '未作成',
            'paid' => '支払い済み',
            'reservation' => '予約',
            'this-order' => 'この注文',
        ],

        'pre-orders' => [
            'mass-notify-error' => '在庫通知メールの送信に失敗しました。',
            'mass-notify-partial-success' => 'メールが正常に送信されました。注文を除く ( :order_ids )',
            'mass-notify-success' => '在庫通知メールが正常に送信されました。',
            'no-records-available' => '利用可能なレコードはありません。',
            'no-records-hint' => 'フィルターを調整するか、データが追加された後にもう一度ご確認ください。',
            'title' => '予約注文',
        ],
    ],

    'mail' => [
        'due' => 'お支払い残額',
        'paid' => 'お支払い済み金額',
        'restock-note' => '入荷次第、メールでお知らせします。',
        'view-order' => 'ご注文を確認する',

        'confirmation' => [
            'info' => ':name のご予約注文ありがとうございます。:paid を受領いたしました。残額 :remaining は商品が再入荷した際にお支払いいただきます。入荷次第ご連絡いたします。',
            'subject' => 'ご予約注文が確定しました',
        ],

        'in-stock' => [
            'dear' => ':name 様',
            'info' => '商品 :name は現在在庫があります。予約を完了するには<a style="color:#0041FF" href=":link">こちら</a>をクリックしてください。',
            'subject' => '在庫商品の通知',
        ],

        'reminder' => [
            'complete' => '予約注文を完了する',
            'info' => ':name が再入荷しました。ご予約注文の残額 :remaining が未払いです。',
            'subject' => 'ご予約注文のお支払いを完了してください',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'この注文に対する支払いが完了しています。',
                    'preorder-payment' => '他の商品と一緒に予約支払いを追加できません。',
                    'product-not-added' => '予約金で商品を追加できません。',
                    'quantity-error' => '予約用に要求された数量は利用できません。',
                    'quantity-update-error' => '予約支払いの数量を更新できません。',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>利用可能日：</span> :date',
                    'available-soon-for-preorder' => 'すぐに予約できるようになります',
                    'complete-preorder' => '予約を完了する',
                    'complete-preorder-error' => '予約支払いが完了しませんでした。',
                    'payment-order' => '支払い注文',
                    'percent-to-pay' => '予約金として :percent% を支払う。',
                    'preorder' => '予約',
                    'preorder-information' => '予約情報',
                    'preorder-summary' => 'この注文には予約商品が含まれています。',
                    'reference-order' => '参照注文',
                    'status' => 'ステータス：',
                    'type' => 'タイプ：',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>利用可能日：</span> :date',
            'preorder' => '予約',
        ],
    ],
];
