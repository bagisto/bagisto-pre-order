<?php

return [
    'acl' => [
        'notify-customer' => '通知客户',
        'pre-order' => '预购',
    ],

    'admin' => [
        'configuration' => [
            'info' => '设置预购选项。',
            'title' => '预购',

            'settings' => [
                'info' => '设置预购选项。',
                'title' => '设置',
            ],

            'system' => [
                'accept-until' => '接受预订的截止日期',
                'auto-cancel-days' => '未付余额取消时间（天）',
                'complete-payment' => '完全付款',
                'default-message' => '立即预订，商品到货后再支付余款。',
                'enable-automatic-mail' => '启用自动邮件',
                'enable-pre-order' => '启用预购',
                'max-qty' => '预订最大数量',
                'message' => '消息',
                'partial-payment' => '部分付款',
                'pre-order-percent' => '预购百分比',
                'pre-order-type' => '预购类型',

                'general' => [
                    'info' => '设置预购类型、预购百分比和消息。',
                    'title' => '常规',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => '已取消',
            'complete-payment' => '完全付款',
            'completed' => '已完成',
            'customer-email' => '客户电子邮件',
            'customer-name' => '客户姓名',
            'date' => '日期',
            'email-sent' => '邮件已发送',
            'id' => 'ID',
            'no' => '否',
            'not-applicable' => '不适用',
            'notify-customer' => '通知客户',
            'order-id' => '订单ID',
            'paid-amount' => '已付金额',
            'partial-payment' => '部分付款',
            'payment-order-id' => '付款订单ID',
            'pending' => '待处理',
            'pre-order-type' => '预购类型',
            'processing' => '处理中',
            'product-name' => '产品名称',
            'reference-order' => '关联订单',
            'remaining-amount' => '剩余金额',
            'status' => '状态',
            'yes' => '是',
        ],

        'layouts' => [
            'pre-order' => '预购',
        ],

        'orders' => [
            'amount' => '金额',
            'awaiting-payment' => '待支付',
            'balance' => '余款',
            'not-raised' => '尚未生成',
            'paid' => '已支付',
            'reservation' => '预订',
            'this-order' => '当前订单',
        ],

        'pre-orders' => [
            'mass-notify-error' => '库存通知邮件发送失败。',
            'mass-notify-partial-success' => '电子邮件已成功发送。除订单外 ( :order_ids )',
            'mass-notify-success' => '库存通知邮件发送成功。',
            'no-records-available' => '没有可用记录。',
            'no-records-hint' => '尝试调整过滤器，或在添加数据后稍后再查看。',
            'title' => '预购订单',
        ],
    ],

    'mail' => [
        'due' => '应付金额',
        'paid' => '已付金额',
        'restock-note' => '商品补货后我们会立即通过电子邮件通知您。',
        'view-order' => '查看您的订单',

        'confirmation' => [
            'info' => '感谢您预订 :name。我们已收到 :paid，剩余 :remaining 将在商品重新有货时支付。商品到货后我们会立即通知您。',
            'subject' => '您的预订已确认',
        ],

        'in-stock' => [
            'dear' => '亲爱的:name',
            'info' => ':name 商品现在有货了。点击<a style="color:#0041FF" href=":link">此处</a>完成预购。',
            'subject' => '商品现货通知',
        ],

        'reminder' => [
            'complete' => '完成预订',
            'info' => ':name 已重新有货。您的预订仍有 :remaining 尚未支付。',
            'subject' => '完成您的预订付款',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => '此订单已完成支付',
                    'preorder-payment' => '预购付款无法与其他产品一起添加。',
                    'product-not-added' => '产品无法与预购付款一起添加。',
                    'quantity-error' => '预购所需数量不可用。',
                    'quantity-update-error' => '无法更新预购付款数量。',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>可用日期：</span> :date',
                    'available-soon-for-preorder' => '即将供预购',
                    'complete-preorder' => '完成预购',
                    'complete-preorder-error' => '预购付款未完成。',
                    'payment-order' => '付款订单',
                    'percent-to-pay' => '支付 :percent% 作为预购。',
                    'preorder' => '预购',
                    'preorder-information' => '预购信息',
                    'preorder-summary' => '此订单包含预购商品。',
                    'reference-order' => '参考订单',
                    'status' => '状态：',
                    'type' => '类型：',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>可用日期：</span> :date',
            'preorder' => '预购',
        ],
    ],
];
