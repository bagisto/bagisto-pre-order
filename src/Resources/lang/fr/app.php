<?php

return [
    'acl' => [
        'notify-customer' => 'Notifier le client',
        'pre-order' => 'Précommande',
    ],

    'admin' => [
        'configuration' => [
            'info' => 'Définir les options de précommande.',
            'title' => 'Précommande',

            'settings' => [
                'info' => 'Définir les options de précommande.',
                'title' => 'Paramètres',
            ],

            'system' => [
                'accept-until' => 'Accepter les précommandes jusqu\'au',
                'auto-cancel-days' => 'Annuler le solde impayé après (jours)',
                'complete-payment' => 'Paiement complet',
                'default-message' => 'Précommandez maintenant et payez le reste dès son retour en stock.',
                'enable-automatic-mail' => 'Activer le courrier automatique',
                'enable-pre-order' => 'Activer la précommande',
                'max-qty' => 'Quantité maximale de précommande',
                'message' => 'Message',
                'partial-payment' => 'Paiement partiel',
                'pre-order-percent' => 'Pourcentage de précommande',
                'pre-order-type' => 'Type de précommande',

                'general' => [
                    'info' => 'Définir le type de précommande, le pourcentage de précommande et le message.',
                    'title' => 'Général',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'Annulée',
            'complete-payment' => 'Paiement complet',
            'completed' => 'Terminé',
            'customer-email' => 'E-mail du client',
            'customer-name' => 'Nom du client',
            'date' => 'Date',
            'email-sent' => 'E-mail envoyé',
            'id' => 'ID',
            'no' => 'Non',
            'not-applicable' => 'Non applicable',
            'notify-customer' => 'Notifier le client',
            'order-id' => 'ID de commande',
            'paid-amount' => 'Montant payé',
            'partial-payment' => 'Paiement partiel',
            'payment-order-id' => 'ID de commande de paiement',
            'pending' => 'En attente',
            'pre-order-type' => 'Type de précommande',
            'processing' => 'En cours de traitement',
            'product-name' => 'Nom du produit',
            'reference-order' => 'Commande de référence',
            'remaining-amount' => 'Montant restant',
            'status' => 'Statut',
            'yes' => 'Oui',
        ],

        'layouts' => [
            'pre-order' => 'Précommande',
        ],

        'orders' => [
            'amount' => 'Montant',
            'awaiting-payment' => 'En attente de paiement',
            'balance' => 'Solde',
            'not-raised' => 'Pas encore créée',
            'paid' => 'Payé',
            'reservation' => 'Réservation',
            'this-order' => 'Cette commande',
        ],

        'pre-orders' => [
            'mass-notify-error' => 'L\'email de notification de stock n\'a pas été envoyé.',
            'mass-notify-partial-success' => 'E-mail envoyé avec succès. Sauf commande ( :order_ids )',
            'mass-notify-success' => 'Notification de stock envoyée avec succès par e-mail.',
            'no-records-available' => 'Aucun enregistrement disponible.',
            'no-records-hint' => 'Essayez d\'ajuster vos filtres, ou revenez plus tard une fois les données ajoutées.',
            'title' => 'Précommandes',
        ],
    ],

    'mail' => [
        'due' => 'Montant restant dû',
        'paid' => 'Montant payé',
        'restock-note' => 'Nous vous enverrons un e-mail dès son retour en stock.',
        'view-order' => 'Voir votre commande',

        'confirmation' => [
            'info' => 'Merci d\'avoir précommandé :name. Nous avons reçu :paid et le solde de :remaining sera dû dès que l\'article sera de nouveau en stock. Nous vous préviendrons dès son arrivée.',
            'subject' => 'Votre précommande est confirmée',
        ],

        'in-stock' => [
            'dear' => 'Cher :name',
            'info' => 'Le produit :name est désormais disponible en stock. <a style="color:#0041FF" href=":link">Cliquez ici</a> pour compléter la précommande.',
            'subject' => 'Notification de disponibilité du produit',
        ],

        'reminder' => [
            'complete' => 'Finaliser ma précommande',
            'info' => ':name est de nouveau en stock. Le solde de :remaining reste à régler pour votre précommande.',
            'subject' => 'Finalisez le paiement de votre précommande',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'Le paiement a déjà été effectué pour cette commande',
                    'preorder-payment' => 'Le paiement en précommande ne peut pas être ajouté avec d\'autres produits.',
                    'product-not-added' => 'Le produit ne peut pas être ajouté avec le paiement en précommande.',
                    'quantity-error' => 'La quantité demandée n\'est pas disponible en précommande.',
                    'quantity-update-error' => 'La quantité en précommande ne peut pas être mise à jour.',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>Disponible le :</span> :date',
                    'available-soon-for-preorder' => 'Bientôt disponible en précommande',
                    'complete-preorder' => 'Précommande complète',
                    'complete-preorder-error' => 'Le paiement de la précommande n\'a pas pu être effectué.',
                    'payment-order' => 'Commande de paiement',
                    'percent-to-pay' => 'Payer :percent% en précommande.',
                    'preorder' => 'Précommande',
                    'preorder-information' => 'Informations sur la précommande',
                    'preorder-summary' => 'Cette commande contient des articles en précommande.',
                    'reference-order' => 'Commande de référence',
                    'status' => 'Statut : ',
                    'type' => 'Type : ',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>Disponible le :</span> :date',
            'preorder' => 'Précommande',
        ],
    ],
];
