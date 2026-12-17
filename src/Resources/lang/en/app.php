<?php

return [
    'acl' => [
        'notify-customer' => 'Notify Customer',
        'pre-order' => 'Preorder',
    ],

    'admin' => [
        'configuration' => [
            'info' => 'Set preorder options.',
            'title' => 'Preorder',

            'settings' => [
                'info' => 'Set preorder options.',
                'title' => 'Settings',
            ],

            'system' => [
                'accept-until' => 'Accept Preorders Until',
                'auto-cancel-days' => 'Cancel Unpaid Balance After (Days)',
                'complete-payment' => 'Complete Payment',
                'default-message' => 'Pre-order now, pay the rest when it is back in stock.',
                'enable-automatic-mail' => 'Enable Automatic Mail',
                'enable-pre-order' => 'Enable PreOrder',
                'max-qty' => 'Maximum Preorder Quantity',
                'message' => 'Message',
                'partial-payment' => 'Partial Payment',
                'pre-order-percent' => 'Preorder Percent',
                'pre-order-type' => 'Preorder Type',

                'general' => [
                    'info' => 'Set preorder type, preorder percentage and message.',
                    'title' => 'General',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'Canceled',
            'complete-payment' => 'Complete Payment',
            'completed' => 'Completed',
            'customer-email' => 'Customer Email',
            'customer-name' => 'Customer Name',
            'date' => 'Date',
            'email-sent' => 'Email Sent',
            'id' => 'Id',
            'no' => 'No',
            'not-applicable' => 'N/A',
            'notify-customer' => 'Notify Customer',
            'order-id' => 'Order Id',
            'paid-amount' => 'Paid Amount',
            'partial-payment' => 'Partial Payment',
            'payment-order-id' => 'Payment Order Id',
            'pending' => 'Pending',
            'pre-order-type' => 'Preorder Type',
            'processing' => 'Processing',
            'product-name' => 'Product Name',
            'reference-order' => 'Reference Order',
            'remaining-amount' => 'Remaining',
            'status' => 'Status',
            'yes' => 'Yes',
        ],

        'layouts' => [
            'pre-order' => 'Preorder',
        ],

        'orders' => [
            'amount' => 'Amount',
            'awaiting-payment' => 'Awaiting payment',
            'balance' => 'Balance',
            'not-raised' => 'Not raised yet',
            'paid' => 'Paid',
            'reservation' => 'Reservation',
            'this-order' => 'This order',
        ],

        'pre-orders' => [
            'mass-notify-error' => 'Stock notification email not sent.',
            'mass-notify-partial-success' => 'Email sent successfully. Except for order ( :order_ids )',
            'mass-notify-success' => 'Stock notification email sent successfully.',
            'no-records-available' => 'No Records Available.',
            'no-records-hint' => 'Try adjusting your filters, or check back later once data is added.',
            'title' => 'Preorders',
        ],
    ],

    'mail' => [
        'due' => 'Amount due',
        'paid' => 'Amount paid',
        'restock-note' => 'We will email you as soon as it is back in stock.',
        'view-order' => 'View your order',

        'confirmation' => [
            'info' => 'Thank you for pre-ordering :name. We have received :paid, and the remaining :remaining will be due once the item is back in stock. We will notify you as soon as it arrives.',
            'subject' => 'Your pre-order is confirmed',
        ],

        'in-stock' => [
            'dear' => 'Dear :name',
            'info' => 'Product :name has been arrived in stock now. <a style="color:#0041FF" href=":link">Click here</a> to complete preorder.',
            'subject' => 'Product in stock notification',
        ],

        'reminder' => [
            'complete' => 'Complete your pre-order',
            'info' => ':name is back in stock. The remaining :remaining is still pending for your pre-order.',
            'subject' => 'Complete your pre-order payment',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'Payment has been done for this order',
                    'preorder-payment' => 'Preorder payment can not be added with other product.',
                    'product-not-added' => 'Product can not be added with preorder payment.',
                    'quantity-error' => 'Requested quantity not available for preorder.',
                    'quantity-update-error' => 'Preorder payment quantity can not be updated.',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>Available on:</span> :date',
                    'available-soon-for-preorder' => 'Available soon',
                    'complete-preorder' => 'Complete Preorder',
                    'complete-preorder-error' => 'Preorder payment not be completed.',
                    'payment-order' => 'Payment Order',
                    'percent-to-pay' => 'Pay :percent% as Preorder.',
                    'preorder' => 'Preorder',
                    'preorder-information' => 'Preorder Information',
                    'preorder-summary' => 'This order contains preorder items.',
                    'reference-order' => 'Reference Order',
                    'status' => 'Status : ',
                    'type' => 'Type : ',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>Available On:</span> :date',
            'preorder' => 'Preorder',
        ],
    ],
];
