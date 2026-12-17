<?php

return [
    'acl' => [
        'notify-customer' => 'Notificar al Cliente',
        'pre-order' => 'Reserva anticipada',
    ],

    'admin' => [
        'configuration' => [
            'info' => 'Configurar opciones de reserva anticipada.',
            'title' => 'Reserva anticipada',

            'settings' => [
                'info' => 'Configurar opciones de reserva anticipada.',
                'title' => 'Configuración',
            ],

            'system' => [
                'accept-until' => 'Aceptar pedidos anticipados hasta',
                'auto-cancel-days' => 'Cancelar el importe pendiente después de (días)',
                'complete-payment' => 'Pago completo',
                'default-message' => 'Resérvalo ahora y paga el resto cuando vuelva a estar disponible.',
                'enable-automatic-mail' => 'Habilitar correo automático',
                'enable-pre-order' => 'Habilitar reserva anticipada',
                'max-qty' => 'Cantidad máxima de pedido anticipado',
                'message' => 'Mensaje',
                'partial-payment' => 'Pago parcial',
                'pre-order-percent' => 'Porcentaje de reserva anticipada',
                'pre-order-type' => 'Tipo de reserva anticipada',

                'general' => [
                    'info' => 'Establecer tipo de reserva anticipada, porcentaje de reserva anticipada y mensaje.',
                    'title' => 'General',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'Cancelado',
            'complete-payment' => 'Pago Completo',
            'completed' => 'Completado',
            'customer-email' => 'Correo Electrónico del Cliente',
            'customer-name' => 'Nombre del Cliente',
            'date' => 'Fecha',
            'email-sent' => 'Correo Electrónico Enviado',
            'id' => 'ID',
            'no' => 'No',
            'not-applicable' => 'No Aplicable',
            'notify-customer' => 'Notificar al Cliente',
            'order-id' => 'ID de Pedido',
            'paid-amount' => 'Cantidad Pagada',
            'partial-payment' => 'Pago Parcial',
            'payment-order-id' => 'ID de Pedido de Pago',
            'pending' => 'Pendiente',
            'pre-order-type' => 'Tipo de Preventa',
            'processing' => 'Procesando',
            'product-name' => 'Nombre del Producto',
            'reference-order' => 'Pedido de referencia',
            'remaining-amount' => 'Cantidad Restante',
            'status' => 'Estado',
            'yes' => 'Sí',
        ],

        'layouts' => [
            'pre-order' => 'Reserva anticipada',
        ],

        'orders' => [
            'amount' => 'Importe',
            'awaiting-payment' => 'Pendiente de pago',
            'balance' => 'Saldo',
            'not-raised' => 'Aún no creado',
            'paid' => 'Pagado',
            'reservation' => 'Reserva',
            'this-order' => 'Este pedido',
        ],

        'pre-orders' => [
            'mass-notify-error' => 'Correo electrónico de notificación de existencias no enviado.',
            'mass-notify-partial-success' => 'Correo electrónico enviado con éxito. Excepto pedido ( :order_ids )',
            'mass-notify-success' => 'Correo electrónico de notificación de existencias enviado correctamente.',
            'no-records-available' => 'No hay Registros Disponibles.',
            'no-records-hint' => 'Intente ajustar los filtros o vuelva más tarde cuando se agreguen datos.',
            'title' => 'Reservas anticipadas',
        ],
    ],

    'mail' => [
        'due' => 'Importe pendiente',
        'paid' => 'Importe pagado',
        'restock-note' => 'Te enviaremos un correo en cuanto vuelva a estar disponible.',
        'view-order' => 'Ver tu pedido',

        'confirmation' => [
            'info' => 'Gracias por reservar :name. Hemos recibido :paid y el importe restante de :remaining se cobrará cuando el artículo vuelva a estar disponible. Te avisaremos en cuanto llegue.',
            'subject' => 'Tu pedido anticipado está confirmado',
        ],

        'in-stock' => [
            'dear' => 'Estimado/a :name',
            'info' => 'El producto :name ya está disponible en stock. <a style="color:#0041FF" href=":link">Haz clic aquí</a> para completar la reserva anticipada.',
            'subject' => 'Notificación de producto en stock',
        ],

        'reminder' => [
            'complete' => 'Completar mi pedido anticipado',
            'info' => ':name vuelve a estar disponible. El importe restante de :remaining sigue pendiente para tu pedido anticipado.',
            'subject' => 'Completa el pago de tu pedido anticipado',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'El pago de este pedido ya se ha realizado',
                    'preorder-payment' => 'El pago de reserva anticipada no se puede agregar con otros productos.',
                    'product-not-added' => 'El producto no se puede agregar con el pago de reserva anticipada.',
                    'quantity-error' => 'Cantidad solicitada no disponible para reserva anticipada.',
                    'quantity-update-error' => 'No se puede actualizar la cantidad de reserva anticipada.',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>Disponible en:</span> :date',
                    'available-soon-for-preorder' => 'Próximamente disponible para reserva anticipada',
                    'complete-preorder' => 'Completar reserva anticipada',
                    'complete-preorder-error' => 'El pago de reserva anticipada no se pudo completar.',
                    'payment-order' => 'Pedido de pago',
                    'percent-to-pay' => 'Pagar :percent% como reserva anticipada.',
                    'preorder' => 'Reserva anticipada',
                    'preorder-information' => 'Información de reserva anticipada',
                    'preorder-summary' => 'Este pedido contiene artículos de reserva anticipada.',
                    'reference-order' => 'Pedido de referencia',
                    'status' => 'Estado: ',
                    'type' => 'Tipo: ',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>Disponible en:</span> :date',
            'preorder' => 'Reserva anticipada',
        ],
    ],
];
