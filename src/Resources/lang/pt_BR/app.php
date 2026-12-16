<?php

return [
    'acl' => [
        'notify-customer' => 'Notificar Cliente',
        'pre-order' => 'Pré-venda',
    ],

    'admin' => [
        'configuration' => [
            'info' => 'Defina as opções de pré-venda.',
            'title' => 'Pré-venda',

            'settings' => [
                'info' => 'Defina as opções de pré-venda.',
                'title' => 'Configurações',
            ],

            'system' => [
                'accept-until' => 'Aceitar pré-encomendas até',
                'auto-cancel-days' => 'Cancelar o valor não pago após (dias)',
                'complete-payment' => 'Pagamento Completo',
                'default-message' => 'Faça a pré-venda agora e pague o restante quando voltar ao estoque.',
                'enable-automatic-mail' => 'Ativar E-mail Automático',
                'enable-pre-order' => 'Ativar Pré-venda',
                'max-qty' => 'Quantidade máxima de pré-encomenda',
                'message' => 'Mensagem',
                'partial-payment' => 'Pagamento Parcial',
                'pre-order-percent' => 'Percentual de Pré-venda',
                'pre-order-type' => 'Tipo de Pré-venda',

                'general' => [
                    'info' => 'Defina o tipo de pré-venda, percentual de pré-venda e mensagem.',
                    'title' => 'Geral',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'Cancelado',
            'complete-payment' => 'Pagamento Completo',
            'completed' => 'Completo',
            'customer-email' => 'E-mail do Cliente',
            'customer-name' => 'Nome do Cliente',
            'date' => 'Data',
            'email-sent' => 'E-mail Enviado',
            'id' => 'ID',
            'no' => 'Não',
            'not-applicable' => 'Não Aplicável',
            'notify-customer' => 'Notificar Cliente',
            'order-id' => 'ID do Pedido',
            'paid-amount' => 'Valor Pago',
            'partial-payment' => 'Pagamento Parcial',
            'payment-order-id' => 'ID do Pedido de Pagamento',
            'pending' => 'Pendente',
            'pre-order-type' => 'Tipo de Pré-venda',
            'processing' => 'Processando',
            'product-name' => 'Nome do Produto',
            'reference-order' => 'Pedido de referência',
            'remaining-amount' => 'Valor Restante',
            'status' => 'Status',
            'yes' => 'Sim',
        ],

        'layouts' => [
            'pre-order' => 'Pré-venda',
        ],

        'orders' => [
            'amount' => 'Valor',
            'awaiting-payment' => 'Aguardando pagamento',
            'balance' => 'Saldo',
            'not-raised' => 'Ainda não criado',
            'paid' => 'Pago',
            'reservation' => 'Reserva',
            'this-order' => 'Este pedido',
        ],

        'pre-orders' => [
            'mass-notify-error' => 'E-mail de notificação de estoque não enviado.',
            'mass-notify-partial-success' => 'E-mail enviado com sucesso. Exceto pelo pedido ( :order_ids )',
            'mass-notify-success' => 'E-mail de notificação de estoque enviado com sucesso.',
            'no-records-available' => 'Nenhuma gravação disponível.',
            'no-records-hint' => 'Tente ajustar os filtros ou volte mais tarde quando os dados forem adicionados.',
            'title' => 'Pré-vendas',
        ],
    ],

    'mail' => [
        'due' => 'Valor a pagar',
        'paid' => 'Valor pago',
        'restock-note' => 'Enviaremos um e-mail assim que voltar ao estoque.',
        'view-order' => 'Ver seu pedido',

        'confirmation' => [
            'info' => 'Obrigado por pré-encomendar :name. Recebemos :paid e o valor restante de :remaining será cobrado assim que o item voltar ao estoque. Avisaremos assim que ele chegar.',
            'subject' => 'Sua pré-encomenda foi confirmada',
        ],

        'in-stock' => [
            'dear' => 'Prezado/a :name',
            'info' => 'O produto :name agora está em estoque. <a style="color:#0041FF" href=":link">Clique aqui</a> para concluir a pré-venda.',
            'subject' => 'Notificação de Produto em Estoque',
        ],

        'reminder' => [
            'complete' => 'Concluir minha pré-encomenda',
            'info' => ':name está novamente em estoque. O valor restante de :remaining ainda está pendente para a sua pré-encomenda.',
            'subject' => 'Conclua o pagamento da sua pré-encomenda',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'O pagamento já foi feito para este pedido',
                    'preorder-payment' => 'O pagamento de pré-venda não pode ser adicionado com outro produto.',
                    'product-not-added' => 'O produto não pode ser adicionado com pagamento de pré-venda.',
                    'quantity-error' => 'Quantidade solicitada não disponível para pré-venda.',
                    'quantity-update-error' => 'A quantidade de pagamento de pré-venda não pode ser atualizada.',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>Disponível Em:</span> :date',
                    'available-soon-for-preorder' => 'Disponível em breve para Pré-venda',
                    'complete-preorder' => 'Concluir Pré-venda',
                    'complete-preorder-error' => 'Pagamento da Pré-venda não concluído.',
                    'payment-order' => 'Pedido de Pagamento',
                    'percent-to-pay' => 'Pagar :percent% como Pré-venda.',
                    'preorder' => 'Pré-venda',
                    'preorder-information' => 'Informações da Pré-venda',
                    'preorder-summary' => 'Este pedido contém itens em pré-venda.',
                    'reference-order' => 'Pedido de Referência',
                    'status' => 'Status: ',
                    'type' => 'Tipo: ',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>Disponível Em:</span> :date',
            'preorder' => 'Pré-venda',
        ],
    ],
];
