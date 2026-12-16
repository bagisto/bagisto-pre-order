<?php

return [
    'acl' => [
        'notify-customer' => 'පාරිභෝගිකයට දැනුම් දරන්න',
        'pre-order' => 'පෙර ලැබීම',
    ],

    'admin' => [
        'configuration' => [
            'info' => 'පෙර ලබා දැමීමේ විකල්ප සකසන්න.',
            'title' => 'පෙර ලබා දැමීම',

            'settings' => [
                'info' => 'පෙර ලබා දැමීමේ සැකසුම් සකසන්න.',
                'title' => 'සැකසුම්',
            ],

            'system' => [
                'accept-until' => 'පෙර-ඇණවුම් භාර ගන්නේ මෙතෙක්',
                'auto-cancel-days' => 'ගෙවා නොමැති ඉතිරිය අවලංගු කරන්න (දින)',
                'complete-payment' => 'සම්පූර්ණ ගෙවීම',
                'default-message' => 'දැන් පෙර-ඇණවුම් කරන්න, තොගයට ආ විට ඉතිරිය ගෙවන්න.',
                'enable-automatic-mail' => 'ස්වයංක්රීය තැපැල් ක්‍රමය සක්‍රිය කරන්න',
                'enable-pre-order' => 'පෙර ලබා දැමීම සක්‍රිය කරන්න',
                'max-qty' => 'උපරිම පෙර-ඇණවුම් ප්‍රමාණය',
                'message' => 'සන්නිවේදනය',
                'partial-payment' => 'අඩු ගෙවීම',
                'pre-order-percent' => 'පෙර ලබා දැමීම් ප්‍රතිශතය',
                'pre-order-type' => 'පෙර ලබා දැමීම් වර්ගය',

                'general' => [
                    'info' => 'පෙර ලබා දැමීමේ වර්ගය, පෙර ලබා දැමීම් ප්‍රතිශත සහ පණිවුඩය සකසන්න.',
                    'title' => 'සාමාන්‍ය',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'අවලංගු',
            'complete-payment' => 'සම්පූර්ණ ගෙවීම',
            'completed' => 'සම්පූර්ණ විය',
            'customer-email' => 'පාරිභෝගිකයා ඊමේල්',
            'customer-name' => 'පාරිභෝගිකයා නම',
            'date' => 'දිනය',
            'email-sent' => 'ඊමේල් යවා ඇත',
            'id' => 'අංකය',
            'no' => 'නෑ',
            'not-applicable' => 'අදාළ නොවේ',
            'notify-customer' => 'පාරිභෝගිකයට දැනුම් දරන්න',
            'order-id' => 'ඇණවුම අංකය',
            'paid-amount' => 'ගෙවූ මුදල',
            'partial-payment' => 'අඩු ගෙවීම',
            'payment-order-id' => 'ගෙවූ ඇණවුම අංකය',
            'pending' => 'අර්ථ දැක්වීමට',
            'pre-order-type' => 'අරුත පෙළ වර්ගය',
            'processing' => 'ප්‍රාද්දී වෙමින්',
            'product-name' => 'නිෂ්පාදන නම',
            'reference-order' => 'යොමු ඇණවුම',
            'remaining-amount' => 'ඉතිරි මුදල',
            'status' => 'තත්ත්වය',
            'yes' => 'ඔව්',
        ],

        'layouts' => [
            'pre-order' => 'පෙර ලැබීම',
        ],

        'orders' => [
            'amount' => 'මුදල',
            'awaiting-payment' => 'ගෙවීම බලාපොරොත්තුවෙන්',
            'balance' => 'ශේෂය',
            'not-raised' => 'තවම සාදා නැත',
            'paid' => 'ගෙවා ඇත',
            'reservation' => 'වෙන් කිරීම',
            'this-order' => 'මෙම ඇණවුම',
        ],

        'pre-orders' => [
            'mass-notify-error' => 'නාගරිකයෙකුට නිෂ්පාදන ඇමතුම් ඊමේල් යවන ලදි නොවේ.',
            'mass-notify-partial-success' => 'ඊමේල් යැවීම සාර්ථකයි. ඇණවුම හැර ( :order_ids )',
            'mass-notify-success' => 'නාගරිකයෙකුට නිෂ්පාදන ඇමතුම් ඊමේල් එසේ හිමිකමින් යවන ලදි.',
            'no-records-available' => 'ලකුණු ප්‍රතිඵලය නැත.',
            'no-records-hint' => 'ඔබේ පෙරහන් සකසා බලන්න, නැතහොත් දත්ත එකතු වූ පසු නැවත පරීක්ෂා කරන්න.',
            'title' => 'පෙර ලබා දැමීම්',
        ],
    ],

    'mail' => [
        'due' => 'ගෙවිය යුතු මුදල',
        'paid' => 'ගෙවූ මුදල',
        'restock-note' => 'නැවත තොගයේ ලැබුණු විගස අපි ඔබට ඊමේල් කරමු.',
        'view-order' => 'ඔබේ ඇණවුම බලන්න',

        'confirmation' => [
            'info' => ':name පෙර-ඇණවුම් කිරීම ගැන ස්තූතියි. අපට :paid ලැබී ඇත, ඉතිරි :remaining භාණ්ඩය නැවත තොගයේ ලැබුණු විට ගෙවිය යුතුය. එය ලැබුණු වහාම අපි ඔබට දැනුම් දෙන්නෙමු.',
            'subject' => 'ඔබගේ පෙර-ඇණවුම තහවුරු කර ඇත',
        ],

        'in-stock' => [
            'dear' => 'ස්තුතියි :name',
            'info' => 'නිෂ්පාදන :name දැක්වීම දැන් ගන්නා ලදි. <a style="color:#0041FF" href=":link">මතක තබන්න</a>, පෙර ලබා දැමීම කිරීමට.',
            'subject' => 'නිෂ්පාදන ප්‍රතිඵල දැක්වීම',
        ],

        'reminder' => [
            'complete' => 'පෙර-ඇණවුම සම්පූර්ණ කරන්න',
            'info' => ':name නැවත තොගයේ ඇත. ඔබගේ පෙර-ඇණවුම සඳහා ඉතිරි :remaining තවම ගෙවා නොමැත.',
            'subject' => 'ඔබගේ පෙර-ඇණවුම් ගෙවීම සම්පූර්ණ කරන්න',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'මෙම ඇණවුම සම්පූර්ණ කර ඇත.',
                    'preorder-payment' => 'පෙර ලබා දැමීමේ ගෙවීම වෙනස් කිරීම් සමඟ අයෙකු නොවේ.',
                    'product-not-added' => 'පෙර ලබා දැමීම ගෙවිය හැකි නොසිටි නම් නොවේ.',
                    'quantity-error' => 'අවශ්‍ය වෛද්‍යවරයක් සඳහා ඉල්ලීම ලබා දී ඇත.',
                    'quantity-update-error' => 'පෙර ලබා දැමීමේ ප්‍රමාණය යළි වෙනස් කිරීම් නොවේ.',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>ලබා දැමීම වලින්:</span> :date',
                    'available-soon-for-preorder' => 'පෙර ලබා දැමීම සඳහා ඉල්ලුම් වෙත',
                    'complete-preorder' => 'පෙර ලබා දැමීම අවසානයක්',
                    'complete-preorder-error' => 'පෙර ලබා දැමීමේ ගෙවීම සම්පුර්ණ නොවිය.',
                    'payment-order' => 'ගෙවීම් ඇණවුම',
                    'percent-to-pay' => 'පෙර ලබා දැමීමට :percent% ගෙවිය යුතුය.',
                    'preorder' => 'පෙර ලබා දැමීම',
                    'preorder-information' => 'පෙර ලබා දැමීමේ තොරතුරු',
                    'preorder-summary' => 'මෙම ඇනවුම පෙර ලබා දැමීම අයිතිකරුගේ ඇණවුමට අදාළ අයිතිකරුගේ.',
                    'reference-order' => 'සම්මන්ත ඇණවුම',
                    'status' => 'ස්ථානය: ',
                    'type' => 'වර්ගය: ',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>ලබා දැමීම වලින්:</span> :date',
            'preorder' => 'පෙර ලබා දැමීම',
        ],
    ],
];
