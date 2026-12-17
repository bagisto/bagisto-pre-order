<?php

return [
    [
        'key' => 'pre-order',
        'name' => 'pre_order::app.admin.configuration.title',
        'info' => 'pre_order::app.admin.configuration.info',
        'sort' => 1,
    ], [
        'key' => 'pre-order.settings',
        'name' => 'pre_order::app.admin.configuration.settings.title',
        'info' => 'pre_order::app.admin.configuration.settings.info',
        'icon_class' => 'pre-order-cfg-icon pre-order-cfg-settings',
        'sort' => 1,
    ], [
        'key' => 'pre-order.settings.general',
        'name' => 'pre_order::app.admin.configuration.system.general.title',
        'info' => 'pre_order::app.admin.configuration.system.general.info',
        'sort' => 1,
        'fields' => [
            [
                'name' => 'enable_pre_order',
                'title' => 'pre_order::app.admin.configuration.system.enable-pre-order',
                'type' => 'boolean',
                'channel_based' => false,
                'locale_based' => false,
            ], [
                'name' => 'pre_order_type',
                'title' => 'pre_order::app.admin.configuration.system.pre-order-type',
                'type' => 'select',
                'validation' => 'required',
                'options' => [
                    [
                        'title' => 'pre_order::app.admin.configuration.system.partial-payment',
                        'value' => 'partial',
                    ], [
                        'title' => 'pre_order::app.admin.configuration.system.complete-payment',
                        'value' => 'complete',
                    ],
                ],
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'percent',
                'title' => 'pre_order::app.admin.configuration.system.pre-order-percent',
                'type' => 'text',
                'validation' => 'between:0.01,99.9|required_if:pre_order_type,partial',
                'depends' => 'pre_order_type:partial',
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'message',
                'title' => 'pre_order::app.admin.configuration.system.message',
                'type' => 'textarea',
                'validation' => 'max:150',
                'locale_based' => true,
                'channel_based' => true,
            ], [
                'name' => 'enable_auto_mail',
                'title' => 'pre_order::app.admin.configuration.system.enable-automatic-mail',
                'type' => 'boolean',
                'channel_based' => true,
                'locale_based' => true,
            ], [
                'name' => 'max_qty',
                'title' => 'pre_order::app.admin.configuration.system.max-qty',
                'type' => 'number',
                'validation' => 'numeric',

                'channel_based' => true,
                'locale_based' => false,
            ], [
                /**
                 * A plain text field with a format hint instead of a validation rule. The
                 * configuration UI has no date type, and the one `validation` string is
                 * handed to both validators: the browser side one knows neither `date` nor
                 * `date_format`, and it takes `regex:` patterns without the delimiters that
                 * Laravel requires -- either way it silently refuses to submit the form. A
                 * value that cannot be read is ignored by `Helpers\Product`, which leaves
                 * pre-ordering open rather than closing it by accident.
                 */
                'name' => 'accept_until',
                'title' => 'pre_order::app.admin.configuration.system.accept-until',
                'type' => 'text',
                'placeholder' => 'YYYY-MM-DD',

                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'auto_cancel_days',
                'title' => 'pre_order::app.admin.configuration.system.auto-cancel-days',
                'type' => 'number',
                'validation' => 'numeric',

                'channel_based' => true,
                'locale_based' => false,
            ],
        ],
    ],
];
