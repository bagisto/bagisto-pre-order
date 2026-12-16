<?php

return [
    'acl' => [
        'notify-customer' => 'Notifica Cliente',
        'pre-order' => 'Pre-ordine',
    ],

    'admin' => [
        'configuration' => [
            'info' => 'Imposta le opzioni per i pre-ordini.',
            'title' => 'Pre-ordine',

            'settings' => [
                'info' => 'Imposta le opzioni per i pre-ordini.',
                'title' => 'Impostazioni',
            ],

            'system' => [
                'accept-until' => 'Accetta preordini fino al',
                'auto-cancel-days' => 'Annulla il saldo non pagato dopo (giorni)',
                'complete-payment' => 'Pagamento completo',
                'default-message' => 'Prenotalo ora e paga il resto quando torna disponibile.',
                'enable-automatic-mail' => 'Abilita email automatiche',
                'enable-pre-order' => 'Abilita pre-ordine',
                'max-qty' => 'Quantità massima di preordine',
                'message' => 'Messaggio',
                'partial-payment' => 'Pagamento parziale',
                'pre-order-percent' => 'Percentuale pre-ordine',
                'pre-order-type' => 'Tipo pre-ordine',

                'general' => [
                    'info' => 'Imposta il tipo di pre-ordine, la percentuale di pre-ordine e il messaggio.',
                    'title' => 'Generale',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'Annullato',
            'complete-payment' => 'Pagamento Completo',
            'completed' => 'Completato',
            'customer-email' => 'Email Cliente',
            'customer-name' => 'Nome Cliente',
            'date' => 'Data',
            'email-sent' => 'Email Inviata',
            'id' => 'ID',
            'no' => 'No',
            'not-applicable' => 'Non Applicabile',
            'notify-customer' => 'Notifica Cliente',
            'order-id' => 'ID Ordine',
            'paid-amount' => 'Importo Pagato',
            'partial-payment' => 'Pagamento Parziale',
            'payment-order-id' => 'ID Ordine di Pagamento',
            'pending' => 'In attesa',
            'pre-order-type' => 'Tipo Pre-ordine',
            'processing' => 'In elaborazione',
            'product-name' => 'Nome Prodotto',
            'reference-order' => 'Ordine di riferimento',
            'remaining-amount' => 'Importo Rimasto',
            'status' => 'Stato',
            'yes' => 'Sì',
        ],

        'layouts' => [
            'pre-order' => 'Pre-ordine',
        ],

        'orders' => [
            'amount' => 'Importo',
            'awaiting-payment' => 'In attesa di pagamento',
            'balance' => 'Saldo',
            'not-raised' => 'Non ancora creato',
            'paid' => 'Pagato',
            'reservation' => 'Prenotazione',
            'this-order' => 'Questo ordine',
        ],

        'pre-orders' => [
            'mass-notify-error' => 'Email di notifica disponibilità non inviata.',
            'mass-notify-partial-success' => 'Email inviata con successo. Ad eccezione dell ordine ( :order_ids )',
            'mass-notify-success' => 'Email di notifica disponibilità inviata con successo.',
            'no-records-available' => 'Nessun Record Disponibile.',
            'no-records-hint' => 'Prova a regolare i filtri o ricontrolla più tardi una volta aggiunti i dati.',
            'title' => 'Pre-ordini',
        ],
    ],

    'mail' => [
        'due' => 'Importo dovuto',
        'paid' => 'Importo pagato',
        'restock-note' => 'Ti invieremo un\'email non appena sarà di nuovo disponibile.',
        'view-order' => 'Visualizza il tuo ordine',

        'confirmation' => [
            'info' => 'Grazie per aver preordinato :name. Abbiamo ricevuto :paid e il saldo di :remaining sarà dovuto non appena l\'articolo tornerà disponibile. Ti avviseremo appena arriva.',
            'subject' => 'Il tuo preordine è confermato',
        ],

        'in-stock' => [
            'dear' => 'Caro :name',
            'info' => 'Il prodotto :name è ora disponibile. <a style="color:#0041FF" href=":link">Clicca qui</a> per completare il pre-ordine.',
            'subject' => 'Notifica disponibilità prodotto',
        ],

        'reminder' => [
            'complete' => 'Completa il preordine',
            'info' => ':name è di nuovo disponibile. Il saldo di :remaining è ancora in sospeso per il tuo preordine.',
            'subject' => 'Completa il pagamento del tuo preordine',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'Pagamento già effettuato per questo ordine',
                    'preorder-payment' => 'Il pagamento pre-ordine non può essere aggiunto con altri prodotti.',
                    'product-not-added' => 'Il prodotto non può essere aggiunto con il pagamento pre-ordine.',
                    'quantity-error' => 'Quantità richiesta non disponibile per il pre-ordine.',
                    'quantity-update-error' => 'La quantità del pagamento pre-ordine non può essere aggiornata.',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>Disponibile il:</span> :date',
                    'available-soon-for-preorder' => 'Disponibile presto per il pre-ordine',
                    'complete-preorder' => 'Completa pre-ordine',
                    'complete-preorder-error' => 'Pagamento pre-ordine non completato.',
                    'payment-order' => 'Ordine pagamento',
                    'percent-to-pay' => 'Paga :percent% come pre-ordine.',
                    'preorder' => 'Pre-ordine',
                    'preorder-information' => 'Informazioni pre-ordine',
                    'preorder-summary' => 'Questo ordine contiene articoli in pre-ordine.',
                    'reference-order' => 'Ordine di riferimento',
                    'status' => 'Stato : ',
                    'type' => 'Tipo : ',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>Disponibile il:</span> :date',
            'preorder' => 'Pre-ordine',
        ],
    ],
];
