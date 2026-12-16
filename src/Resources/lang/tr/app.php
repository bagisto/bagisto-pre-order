<?php

return [
    'acl' => [
        'notify-customer' => 'Müşteriyi Bildir',
        'pre-order' => 'Ön Sipariş',
    ],

    'admin' => [
        'configuration' => [
            'info' => 'Ön sipariş seçeneklerini ayarlayın.',
            'title' => 'Ön Sipariş',

            'settings' => [
                'info' => 'Ön sipariş seçeneklerini ayarlayın.',
                'title' => 'Ayarlar',
            ],

            'system' => [
                'accept-until' => 'Ön siparişleri şu tarihe kadar kabul et',
                'auto-cancel-days' => 'Ödenmemiş bakiyeyi şu süre sonra iptal et (gün)',
                'complete-payment' => 'Tam Ödeme',
                'default-message' => 'Şimdi ön sipariş verin, kalan tutarı ürün stoğa girdiğinde ödeyin.',
                'enable-automatic-mail' => 'Otomatik E-postayı Etkinleştir',
                'enable-pre-order' => 'Ön Siparişi Etkinleştir',
                'max-qty' => 'Maksimum ön sipariş adedi',
                'message' => 'Mesaj',
                'partial-payment' => 'Kısmi Ödeme',
                'pre-order-percent' => 'Ön Sipariş Yüzdesi',
                'pre-order-type' => 'Ön Sipariş Türü',

                'general' => [
                    'info' => 'Ön sipariş türünü, ön sipariş yüzdesini ve mesajı ayarlayın.',
                    'title' => 'Genel',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'İptal Edildi',
            'complete-payment' => 'Tam Ödeme',
            'completed' => 'Tamamlandı',
            'customer-email' => 'Müşteri E-postası',
            'customer-name' => 'Müşteri Adı',
            'date' => 'Tarih',
            'email-sent' => 'E-posta Gönderildi',
            'id' => 'ID',
            'no' => 'Hayır',
            'not-applicable' => 'Uygulanamaz',
            'notify-customer' => 'Müşteriyi Bildir',
            'order-id' => 'Sipariş ID',
            'paid-amount' => 'Ödenen Miktar',
            'partial-payment' => 'Kısmi Ödeme',
            'payment-order-id' => 'Ödeme Sipariş ID',
            'pending' => 'Beklemede',
            'pre-order-type' => 'Ön Sipariş Türü',
            'processing' => 'İşleniyor',
            'product-name' => 'Ürün Adı',
            'reference-order' => 'Referans siparişi',
            'remaining-amount' => 'Kalan Miktar',
            'status' => 'Durum',
            'yes' => 'Evet',
        ],

        'layouts' => [
            'pre-order' => 'Ön Sipariş',
        ],

        'orders' => [
            'amount' => 'Tutar',
            'awaiting-payment' => 'Ödeme bekleniyor',
            'balance' => 'Kalan tutar',
            'not-raised' => 'Henüz oluşturulmadı',
            'paid' => 'Ödendi',
            'reservation' => 'Rezervasyon',
            'this-order' => 'Bu sipariş',
        ],

        'pre-orders' => [
            'mass-notify-error' => 'Stok bildirim e-postası gönderilemedi.',
            'mass-notify-partial-success' => 'E-posta başarıyla gönderildi. Sipariş hariç ( :order_ids )',
            'mass-notify-success' => 'Stok bildirim e-postası başarıyla gönderildi.',
            'no-records-available' => 'Kullanılabilir Kayıt Yok.',
            'no-records-hint' => 'Filtrelerinizi ayarlayın veya veriler eklendiğinde daha sonra tekrar kontrol edin.',
            'title' => 'Ön Siparişler',
        ],
    ],

    'mail' => [
        'due' => 'Ödenecek tutar',
        'paid' => 'Ödenen tutar',
        'restock-note' => 'Ürün yeniden stoğa girdiğinde size e-posta göndereceğiz.',
        'view-order' => 'Siparişinizi görüntüleyin',

        'confirmation' => [
            'info' => ':name ürününü ön sipariş verdiğiniz için teşekkür ederiz. :paid tutarını aldık, kalan :remaining tutarı ürün yeniden stoğa girdiğinde tahsil edilecektir. Ürün geldiğinde sizi bilgilendireceğiz.',
            'subject' => 'Ön siparişiniz onaylandı',
        ],

        'in-stock' => [
            'dear' => 'Sayın :name',
            'info' => ':name ürünü şu anda stokta mevcut. Ön siparişi tamamlamak için <a style="color:#0041FF" href=":link">buraya tıklayın</a>.',
            'subject' => 'Stokta Ürün Bildirimi',
        ],

        'reminder' => [
            'complete' => 'Ön siparişi tamamla',
            'info' => ':name yeniden stokta. Ön siparişiniz için kalan :remaining tutarı hâlâ ödenmedi.',
            'subject' => 'Ön sipariş ödemenizi tamamlayın',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'Bu sipariş için ödeme yapıldı',
                    'preorder-payment' => 'Ön sipariş ödemesi başka ürünle eklenemez.',
                    'product-not-added' => 'Ürün ön sipariş ödemesiyle eklenemez.',
                    'quantity-error' => 'Ön sipariş için istenen miktar mevcut değil.',
                    'quantity-update-error' => 'Ön sipariş miktarı güncellenemiyor.',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>Şurada Mevcut:</span> :date',
                    'available-soon-for-preorder' => 'Ön sipariş için yakında mevcut',
                    'complete-preorder' => 'Ön Siparişi Tamamla',
                    'complete-preorder-error' => 'Ön sipariş ödemesi tamamlanamadı.',
                    'payment-order' => 'Ödeme Siparişi',
                    'percent-to-pay' => ':percent% olarak Ön Sipariş Öde',
                    'preorder' => 'Ön Sipariş',
                    'preorder-information' => 'Ön Sipariş Bilgisi',
                    'preorder-summary' => 'Bu sipariş ön sipariş ürünleri içeriyor.',
                    'reference-order' => 'Referans Sipariş',
                    'status' => 'Durum: ',
                    'type' => 'Tür: ',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>Şurada Mevcut:</span> :date',
            'preorder' => 'Ön Sipariş',
        ],
    ],
];
