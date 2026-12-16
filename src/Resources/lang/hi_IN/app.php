<?php

return [
    'acl' => [
        'notify-customer' => 'ग्राहक को सूचित करें',
        'pre-order' => 'पूर्वाग्रह',
    ],

    'admin' => [
        'configuration' => [
            'info' => 'पूर्वाग्रह विकल्प सेट करें।',
            'title' => 'पूर्वाग्रह',

            'settings' => [
                'info' => 'पूर्वाग्रह विकल्प सेट करें।',
                'title' => 'सेटिंग्स',
            ],

            'system' => [
                'accept-until' => 'इस तिथि तक प्री-ऑर्डर स्वीकार करें',
                'auto-cancel-days' => 'अवैतनिक शेष राशि रद्द करें (दिनों बाद)',
                'complete-payment' => 'पूर्ण भुगतान',
                'default-message' => 'अभी प्री-ऑर्डर करें, बाकी रकम स्टॉक में आने पर चुकाएँ।',
                'enable-automatic-mail' => 'स्वचालित मेल सक्षम करें',
                'enable-pre-order' => 'पूर्वाग्रह सक्षम करें',
                'max-qty' => 'अधिकतम प्री-ऑर्डर मात्रा',
                'message' => 'संदेश',
                'partial-payment' => 'आंशिक भुगतान',
                'pre-order-percent' => 'पूर्वाग्रह प्रतिशत',
                'pre-order-type' => 'पूर्वाग्रह प्रकार',

                'general' => [
                    'info' => 'पूर्वाग्रह प्रकार, पूर्वाग्रह प्रतिशत और संदेश सेट करें।',
                    'title' => 'सामान्य',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'रद्द कर दिया गया',
            'complete-payment' => 'पूर्ण भुगतान',
            'completed' => 'पूर्ण',
            'customer-email' => 'ग्राहक ईमेल',
            'customer-name' => 'ग्राहक का नाम',
            'date' => 'तारीख',
            'email-sent' => 'ईमेल भेजा गया',
            'id' => 'आईडी',
            'no' => 'नहीं',
            'not-applicable' => 'लागू नहीं',
            'notify-customer' => 'ग्राहक को सूचित करें',
            'order-id' => 'आदेश आईडी',
            'paid-amount' => 'भुगतान की गई राशि',
            'partial-payment' => 'आंशिक भुगतान',
            'payment-order-id' => 'भुगतान का आदेश आईडी',
            'pending' => 'अपूर्ण',
            'pre-order-type' => 'पूर्व-आदेश का प्रकार',
            'processing' => 'प्रसंस्करण में',
            'product-name' => 'उत्पाद का नाम',
            'reference-order' => 'संदर्भ ऑर्डर',
            'remaining-amount' => 'शेष राशि',
            'status' => 'स्थिति',
            'yes' => 'हां',
        ],

        'layouts' => [
            'pre-order' => 'पूर्वाग्रह',
        ],

        'orders' => [
            'amount' => 'राशि',
            'awaiting-payment' => 'भुगतान बाकी',
            'balance' => 'शेष राशि',
            'not-raised' => 'अभी नहीं बना',
            'paid' => 'भुगतान हो गया',
            'reservation' => 'आरक्षण',
            'this-order' => 'यही ऑर्डर',
        ],

        'pre-orders' => [
            'mass-notify-error' => 'स्टॉक सूचना ईमेल नहीं भेजी गई।',
            'mass-notify-partial-success' => 'ईमेल सफलतापूर्वक भेजा गया। आदेश को छोड़कर ( :order_ids )',
            'mass-notify-success' => 'स्टॉक सूचना ईमेल सफलतापूर्वक भेजी गई।',
            'no-records-available' => 'कोई रिकॉर्ड उपलब्ध नहीं हैं.',
            'no-records-hint' => 'अपने फ़िल्टर समायोजित करें, या डेटा जोड़े जाने पर बाद में फिर से देखें।',
            'title' => 'पूर्वाग्रह',
        ],
    ],

    'mail' => [
        'due' => 'बकाया राशि',
        'paid' => 'भुगतान की गई राशि',
        'restock-note' => 'स्टॉक में आते ही हम आपको ईमेल करेंगे।',
        'view-order' => 'अपना ऑर्डर देखें',

        'confirmation' => [
            'info' => ':name के प्री-ऑर्डर के लिए धन्यवाद। हमें :paid प्राप्त हो गया है, और शेष :remaining का भुगतान तब करना होगा जब वस्तु फिर से स्टॉक में आ जाएगी। स्टॉक में आते ही हम आपको सूचित करेंगे।',
            'subject' => 'आपका प्री-ऑर्डर कन्फ़र्म हो गया है',
        ],

        'in-stock' => [
            'dear' => 'प्रिय :name',
            'info' => 'उत्पाद :name अब ऑनलाइन उपलब्ध है। <a style="color:#0041FF" href=":link">यहाँ क्लिक करें</a> पूर्वाग्रह को पूरा करने के लिए।',
            'subject' => 'उत्पाद ऑनलाइन उपलब्ध सूचना',
        ],

        'reminder' => [
            'complete' => 'अपना प्री-ऑर्डर पूरा करें',
            'info' => ':name फिर से स्टॉक में है। आपके प्री-ऑर्डर के लिए शेष :remaining अभी भी बाकी है।',
            'subject' => 'अपना प्री-ऑर्डर भुगतान पूरा करें',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'इस आदेश के लिए भुगतान किया गया है',
                    'preorder-payment' => 'अन्य उत्पाद के साथ पूर्वाग्रह भुगतान नहीं जोड़ा जा सकता।',
                    'product-not-added' => 'पूर्वाग्रह भुगतान के साथ उत्पाद नहीं जोड़ा जा सकता।',
                    'quantity-error' => 'पूर्वाग्रह के लिए अनुरोधित मात्रा उपलब्ध नहीं है।',
                    'quantity-update-error' => 'पूर्वाग्रह भुगतान मात्रा को अद्यतन नहीं किया जा सकता।',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>उपलब्ध है :</span> :date',
                    'available-soon-for-preorder' => 'पूर्वाग्रह के लिए जल्द ही उपलब्ध होगा',
                    'complete-preorder' => 'पूर्ण पूर्वाग्रह',
                    'complete-preorder-error' => 'पूर्वाग्रह भुगतान पूरा नहीं हो सका।',
                    'payment-order' => 'भुगतान आदेश',
                    'percent-to-pay' => 'पूर्वाग्रह के रूप में :percent% भुगतान करें।',
                    'preorder' => 'पूर्वाग्रह',
                    'preorder-information' => 'पूर्वाग्रह जानकारी',
                    'preorder-summary' => 'यह आदेश पूर्वाग्रह आइटम शामिल करता है।',
                    'reference-order' => 'संदर्भ आदेश',
                    'status' => 'स्थिति : ',
                    'type' => 'प्रकार : ',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>उपलब्ध है :</span> :date',
            'preorder' => 'पूर्वाग्रह',
        ],
    ],
];
