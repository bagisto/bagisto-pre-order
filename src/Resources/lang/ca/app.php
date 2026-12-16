<?php

return [
    'acl' => [
        'notify-customer' => 'Client benachrichtigen',
        'pre-order' => 'Vorbestellung',
    ],

    'admin' => [
        'configuration' => [
            'info' => 'Vorbestellungsoptionen festlegen.',
            'title' => 'Vorbestellung',

            'settings' => [
                'info' => 'Vorbestellungsoptionen festlegen.',
                'title' => 'Einstellungen',
            ],

            'system' => [
                'accept-until' => 'Accepta comandes anticipades fins',
                'auto-cancel-days' => 'Cancel·la l\'import pendent després de (dies)',
                'complete-payment' => 'Vollständige Zahlung',
                'default-message' => 'Reserva\'l ara i paga la resta quan torni a estar disponible.',
                'enable-automatic-mail' => 'Automatische E-Mail aktivieren',
                'enable-pre-order' => 'Vorbestellung aktivieren',
                'max-qty' => 'Quantitat màxima de comanda anticipada',
                'message' => 'Nachricht',
                'partial-payment' => 'Teilzahlung',
                'pre-order-percent' => 'Vorbestellungsprozentsatz',
                'pre-order-type' => 'Vorbestellungsart',

                'general' => [
                    'info' => 'Vorbestellungsart, Prozentsatz und Nachricht festlegen.',
                    'title' => 'Allgemein',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'Cancel·lat',
            'complete-payment' => 'Vollständige Zahlung',
            'completed' => 'Abgeschlossen',
            'customer-email' => 'Kunden-E-Mail',
            'customer-name' => 'Kundenname',
            'date' => 'Data',
            'email-sent' => 'E-Mail gesendet',
            'id' => 'ID',
            'no' => 'Nein',
            'not-applicable' => 'N/V',
            'notify-customer' => 'Kunde benachrichtigen',
            'order-id' => 'Bestell-ID',
            'paid-amount' => 'Bezahlter Betrag',
            'partial-payment' => 'Teilzahlung',
            'payment-order-id' => 'Zahlungsbestell-ID',
            'pending' => 'Ausstehend',
            'pre-order-type' => 'Vorbestellungsart',
            'processing' => 'In Bearbeitung',
            'product-name' => 'Produktname',
            'reference-order' => 'Comanda de referència',
            'remaining-amount' => 'Restbetrag',
            'status' => 'Status',
            'yes' => 'Ja',
        ],

        'layouts' => [
            'pre-order' => 'Vorbestellung',
        ],

        'orders' => [
            'amount' => 'Import',
            'awaiting-payment' => 'Pendent de pagament',
            'balance' => 'Import pendent',
            'not-raised' => 'Encara no creada',
            'paid' => 'Pagat',
            'reservation' => 'Reserva',
            'this-order' => 'Aquesta comanda',
        ],

        'pre-orders' => [
            'mass-notify-error' => 'Lagerbenachrichtigungs-E-Mail wurde nicht gesendet.',
            'mass-notify-partial-success' => 'E-Mail erfolgreich gesendet. Ausgenommen Bestellung(en): :order_ids',
            'mass-notify-success' => 'Lagerbenachrichtigungs-E-Mail erfolgreich gesendet.',
            'no-records-available' => 'No hi ha registres disponibles.',
            'no-records-hint' => 'Proveu d\'ajustar els filtres o torneu més tard quan s\'hagin afegit dades.',
            'title' => 'Vorbestellungen',
        ],
    ],

    'mail' => [
        'due' => 'Import pendent',
        'paid' => 'Import pagat',
        'restock-note' => 'T\'enviarem un correu tan aviat com torni a estar disponible.',
        'view-order' => 'Veure la comanda',

        'confirmation' => [
            'info' => 'Gràcies per fer la comanda anticipada de :name. Hem rebut :paid i l\'import restant de :remaining s\'haurà de pagar quan l\'article torni a estar disponible. T\'avisarem tan bon punt arribi.',
            'subject' => 'La teva comanda anticipada s\'ha confirmat',
        ],

        'in-stock' => [
            'dear' => 'Sehr geehrte/r :name',
            'info' => 'Das Produkt :name ist jetzt wieder auf Lager. <a style="color:#0041FF" href=":link">Hier klicken</a>, um die Vorbestellung abzuschließen.',
            'subject' => 'Benachrichtigung: Produkt wieder auf Lager',
        ],

        'reminder' => [
            'complete' => 'Completa la teva comanda anticipada',
            'info' => ':name torna a estar disponible. L\'import restant de :remaining encara està pendent per a la teva comanda anticipada.',
            'subject' => 'Completa el pagament de la teva comanda anticipada',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'Die Zahlung für diese Bestellung wurde bereits durchgeführt.',
                    'preorder-payment' => 'Eine Vorbestellungszahlung kann nicht mit anderen Produkten kombiniert werden.',
                    'product-not-added' => 'Das Produkt kann nicht zusammen mit einer Vorbestellungszahlung hinzugefügt werden.',
                    'quantity-error' => 'Die angeforderte Menge ist für die Vorbestellung nicht verfügbar.',
                    'quantity-update-error' => 'Die Menge einer Vorbestellungszahlung kann nicht aktualisiert werden.',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>Verfügbar am:</span> :date',
                    'available-soon-for-preorder' => 'Bald verfügbar',
                    'complete-preorder' => 'Vorbestellung abschließen',
                    'complete-preorder-error' => 'Die Vorbestellungszahlung konnte nicht abgeschlossen werden.',
                    'payment-order' => 'Zahlungsbestellung',
                    'percent-to-pay' => ':percent % als Vorbestellung bezahlen.',
                    'preorder' => 'Vorbestellung',
                    'preorder-information' => 'Vorbestellungsinformationen',
                    'preorder-summary' => 'Diese Bestellung enthält Vorbestellungsartikel.',
                    'reference-order' => 'Referenzbestellung',
                    'status' => 'Status : ',
                    'type' => 'Typ : ',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>Verfügbar am:</span> :date',
            'preorder' => 'Vorbestellung',
        ],
    ],
];
