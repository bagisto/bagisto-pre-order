<?php

return [
    'acl' => [
        'notify-customer' => 'إعلام العميل',
        'pre-order' => 'الطلب المسبق',
    ],

    'admin' => [
        'configuration' => [
            'info' => 'تعيين خيارات الطلب المسبق.',
            'title' => 'الطلب المسبق',

            'settings' => [
                'info' => 'تعيين خيارات الطلب المسبق.',
                'title' => 'الإعدادات',
            ],

            'system' => [
                'accept-until' => 'قبول الطلبات المسبقة حتى',
                'auto-cancel-days' => 'إلغاء المبلغ المتبقي غير المدفوع بعد (أيام)',
                'complete-payment' => 'الدفع الكامل',
                'default-message' => 'اطلب مسبقًا الآن، وادفع الباقي عند توفر المنتج.',
                'enable-automatic-mail' => 'تمكين البريد الآلي',
                'enable-pre-order' => 'تمكين الطلب المسبق',
                'max-qty' => 'الحد الأقصى لكمية الطلب المسبق',
                'message' => 'الرسالة',
                'partial-payment' => 'الدفع الجزئي',
                'pre-order-percent' => 'نسبة الطلب المسبق',
                'pre-order-type' => 'نوع الطلب المسبق',

                'general' => [
                    'info' => 'تعيين نوع الطلب المسبق ونسبة الطلب المسبق والرسالة.',
                    'title' => 'عام',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'ملغى',
            'complete-payment' => 'الدفع الكامل',
            'completed' => 'مكتمل',
            'customer-email' => 'بريد العميل الإلكتروني',
            'customer-name' => 'اسم العميل',
            'date' => 'التاريخ',
            'email-sent' => 'تم إرسال البريد الإلكتروني',
            'id' => 'المعرف',
            'no' => 'لا',
            'not-applicable' => 'غير قابل للتطبيق',
            'notify-customer' => 'إعلام العميل',
            'order-id' => 'رقم الطلب',
            'paid-amount' => 'المبلغ المدفوع',
            'partial-payment' => 'الدفع الجزئي',
            'payment-order-id' => 'رقم أمر الدفع',
            'pending' => 'قيد الانتظار',
            'pre-order-type' => 'نوع الطلب المسبق',
            'processing' => 'قيد المعالجة',
            'product-name' => 'اسم المنتج',
            'reference-order' => 'الطلب المرجعي',
            'remaining-amount' => 'المبلغ المتبقي',
            'status' => 'الحالة',
            'yes' => 'نعم',
        ],

        'layouts' => [
            'pre-order' => 'الطلب المسبق',
        ],

        'orders' => [
            'amount' => 'المبلغ',
            'awaiting-payment' => 'في انتظار السداد',
            'balance' => 'المبلغ المتبقي',
            'not-raised' => 'لم يُنشأ بعد',
            'paid' => 'مدفوع',
            'reservation' => 'الحجز',
            'this-order' => 'هذا الطلب',
        ],

        'pre-orders' => [
            'mass-notify-error' => 'فشل إرسال إشعار الأسهم بالبريد الإلكتروني.',
            'mass-notify-partial-success' => 'تم إرسال البريد الإلكتروني بنجاح. باستثناء الطلب ( :order_ids )',
            'mass-notify-success' => 'تم إرسال إشعار الأسهم بالبريد الإلكتروني بنجاح.',
            'no-records-available' => 'لا توجد سجلات متاحة.',
            'no-records-hint' => 'حاول تعديل عوامل التصفية، أو تحقق لاحقًا بمجرد إضافة البيانات.',
            'title' => 'الطلبات المسبقة',
        ],
    ],

    'mail' => [
        'due' => 'المبلغ المستحق',
        'paid' => 'المبلغ المدفوع',
        'restock-note' => 'سنراسلك عبر البريد الإلكتروني فور توفره في المخزون.',
        'view-order' => 'عرض طلبك',

        'confirmation' => [
            'info' => 'شكرًا لك على الطلب المسبق لـ :name. لقد استلمنا :paid، وسيكون المبلغ المتبقي :remaining مستحقًا عند توفر المنتج في المخزون مرة أخرى. سنعلمك فور وصوله.',
            'subject' => 'تم تأكيد طلبك المسبق',
        ],

        'in-stock' => [
            'dear' => 'عزيزي :name',
            'info' => 'تم وصول المنتج :name إلى المخزون الآن. <a style="color:#0041FF" href=":link">انقر هنا</a> لاستكمال الطلب المسبق.',
            'subject' => 'إشعار بتوفر المنتج',
        ],

        'reminder' => [
            'complete' => 'أكمل طلبك المسبق',
            'info' => ':name متوفر في المخزون مرة أخرى. لا يزال المبلغ المتبقي :remaining معلقًا لطلبك المسبق.',
            'subject' => 'أكمل دفع طلبك المسبق',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'تم الدفع لهذا الطلب بالفعل',
                    'preorder-payment' => 'لا يمكن إضافة دفع الطلب المسبق مع منتج آخر.',
                    'product-not-added' => 'لا يمكن إضافة المنتج مع دفع الطلب المسبق.',
                    'quantity-error' => 'الكمية المطلوبة غير متوفرة للطلب المسبق.',
                    'quantity-update-error' => 'لا يمكن تحديث كمية دفع الطلب المسبق.',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>متاح في:</span> :date',
                    'available-soon-for-preorder' => 'متوفر قريبًا للطلب المسبق',
                    'complete-preorder' => 'اكتمال الطلب المسبق',
                    'complete-preorder-error' => 'لم يتم اكتمال دفع الطلب المسبق.',
                    'payment-order' => 'طلب الدفع',
                    'percent-to-pay' => 'ادفع :percent% كطلب مسبق.',
                    'preorder' => 'طلب مسبق',
                    'preorder-information' => 'معلومات الطلب المسبق',
                    'preorder-summary' => 'يحتوي هذا الطلب على عناصر الطلب المسبق.',
                    'reference-order' => 'الطلب المرجعي',
                    'status' => 'الحالة: ',
                    'type' => 'النوع: ',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>متاح في:</span> :date',
            'preorder' => 'طلب مسبق',
        ],
    ],
];
