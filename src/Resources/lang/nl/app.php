<?php

return [
    'acl' => [
        'notify-customer' => 'Klant op de hoogte stellen',
        'pre-order' => 'Voorbestelling',
    ],

    'admin' => [
        'configuration' => [
            'info' => 'Voorbestellingsopties instellen.',
            'title' => 'Voorbestelling',

            'settings' => [
                'info' => 'Voorbestellingsopties instellen.',
                'title' => 'Instellingen',
            ],

            'system' => [
                'accept-until' => 'Pre-orders accepteren tot',
                'auto-cancel-days' => 'Openstaand bedrag annuleren na (dagen)',
                'complete-payment' => 'Volledige betaling',
                'default-message' => 'Bestel nu vooruit en betaal de rest zodra het weer op voorraad is.',
                'enable-automatic-mail' => 'Automatische e-mail inschakelen',
                'enable-pre-order' => 'Voorbestelling inschakelen',
                'max-qty' => 'Maximale pre-orderhoeveelheid',
                'message' => 'Bericht',
                'partial-payment' => 'Gedeeltelijke betaling',
                'pre-order-percent' => 'Percentage voorbestelling',
                'pre-order-type' => 'Voorbestellingstype',

                'general' => [
                    'info' => 'Voorbestellingstype, percentage voorbestelling en bericht instellen.',
                    'title' => 'Algemeen',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'Geannuleerd',
            'complete-payment' => 'Volledige betaling',
            'completed' => 'Voltooid',
            'customer-email' => 'E-mail klant',
            'customer-name' => 'Naam klant',
            'date' => 'Datum',
            'email-sent' => 'E-mail verzonden',
            'id' => 'ID',
            'no' => 'Nee',
            'not-applicable' => 'Niet van toepassing',
            'notify-customer' => 'Klant op de hoogte stellen',
            'order-id' => 'Bestel-ID',
            'paid-amount' => 'Betaald bedrag',
            'partial-payment' => 'Gedeeltelijke betaling',
            'payment-order-id' => 'Betaal-ID',
            'pending' => 'In afwachting',
            'pre-order-type' => 'Pre-order type',
            'processing' => 'Wordt verwerkt',
            'product-name' => 'Productnaam',
            'reference-order' => 'Referentiebestelling',
            'remaining-amount' => 'Resterend bedrag',
            'status' => 'Status',
            'yes' => 'Ja',
        ],

        'layouts' => [
            'pre-order' => 'Voorbestelling',
        ],

        'orders' => [
            'amount' => 'Bedrag',
            'awaiting-payment' => 'Wacht op betaling',
            'balance' => 'Restbedrag',
            'not-raised' => 'Nog niet aangemaakt',
            'paid' => 'Betaald',
            'reservation' => 'Reservering',
            'this-order' => 'Deze bestelling',
        ],

        'pre-orders' => [
            'mass-notify-error' => 'Voorraadmelding per e-mail niet verzonden.',
            'mass-notify-partial-success' => 'E-mail succesvol verzonden. Behalve bestelling ( :order_ids )',
            'mass-notify-success' => 'Voorraadmelding per e-mail succesvol verzonden.',
            'no-records-available' => 'Geen Gegevens Beschikbaar.',
            'no-records-hint' => 'Pas uw filters aan of kom later terug zodra er gegevens zijn toegevoegd.',
            'title' => 'Voorbestellingen',
        ],
    ],

    'mail' => [
        'due' => 'Openstaand bedrag',
        'paid' => 'Betaald bedrag',
        'restock-note' => 'We mailen je zodra het weer op voorraad is.',
        'view-order' => 'Bekijk je bestelling',

        'confirmation' => [
            'info' => 'Bedankt voor je pre-order van :name. We hebben :paid ontvangen en het resterende bedrag van :remaining wordt voldaan zodra het artikel weer op voorraad is. We laten het je weten zodra het binnen is.',
            'subject' => 'Je pre-order is bevestigd',
        ],

        'in-stock' => [
            'dear' => 'Beste :name',
            'info' => 'Product :name is nu op voorraad. <a style="color:#0041FF" href=":link">Klik hier</a> om de voorbestelling te voltooien.',
            'subject' => 'Product op voorraad melding',
        ],

        'reminder' => [
            'complete' => 'Pre-order afronden',
            'info' => ':name is weer op voorraad. Het resterende bedrag van :remaining staat nog open voor je pre-order.',
            'subject' => 'Rond je pre-orderbetaling af',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'Betaling is al voltooid voor deze bestelling',
                    'preorder-payment' => 'Voorbestellingsbetaling kan niet worden toegevoegd met ander product.',
                    'product-not-added' => 'Product kan niet worden toegevoegd met voorbestellingsbetaling.',
                    'quantity-error' => 'Gevraagde hoeveelheid niet beschikbaar voor voorbestelling.',
                    'quantity-update-error' => 'Voorbestellingsbetalingshoeveelheid kan niet worden bijgewerkt.',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>Beschikbaar op:</span> :date',
                    'available-soon-for-preorder' => 'Binnenkort beschikbaar voor voorbestelling',
                    'complete-preorder' => 'Voorbestelling voltooien',
                    'complete-preorder-error' => 'Voorbestellingsbetaling niet voltooid.',
                    'payment-order' => 'Betalingsbestelling',
                    'percent-to-pay' => ':percent% betalen als voorbestelling.',
                    'preorder' => 'Voorbestelling',
                    'preorder-information' => 'Voorbestellinginformatie',
                    'preorder-summary' => 'Deze bestelling bevat voorbestelde items.',
                    'reference-order' => 'Referentiebestelling',
                    'status' => 'Status: ',
                    'type' => 'Type: ',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>Beschikbaar op:</span> :date',
            'preorder' => 'Voorbestelling',
        ],
    ],
];
