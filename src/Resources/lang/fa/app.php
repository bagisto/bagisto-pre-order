<?php

return [
    'acl' => [
        'notify-customer' => 'اطلاع رسانی به مشتری',
        'pre-order' => 'پیش‌خرید',
    ],

    'admin' => [
        'configuration' => [
            'info' => 'تنظیم گزینه‌های پیش‌خرید.',
            'title' => 'پیش‌خرید',

            'settings' => [
                'info' => 'تنظیم گزینه‌های پیش‌خرید.',
                'title' => 'تنظیمات',
            ],

            'system' => [
                'accept-until' => 'پذیرش پیش‌سفارش تا تاریخ',
                'auto-cancel-days' => 'لغو مانده پرداخت‌نشده پس از (روز)',
                'complete-payment' => 'پرداخت کامل',
                'default-message' => 'همین حالا پیش‌خرید کنید و باقی مبلغ را هنگام موجود شدن بپردازید.',
                'enable-automatic-mail' => 'فعال‌سازی ایمیل خودکار',
                'enable-pre-order' => 'فعال‌سازی پیش‌خرید',
                'max-qty' => 'حداکثر تعداد پیش‌سفارش',
                'message' => 'پیام',
                'partial-payment' => 'پرداخت جزئی',
                'pre-order-percent' => 'درصد پیش‌خرید',
                'pre-order-type' => 'نوع پیش‌خرید',

                'general' => [
                    'info' => 'تعیین نوع پیش‌خرید، درصد پیش‌خرید و پیام.',
                    'title' => 'عمومی',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'لغو شده',
            'complete-payment' => 'پرداخت کامل',
            'completed' => 'تکمیل شده',
            'customer-email' => 'ایمیل مشتری',
            'customer-name' => 'نام مشتری',
            'date' => 'تاریخ',
            'email-sent' => 'ایمیل ارسال شده',
            'id' => 'شناسه',
            'no' => 'خیر',
            'not-applicable' => 'ناقابل اجرا',
            'notify-customer' => 'اطلاع رسانی به مشتری',
            'order-id' => 'شناسه سفارش',
            'paid-amount' => 'مبلغ پرداخت شده',
            'partial-payment' => 'پرداخت جزئی',
            'payment-order-id' => 'شناسه سفارش پرداخت',
            'pending' => 'در انتظار',
            'pre-order-type' => 'نوع پیش سفارش',
            'processing' => 'در حال پردازش',
            'product-name' => 'نام محصول',
            'reference-order' => 'سفارش مرجع',
            'remaining-amount' => 'مبلغ باقی‌مانده',
            'status' => 'وضعیت',
            'yes' => 'بله',
        ],

        'layouts' => [
            'pre-order' => 'پیش‌خرید',
        ],

        'orders' => [
            'amount' => 'مبلغ',
            'awaiting-payment' => 'در انتظار پرداخت',
            'balance' => 'مانده',
            'not-raised' => 'هنوز ایجاد نشده',
            'paid' => 'پرداخت‌شده',
            'reservation' => 'رزرو',
            'this-order' => 'همین سفارش',
        ],

        'pre-orders' => [
            'mass-notify-error' => 'ایمیل اعلان موجودی ارسال نشد.',
            'mass-notify-partial-success' => 'ایمیل با موفقیت ارسال شد. به جز سفارش ( :order_ids )',
            'mass-notify-success' => 'ایمیل اعلان موجودی با موفقیت ارسال شد.',
            'no-records-available' => 'رکوردهای موجودی نیست.',
            'no-records-hint' => 'فیلترها را تنظیم کنید یا بعد از افزودن داده‌ها دوباره بررسی کنید.',
            'title' => 'پیش‌خریدها',
        ],
    ],

    'mail' => [
        'due' => 'مبلغ باقی‌مانده',
        'paid' => 'مبلغ پرداخت‌شده',
        'restock-note' => 'به‌محض موجود شدن کالا برای شما ایمیل می‌فرستیم.',
        'view-order' => 'مشاهده سفارش شما',

        'confirmation' => [
            'info' => 'از پیش‌سفارش :name سپاسگزاریم. مبلغ :paid دریافت شد و باقی‌مانده :remaining پس از موجود شدن کالا پرداخت خواهد شد. به‌محض رسیدن کالا به شما اطلاع می‌دهیم.',
            'subject' => 'پیش‌سفارش شما تأیید شد',
        ],

        'in-stock' => [
            'dear' => 'عزیز :name',
            'info' => 'محصول :name هم‌اکنون در انبار موجود است. <a style="color:#0041FF" href=":link">اینجا کلیک کنید</a> تا پیش‌خرید را تکمیل کنید.',
            'subject' => 'اعلان موجودی محصول',
        ],

        'reminder' => [
            'complete' => 'تکمیل پیش‌سفارش',
            'info' => ':name دوباره موجود شد. باقی‌مانده :remaining هنوز برای پیش‌سفارش شما پرداخت نشده است.',
            'subject' => 'پرداخت پیش‌سفارش خود را تکمیل کنید',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'پرداخت برای این سفارش انجام شده است',
                    'preorder-payment' => 'پرداخت پیش‌خرید نمی‌تواند با محصول دیگری اضافه شود.',
                    'product-not-added' => 'محصول نمی‌تواند با پرداخت پیش‌خرید اضافه شود.',
                    'quantity-error' => 'مقدار درخواستی برای پیش‌خرید موجود نیست.',
                    'quantity-update-error' => 'مقدار پرداخت پیش‌خرید نمی‌تواند به‌روزرسانی شود.',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>در دسترس از:</span> :date',
                    'available-soon-for-preorder' => 'به زودی برای پیش‌خرید موجود است',
                    'complete-preorder' => 'پیش‌خرید را تکمیل کنید',
                    'complete-preorder-error' => 'پرداخت پیش‌خرید تکمیل نشده است.',
                    'payment-order' => 'سفارش پرداخت',
                    'percent-to-pay' => 'پرداخت :percent% به عنوان پیش‌خرید.',
                    'preorder' => 'پیش‌خرید',
                    'preorder-information' => 'اطلاعات پیش‌خرید',
                    'preorder-summary' => 'این سفارش شامل موارد پیش‌خرید می‌شود.',
                    'reference-order' => 'سفارش مرجع',
                    'status' => 'وضعیت: ',
                    'type' => 'نوع: ',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>در دسترس در تاریخ:</span> :date',
            'preorder' => 'پیش‌خرید',
        ],
    ],
];
