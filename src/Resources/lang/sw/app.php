<?php

return [
    'acl' => [
        'notify-customer' => 'Mjulishe Mteja',
        'pre-order' => 'Agizo la Mapema',
    ],

    'admin' => [
        'configuration' => [
            'info' => 'Weka chaguo za agizo la mapema.',
            'title' => 'Agizo la Mapema',

            'settings' => [
                'info' => 'Weka chaguo za agizo la mapema.',
                'title' => 'Mipangilio',
            ],

            'system' => [
                'accept-until' => 'Pokea Maagizo ya Mapema Hadi',
                'auto-cancel-days' => 'Ghairi Salio Lisilolipwa Baada ya (Siku)',
                'complete-payment' => 'Malipo Kamili',
                'default-message' => 'Agiza mapema sasa, lipa kilichobaki kikirudi kwenye hisa.',
                'enable-automatic-mail' => 'Wezesha Barua Pepe za Kiotomatiki',
                'enable-pre-order' => 'Wezesha Agizo la Mapema',
                'max-qty' => 'Kiasi cha Juu cha Agizo la Mapema',
                'message' => 'Ujumbe',
                'partial-payment' => 'Malipo ya Sehemu',
                'pre-order-percent' => 'Asilimia ya Agizo la Mapema',
                'pre-order-type' => 'Aina ya Agizo la Mapema',

                'general' => [
                    'info' => 'Weka aina ya agizo la mapema, asilimia yake na ujumbe.',
                    'title' => 'Jumla',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'Imeghairiwa',
            'complete-payment' => 'Malipo Kamili',
            'completed' => 'Imekamilika',
            'customer-email' => 'Barua Pepe ya Mteja',
            'customer-name' => 'Jina la Mteja',
            'date' => 'Tarehe',
            'email-sent' => 'Barua Pepe Imetumwa',
            'id' => 'Kitambulisho',
            'no' => 'Hapana',
            'not-applicable' => 'Haitumiki',
            'notify-customer' => 'Mjulishe Mteja',
            'order-id' => 'Kitambulisho cha Agizo',
            'paid-amount' => 'Kiasi Kilicholipwa',
            'partial-payment' => 'Malipo ya Sehemu',
            'payment-order-id' => 'Kitambulisho cha Agizo la Malipo',
            'pending' => 'Inasubiri',
            'pre-order-type' => 'Aina ya Agizo la Mapema',
            'processing' => 'Inashughulikiwa',
            'product-name' => 'Jina la Bidhaa',
            'reference-order' => 'Agizo la Marejeleo',
            'remaining-amount' => 'Kilichobaki',
            'status' => 'Hali',
            'yes' => 'Ndiyo',
        ],

        'layouts' => [
            'pre-order' => 'Agizo la Mapema',
        ],

        'orders' => [
            'amount' => 'Kiasi',
            'awaiting-payment' => 'Inasubiri malipo',
            'balance' => 'Salio',
            'not-raised' => 'Bado halijatolewa',
            'paid' => 'Imelipwa',
            'reservation' => 'Uhifadhi',
            'this-order' => 'Agizo hili',
        ],

        'pre-orders' => [
            'mass-notify-error' => 'Barua pepe ya taarifa ya hisa haikutumwa.',
            'mass-notify-partial-success' => 'Barua pepe imetumwa kwa mafanikio. Isipokuwa kwa agizo ( :order_ids )',
            'mass-notify-success' => 'Barua pepe ya taarifa ya hisa imetumwa kwa mafanikio.',
            'no-records-available' => 'Hakuna Rekodi Zilizopo.',
            'no-records-hint' => 'Jaribu kubadilisha vichujio vyako, au angalia tena baadaye mara data itakapoongezwa.',
            'title' => 'Maagizo ya Mapema',
        ],
    ],

    'mail' => [
        'due' => 'Kiasi kinachodaiwa',
        'paid' => 'Kiasi kilicholipwa',
        'restock-note' => 'Tutakutumia barua pepe mara tu bidhaa itakaporudi kwenye hisa.',
        'view-order' => 'Tazama agizo lako',

        'confirmation' => [
            'info' => 'Asante kwa kuagiza mapema :name. Tumepokea :paid, na kiasi kilichobaki :remaining kitadaiwa mara bidhaa itakaporudi kwenye hisa. Tutakujulisha mara tu itakapofika.',
            'subject' => 'Agizo lako la mapema limethibitishwa',
        ],

        'in-stock' => [
            'dear' => 'Mpendwa :name',
            'info' => 'Bidhaa :name sasa imefika kwenye hisa. <a style="color:#0041FF" href=":link">Bofya hapa</a> kukamilisha agizo la mapema.',
            'subject' => 'Taarifa ya bidhaa kuwa kwenye hisa',
        ],

        'reminder' => [
            'complete' => 'Kamilisha agizo lako la mapema',
            'info' => ':name imerudi kwenye hisa. Kiasi kilichobaki :remaining bado kinasubiri kwa agizo lako la mapema.',
            'subject' => 'Kamilisha malipo ya agizo lako la mapema',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'Malipo yamefanyika kwa agizo hili',
                    'preorder-payment' => 'Malipo ya agizo la mapema hayawezi kuongezwa pamoja na bidhaa nyingine.',
                    'product-not-added' => 'Bidhaa haiwezi kuongezwa pamoja na malipo ya agizo la mapema.',
                    'quantity-error' => 'Kiasi kilichoombwa hakipatikani kwa agizo la mapema.',
                    'quantity-update-error' => 'Kiasi cha malipo ya agizo la mapema hakiwezi kusasishwa.',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>Inapatikana tarehe:</span> :date',
                    'available-soon-for-preorder' => 'Inapatikana hivi karibuni',
                    'complete-preorder' => 'Kamilisha Agizo la Mapema',
                    'complete-preorder-error' => 'Malipo ya agizo la mapema hayakuweza kukamilika.',
                    'payment-order' => 'Agizo la Malipo',
                    'percent-to-pay' => 'Lipa :percent% kama Agizo la Mapema.',
                    'preorder' => 'Agizo la Mapema',
                    'preorder-information' => 'Taarifa za Agizo la Mapema',
                    'preorder-summary' => 'Agizo hili lina bidhaa za agizo la mapema.',
                    'reference-order' => 'Agizo la Marejeleo',
                    'status' => 'Hali : ',
                    'type' => 'Aina : ',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>Inapatikana Tarehe:</span> :date',
            'preorder' => 'Agizo la Mapema',
        ],
    ],
];
