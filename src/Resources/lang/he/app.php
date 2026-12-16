<?php

return [
    'acl' => [
        'notify-customer' => 'להודיע ללקוח',
        'pre-order' => 'הזמנה מראש',
    ],

    'admin' => [
        'configuration' => [
            'info' => 'הגדר אפשרויות להזמנה מראש.',
            'title' => 'הזמנה מראש',

            'settings' => [
                'info' => 'הגדר אפשרויות להזמנה מראש.',
                'title' => 'הגדרות',
            ],

            'system' => [
                'accept-until' => 'קבלת הזמנות מוקדמות עד',
                'auto-cancel-days' => 'ביטול יתרה שלא שולמה לאחר (ימים)',
                'complete-payment' => 'תשלום מלא',
                'default-message' => 'הזמינו מראש עכשיו ושלמו את היתרה כשהמוצר יחזור למלאי.',
                'enable-automatic-mail' => 'אפשר דוא"ל אוטומטי',
                'enable-pre-order' => 'אפשר הזמנה מראש',
                'max-qty' => 'כמות מקסימלית להזמנה מוקדמת',
                'message' => 'הודעה',
                'partial-payment' => 'תשלום חלקי',
                'pre-order-percent' => 'אחוז הזמנה מראש',
                'pre-order-type' => 'סוג הזמנה מראש',

                'general' => [
                    'info' => 'הגדר סוג הזמנה מראש, אחוז הזמנה מראש והודעה.',
                    'title' => 'כללי',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'בוטל',
            'complete-payment' => 'תשלום מלא',
            'completed' => 'הושלם',
            'customer-email' => 'דוא"ל הלקוח',
            'customer-name' => 'שם הלקוח',
            'date' => 'תאריך',
            'email-sent' => 'דוא"ל נשלח',
            'id' => 'מזהה',
            'no' => 'לא',
            'not-applicable' => 'לא רלוונטי',
            'notify-customer' => 'להודיע ללקוח',
            'order-id' => 'מספר הזמנה',
            'paid-amount' => 'סכום ששולם',
            'partial-payment' => 'תשלום חלקי',
            'payment-order-id' => 'מספר הזמנת תשלום',
            'pending' => 'ממתין',
            'pre-order-type' => 'סוג הזמנה מראש',
            'processing' => 'מעבד',
            'product-name' => 'שם המוצר',
            'reference-order' => 'הזמנת ייחוס',
            'remaining-amount' => 'סכום נותר',
            'status' => 'סטטוס',
            'yes' => 'כן',
        ],

        'layouts' => [
            'pre-order' => 'הזמנה מראש',
        ],

        'orders' => [
            'amount' => 'סכום',
            'awaiting-payment' => 'ממתין לתשלום',
            'balance' => 'יתרה',
            'not-raised' => 'טרם נוצרה',
            'paid' => 'שולם',
            'reservation' => 'הזמנה מראש',
            'this-order' => 'הזמנה זו',
        ],

        'pre-orders' => [
            'mass-notify-error' => 'דוא"ל התראת מלאי לא נשלח.',
            'mass-notify-partial-success' => 'האימייל נשלח בהצלחה. למעט הזמנה ( :order_ids )',
            'mass-notify-success' => 'דוא"ל התראת מלאי נשלח בהצלחה.',
            'no-records-available' => 'אין רשומות זמינות.',
            'no-records-hint' => 'נסה להתאים את הסינונים, או חזור מאוחר יותר לאחר הוספת נתונים.',
            'title' => 'הזמנות מראש',
        ],
    ],

    'mail' => [
        'due' => 'הסכום לתשלום',
        'paid' => 'הסכום ששולם',
        'restock-note' => 'נשלח לך אימייל ברגע שהמוצר יחזור למלאי.',
        'view-order' => 'צפה בהזמנה שלך',

        'confirmation' => [
            'info' => 'תודה שהזמנת מראש את :name. קיבלנו :paid, והיתרה בסך :remaining תיגבה כאשר הפריט יחזור למלאי. נעדכן אותך ברגע שיגיע.',
            'subject' => 'ההזמנה המוקדמת שלך אושרה',
        ],

        'in-stock' => [
            'dear' => 'יקר :name',
            'info' => 'המוצר :name זמין כעת במלאי. <a style="color:#0041FF" href=":link">לחץ כאן</a> כדי להשלים הזמנה מראש.',
            'subject' => 'התראת הזמינות של המוצר',
        ],

        'reminder' => [
            'complete' => 'להשלמת ההזמנה המוקדמת',
            'info' => ':name חזר למלאי. היתרה בסך :remaining עדיין ממתינה לתשלום עבור ההזמנה המוקדמת שלך.',
            'subject' => 'השלם את התשלום עבור ההזמנה המוקדמת',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'התשלום כבר בוצע עבור הזמנה זו',
                    'preorder-payment' => 'לא ניתן להוסיף תשלום מראש עם מוצר אחר.',
                    'product-not-added' => 'לא ניתן להוסיף מוצר עם תשלום מראש.',
                    'quantity-error' => 'הכמות שביקשת אינה זמינה להזמנה מראש.',
                    'quantity-update-error' => 'לא ניתן לעדכן כמות של תשלום מראש.',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>זמין בתאריך:</span> :date',
                    'available-soon-for-preorder' => 'זמין בקרוב להזמנה מראש',
                    'complete-preorder' => 'הזמנה מראש מלאה',
                    'complete-preorder-error' => 'תשלום הזמנה מראש לא הושלם.',
                    'payment-order' => 'הזמנת תשלום',
                    'percent-to-pay' => 'שלם :percent% כהזמנה מראש.',
                    'preorder' => 'הזמנה מראש',
                    'preorder-information' => 'מידע על הזמנה מראש',
                    'preorder-summary' => 'ההזמנה מכילה פריטים בהזמנה מראש.',
                    'reference-order' => 'הזמנת הפניה',
                    'status' => 'סטטוס : ',
                    'type' => 'סוג : ',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>זמין בתאריך:</span> :date',
            'preorder' => 'הזמנה מראש',
        ],
    ],
];
