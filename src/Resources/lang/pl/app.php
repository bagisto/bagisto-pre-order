<?php

return [
    'acl' => [
        'notify-customer' => 'Powiadom Klienta',
        'pre-order' => 'Przedpremiera',
    ],

    'admin' => [
        'configuration' => [
            'info' => 'Ustaw opcje przedpremierowe.',
            'title' => 'Przedpremiera',

            'settings' => [
                'info' => 'Ustaw opcje przedpremierowe.',
                'title' => 'Ustawienia',
            ],

            'system' => [
                'accept-until' => 'Przyjmuj zamówienia w przedsprzedaży do',
                'auto-cancel-days' => 'Anuluj nieopłaconą kwotę po (dniach)',
                'complete-payment' => 'Płatność pełna',
                'default-message' => 'Zamów w przedsprzedaży i zapłać resztę, gdy produkt wróci do sprzedaży.',
                'enable-automatic-mail' => 'Włącz automatyczną pocztę',
                'enable-pre-order' => 'Włącz przedpremierę',
                'max-qty' => 'Maksymalna ilość w przedsprzedaży',
                'message' => 'Wiadomość',
                'partial-payment' => 'Częściowa płatność',
                'pre-order-percent' => 'Procent przedpremierowy',
                'pre-order-type' => 'Typ przedpremiery',

                'general' => [
                    'info' => 'Ustaw typ przedpremierowy, procent przedpremierowy i wiadomość.',
                    'title' => 'Ogólne',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'Anulowane',
            'complete-payment' => 'Pełna Płatność',
            'completed' => 'Zakończone',
            'customer-email' => 'E-mail Klienta',
            'customer-name' => 'Nazwa Klienta',
            'date' => 'Data',
            'email-sent' => 'E-mail Wysłany',
            'id' => 'ID',
            'no' => 'Nie',
            'not-applicable' => 'Nie Dotyczy',
            'notify-customer' => 'Powiadom Klienta',
            'order-id' => 'ID Zamówienia',
            'paid-amount' => 'Zapłacona Kwota',
            'partial-payment' => 'Częściowa Płatność',
            'payment-order-id' => 'ID Zamówienia Płatności',
            'pending' => 'Oczekujące',
            'pre-order-type' => 'Typ Przed zamówieniem',
            'processing' => 'W trakcie realizacji',
            'product-name' => 'Nazwa Produktu',
            'reference-order' => 'Zamówienie referencyjne',
            'remaining-amount' => 'Pozostała Kwota',
            'status' => 'Status',
            'yes' => 'Tak',
        ],

        'layouts' => [
            'pre-order' => 'Przedpremiera',
        ],

        'orders' => [
            'amount' => 'Kwota',
            'awaiting-payment' => 'Oczekuje na płatność',
            'balance' => 'Pozostała kwota',
            'not-raised' => 'Jeszcze nie utworzono',
            'paid' => 'Zapłacone',
            'reservation' => 'Rezerwacja',
            'this-order' => 'To zamówienie',
        ],

        'pre-orders' => [
            'mass-notify-error' => 'E-mail z powiadomieniem o stanie magazynu nie został wysłany.',
            'mass-notify-partial-success' => 'E-mail wysłany pomyślnie. Z wyjątkiem zamówienia ( :order_ids )',
            'mass-notify-success' => 'E-mail z powiadomieniem o stanie magazynu został pomyślnie wysłany.',
            'no-records-available' => 'Brak Dostępnych Rekordów.',
            'no-records-hint' => 'Spróbuj dostosować filtry lub wróć później, gdy dane zostaną dodane.',
            'title' => 'Przedpremiery',
        ],
    ],

    'mail' => [
        'due' => 'Kwota do zapłaty',
        'paid' => 'Zapłacona kwota',
        'restock-note' => 'Wyślemy e-mail, gdy produkt wróci do sprzedaży.',
        'view-order' => 'Zobacz swoje zamówienie',

        'confirmation' => [
            'info' => 'Dziękujemy za zamówienie :name w przedsprzedaży. Otrzymaliśmy :paid, a pozostałą kwotę :remaining należy opłacić, gdy produkt wróci do magazynu. Powiadomimy Cię, gdy tylko będzie dostępny.',
            'subject' => 'Twoje zamówienie w przedsprzedaży zostało potwierdzone',
        ],

        'in-stock' => [
            'dear' => 'Szanowny/a :name',
            'info' => 'Produkt :name jest teraz dostępny. <a style="color:#0041FF" href=":link">Kliknij tutaj</a>, aby zakończyć przedpremierę.',
            'subject' => 'Powiadomienie o dostępności produktu',
        ],

        'reminder' => [
            'complete' => 'Dokończ zamówienie w przedsprzedaży',
            'info' => ':name jest ponownie dostępny. Pozostała kwota :remaining nadal oczekuje na opłacenie.',
            'subject' => 'Dokończ płatność za przedsprzedaż',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'Płatność została już dokonana dla tego zamówienia',
                    'preorder-payment' => 'Płatność przedpremierowa nie może być dodana do innych produktów.',
                    'product-not-added' => 'Produkt nie może być dodany z płatnością przedpremierową.',
                    'quantity-error' => 'Żądana ilość nie jest dostępna dla przedpremierowego zakupu.',
                    'quantity-update-error' => 'Ilość płatności przedpremierowej nie może być zaktualizowana.',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>Dostępny od:</span> :date',
                    'available-soon-for-preorder' => 'Wkrótce dostępny do przedpremierowego zakupu',
                    'complete-preorder' => 'Zakończ przedpremierę',
                    'complete-preorder-error' => 'Płatność przedpremierowa nie została ukończona.',
                    'payment-order' => 'Zamówienie płatności',
                    'percent-to-pay' => 'Zapłać :percent% jako przedpremiera.',
                    'preorder' => 'Przedpremiera',
                    'preorder-information' => 'Informacje o przedpremierze',
                    'preorder-summary' => 'To zamówienie zawiera przedpremierowe przedmioty.',
                    'reference-order' => 'Zamówienie referencyjne',
                    'status' => 'Status: ',
                    'type' => 'Typ: ',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>Dostępny od:</span> :date',
            'preorder' => 'Przedpremiera',
        ],
    ],
];
