<?php

return [
    'acl' => [
        'notify-customer' => 'Notifică clientul',
        'pre-order' => 'Precomandă',
    ],

    'admin' => [
        'configuration' => [
            'info' => 'Setați opțiunile de precomandă.',
            'title' => 'Precomandă',

            'settings' => [
                'info' => 'Setați opțiunile de precomandă.',
                'title' => 'Setări',
            ],

            'system' => [
                'accept-until' => 'Acceptă precomenzi până la',
                'auto-cancel-days' => 'Anulează soldul neachitat după (zile)',
                'complete-payment' => 'Plată completă',
                'default-message' => 'Precomandă acum și plătește restul când revine în stoc.',
                'enable-automatic-mail' => 'Activează e-mailul automat',
                'enable-pre-order' => 'Activează precomanda',
                'max-qty' => 'Cantitate maximă de precomandă',
                'message' => 'Mesaj',
                'partial-payment' => 'Plată parțială',
                'pre-order-percent' => 'Procent precomandă',
                'pre-order-type' => 'Tip precomandă',

                'general' => [
                    'info' => 'Setați tipul precomenzii, procentul precomenzii și mesajul.',
                    'title' => 'General',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'Anulată',
            'complete-payment' => 'Plată completă',
            'completed' => 'Finalizat',
            'customer-email' => 'E-mail client',
            'customer-name' => 'Nume client',
            'date' => 'Dată',
            'email-sent' => 'E-mail trimis',
            'id' => 'Id',
            'no' => 'Nu',
            'not-applicable' => 'N/A',
            'notify-customer' => 'Notifică clientul',
            'order-id' => 'Id comandă',
            'paid-amount' => 'Sumă plătită',
            'partial-payment' => 'Plată parțială',
            'payment-order-id' => 'Id comandă plată',
            'pending' => 'În așteptare',
            'pre-order-type' => 'Tip precomandă',
            'processing' => 'În procesare',
            'product-name' => 'Nume produs',
            'reference-order' => 'Comandă de referință',
            'remaining-amount' => 'Rămas',
            'status' => 'Stare',
            'yes' => 'Da',
        ],

        'layouts' => [
            'pre-order' => 'Precomandă',
        ],

        'orders' => [
            'amount' => 'Sumă',
            'awaiting-payment' => 'În așteptarea plății',
            'balance' => 'Sold',
            'not-raised' => 'Încă necreată',
            'paid' => 'Plătit',
            'reservation' => 'Rezervare',
            'this-order' => 'Această comandă',
        ],

        'pre-orders' => [
            'mass-notify-error' => 'E-mailul de notificare a stocului nu a fost trimis.',
            'mass-notify-partial-success' => 'E-mail trimis cu succes. Cu excepția comenzii ( :order_ids )',
            'mass-notify-success' => 'E-mailul de notificare a stocului a fost trimis cu succes.',
            'no-records-available' => 'No Records Available.',
            'no-records-hint' => 'Încercați să ajustați filtrele sau reveniți mai târziu după ce datele sunt adăugate.',
            'title' => 'Precomenzi',
        ],
    ],

    'mail' => [
        'due' => 'Sumă de plată',
        'paid' => 'Sumă plătită',
        'restock-note' => 'Îți vom trimite un e-mail imediat ce revine în stoc.',
        'view-order' => 'Vezi comanda ta',

        'confirmation' => [
            'info' => 'Îți mulțumim pentru precomanda :name. Am primit :paid, iar restul de :remaining va fi datorat în momentul în care produsul revine în stoc. Te vom anunța imediat ce sosește.',
            'subject' => 'Precomanda ta a fost confirmată',
        ],

        'in-stock' => [
            'dear' => 'Stimate :name',
            'info' => 'Produsul :name a sosit acum în stoc. <a style="color:#0041FF" href=":link">Faceți clic aici</a> pentru a finaliza precomanda.',
            'subject' => 'Notificare produs în stoc',
        ],

        'reminder' => [
            'complete' => 'Finalizează precomanda',
            'info' => ':name este din nou în stoc. Restul de :remaining este încă neachitat pentru precomanda ta.',
            'subject' => 'Finalizează plata precomenzii',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'Plata a fost efectuată pentru această comandă',
                    'preorder-payment' => 'Plata precomenzii nu poate fi adăugată împreună cu alt produs.',
                    'product-not-added' => 'Produsul nu poate fi adăugat împreună cu plata precomenzii.',
                    'quantity-error' => 'Cantitatea solicitată nu este disponibilă pentru precomandă.',
                    'quantity-update-error' => 'Cantitatea plății precomenzii nu poate fi actualizată.',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>Disponibil la:</span> :date',
                    'available-soon-for-preorder' => 'Disponibil în curând',
                    'complete-preorder' => 'Finalizează precomanda',
                    'complete-preorder-error' => 'Plata precomenzii nu a putut fi finalizată.',
                    'payment-order' => 'Comandă de plată',
                    'percent-to-pay' => 'Plătiți :percent% ca precomandă.',
                    'preorder' => 'Precomandă',
                    'preorder-information' => 'Informații precomandă',
                    'preorder-summary' => 'Această comandă conține articole în precomandă.',
                    'reference-order' => 'Comandă de referință',
                    'status' => 'Stare : ',
                    'type' => 'Tip : ',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>Disponibil la:</span> :date',
            'preorder' => 'Precomandă',
        ],
    ],
];
