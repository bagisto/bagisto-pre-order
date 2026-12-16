<?php

return [
    'acl' => [
        'notify-customer' => 'Kunden benachrichtigen',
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
                'accept-until' => 'Vorbestellungen annehmen bis',
                'auto-cancel-days' => 'Offenen Restbetrag stornieren nach (Tagen)',
                'complete-payment' => 'Vollständige Zahlung',
                'default-message' => 'Jetzt vorbestellen und den Rest zahlen, sobald der Artikel wieder da ist.',
                'enable-automatic-mail' => 'Automatische E-Mail aktivieren',
                'enable-pre-order' => 'Vorbestellung aktivieren',
                'max-qty' => 'Maximale Vorbestellmenge',
                'message' => 'Nachricht',
                'partial-payment' => 'Teilzahlung',
                'pre-order-percent' => 'Vorbestellungsprozentsatz',
                'pre-order-type' => 'Vorbestellungsart',

                'general' => [
                    'info' => 'Vorbestellungsart, Vorbestellungsprozentsatz und Nachricht festlegen.',
                    'title' => 'Allgemein',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'Abgebrochen',
            'complete-payment' => 'Vollständige Zahlung',
            'completed' => 'Abgeschlossen',
            'customer-email' => 'Kunden-E-Mail',
            'customer-name' => 'Kundenname',
            'date' => 'Datum',
            'email-sent' => 'E-Mail gesendet',
            'id' => 'ID',
            'no' => 'Nein',
            'not-applicable' => 'Nicht anwendbar',
            'notify-customer' => 'Kunden benachrichtigen',
            'order-id' => 'Bestell-ID',
            'paid-amount' => 'Bezahlter Betrag',
            'partial-payment' => 'Teilzahlung',
            'payment-order-id' => 'ID der Zahlungsbestellung',
            'pending' => 'Ausstehend',
            'pre-order-type' => 'Vorbestellungsart',
            'processing' => 'In Bearbeitung',
            'product-name' => 'Produktname',
            'reference-order' => 'Referenzbestellung',
            'remaining-amount' => 'Verbleibender Betrag',
            'status' => 'Status',
            'yes' => 'Ja',
        ],

        'layouts' => [
            'pre-order' => 'Vorbestellung',
        ],

        'orders' => [
            'amount' => 'Betrag',
            'awaiting-payment' => 'Zahlung ausstehend',
            'balance' => 'Restbetrag',
            'not-raised' => 'Noch nicht erstellt',
            'paid' => 'Bezahlt',
            'reservation' => 'Reservierung',
            'this-order' => 'Diese Bestellung',
        ],

        'pre-orders' => [
            'mass-notify-error' => 'Bestandsbenachrichtigungs-E-Mail nicht versendet.',
            'mass-notify-partial-success' => 'E-Mail erfolgreich gesendet. Außer Bestellung ( :order_ids )',
            'mass-notify-success' => 'Bestandsbenachrichtigungs-E-Mail erfolgreich versendet.',
            'no-records-available' => 'Keine Datensätze verfügbar.',
            'no-records-hint' => 'Passen Sie die Filter an oder schauen Sie später noch einmal vorbei, sobald Daten hinzugefügt wurden.',
            'title' => 'Vorbestellungen',
        ],
    ],

    'mail' => [
        'due' => 'Offener Betrag',
        'paid' => 'Bezahlter Betrag',
        'restock-note' => 'Wir melden uns per E-Mail, sobald der Artikel wieder verfügbar ist.',
        'view-order' => 'Bestellung ansehen',

        'confirmation' => [
            'info' => 'Vielen Dank für Ihre Vorbestellung von :name. Wir haben :paid erhalten, der Restbetrag von :remaining wird fällig, sobald der Artikel wieder auf Lager ist. Wir benachrichtigen Sie, sobald er eintrifft.',
            'subject' => 'Ihre Vorbestellung ist bestätigt',
        ],

        'in-stock' => [
            'dear' => 'Liebe:r :name',
            'info' => 'Produkt :name ist jetzt auf Lager eingetroffen. <a style="color:#0041FF" href=":link">Klicken Sie hier</a>, um die Vorbestellung abzuschließen.',
            'subject' => 'Benachrichtigung über Produktverfügbarkeit im Lager',
        ],

        'reminder' => [
            'complete' => 'Vorbestellung abschließen',
            'info' => ':name ist wieder auf Lager. Der Restbetrag von :remaining ist für Ihre Vorbestellung noch offen.',
            'subject' => 'Schließen Sie Ihre Vorbestellung ab',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'Zahlung für diese Bestellung wurde bereits abgeschlossen',
                    'preorder-payment' => 'Vorbestellungszahlung kann nicht mit anderen Produkten hinzugefügt werden.',
                    'product-not-added' => 'Produkt kann nicht mit Vorbestellungszahlung hinzugefügt werden.',
                    'quantity-error' => 'Für Vorbestellung angeforderte Menge nicht verfügbar.',
                    'quantity-update-error' => 'Vorbestellungsmenge kann nicht aktualisiert werden.',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>Verfügbar ab:</span> :date',
                    'available-soon-for-preorder' => 'Demnächst für Vorbestellung verfügbar',
                    'complete-preorder' => 'Vorbestellung abschließen',
                    'complete-preorder-error' => 'Vorbestellungszahlung konnte nicht abgeschlossen werden.',
                    'payment-order' => 'Zahlungsbestellung',
                    'percent-to-pay' => ':percent% als Vorbestellung bezahlen.',
                    'preorder' => 'Vorbestellung',
                    'preorder-information' => 'Vorbestellungsinformationen',
                    'preorder-summary' => 'Diese Bestellung enthält Vorbestellungsartikel.',
                    'reference-order' => 'Referenzbestellung',
                    'status' => 'Status: ',
                    'type' => 'Typ: ',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>Verfügbar ab:</span> :date',
            'preorder' => 'Vorbestellung',
        ],
    ],
];
