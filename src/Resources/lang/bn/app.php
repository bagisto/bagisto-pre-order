<?php

return [
    'acl' => [
        'notify-customer' => 'গ্রাহককে অবহিত করুন',
        'pre-order' => 'প্রি-অর্ডার',
    ],

    'admin' => [
        'configuration' => [
            'info' => 'প্রি-অর্ডার বিকল্পগুলি নির্ধারণ করুন।',
            'title' => 'প্রি-অর্ডার',

            'settings' => [
                'info' => 'প্রি-অর্ডার বিকল্পগুলি নির্ধারণ করুন।',
                'title' => 'সেটিংস',
            ],

            'system' => [
                'accept-until' => 'এই তারিখ পর্যন্ত প্রি-অর্ডার গ্রহণ করুন',
                'auto-cancel-days' => 'অপরিশোধিত বাকি বাতিল করুন (দিন পর)',
                'complete-payment' => 'সম্পূর্ণ পেমেন্ট',
                'default-message' => 'এখনই প্রি-অর্ডার করুন, পণ্য স্টকে এলে বাকিটা পরিশোধ করুন।',
                'enable-automatic-mail' => 'স্বয়ংক্রিয় ইমেল সক্রিয় করুন',
                'enable-pre-order' => 'প্রি-অর্ডার সক্রিয় করুন',
                'max-qty' => 'সর্বোচ্চ প্রি-অর্ডার পরিমাণ',
                'message' => 'বার্তা',
                'partial-payment' => 'আংশিক পেমেন্ট',
                'pre-order-percent' => 'প্রি-অর্ডার শতাংশ',
                'pre-order-type' => 'প্রি-অর্ডার ধরন',

                'general' => [
                    'info' => 'প্রি-অর্ডার ধরন, প্রি-অর্ডার শতাংশ এবং বার্তা নির্ধারণ করুন।',
                    'title' => 'সাধারণ',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'বাতিল',
            'complete-payment' => 'সম্পূর্ণ পরিশোধ',
            'completed' => 'সম্পন্ন',
            'customer-email' => 'গ্রাহকের ইমেল',
            'customer-name' => 'ক্রেতার নাম',
            'date' => 'তারিখ',
            'email-sent' => 'ইমেইল প্রেরিত',
            'id' => 'আইডি',
            'no' => 'না',
            'not-applicable' => 'প্রযোজ্য নয়',
            'notify-customer' => 'গ্রাহককে অবহিত করুন',
            'order-id' => 'অর্ডার আইডি',
            'paid-amount' => 'পরিশোধিত পরিমাণ',
            'partial-payment' => 'আংশিক পরিশোধ',
            'payment-order-id' => 'অর্থ প্রদান অর্ডার আইডি',
            'pending' => 'মুলতুবি',
            'pre-order-type' => 'প্রি-অর্ডার প্রকার',
            'processing' => 'প্রসেসিং',
            'product-name' => 'পণ্যের নাম',
            'reference-order' => 'রেফারেন্স অর্ডার',
            'remaining-amount' => 'অবশিষ্ট পরিমাণ',
            'status' => 'অবস্থা',
            'yes' => 'হ্যাঁ',
        ],

        'layouts' => [
            'pre-order' => 'প্রি-অর্ডার',
        ],

        'orders' => [
            'amount' => 'পরিমাণ',
            'awaiting-payment' => 'পেমেন্টের অপেক্ষায়',
            'balance' => 'বকেয়া',
            'not-raised' => 'এখনো তৈরি হয়নি',
            'paid' => 'পরিশোধিত',
            'reservation' => 'সংরক্ষণ',
            'this-order' => 'এই অর্ডার',
        ],

        'pre-orders' => [
            'mass-notify-error' => 'স্টক বিজ্ঞপ্তি ইমেল প্রেরণ ব্যর্থ হয়েছে।',
            'mass-notify-partial-success' => 'ইমেল সফলভাবে পাঠানো হয়েছে। অর্ডার ব্যতীত ( :order_ids )',
            'mass-notify-success' => 'স্টক বিজ্ঞপ্তি ইমেল সফলভাবে প্রেরিত হয়েছে।',
            'no-records-available' => 'কোন রেকর্ড উপলব্ধ নেই।',
            'no-records-hint' => 'আপনার ফিল্টার সামঞ্জস্য করুন, অথবা ডেটা যোগ হওয়ার পরে আবার চেক করুন।',
            'title' => 'প্রি-অর্ডার',
        ],
    ],

    'mail' => [
        'due' => 'বাকি পরিমাণ',
        'paid' => 'পরিশোধিত পরিমাণ',
        'restock-note' => 'পণ্যটি স্টকে এলে আমরা আপনাকে ইমেল করব।',
        'view-order' => 'আপনার অর্ডার দেখুন',

        'confirmation' => [
            'info' => ':name প্রি-অর্ডার করার জন্য ধন্যবাদ। আমরা :paid পেয়েছি, এবং পণ্যটি পুনরায় স্টকে এলে বাকি :remaining পরিশোধ করতে হবে। স্টকে আসামাত্র আমরা আপনাকে জানাব।',
            'subject' => 'আপনার প্রি-অর্ডার নিশ্চিত করা হয়েছে',
        ],

        'in-stock' => [
            'dear' => 'প্রিয় :name',
            'info' => 'পণ্য :name এখন স্টকে আসেছে। <a style="color:#0041FF" href=":link">এখানে ক্লিক করুন</a> প্রি-অর্ডার সম্পন্ন করতে।',
            'subject' => 'পণ্য স্টকে অবগতি ইমেল',
        ],

        'reminder' => [
            'complete' => 'আপনার প্রি-অর্ডার সম্পূর্ণ করুন',
            'info' => ':name আবার স্টকে এসেছে। আপনার প্রি-অর্ডারের জন্য বাকি :remaining এখনও বকেয়া রয়েছে।',
            'subject' => 'আপনার প্রি-অর্ডারের পেমেন্ট সম্পূর্ণ করুন',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'এই অর্ডারের জন্য পেমেন্ট সম্পন্ন হয়েছে',
                    'preorder-payment' => 'প্রি-অর্ডার পেমেন্ট অন্যান্য পণ্যের সাথে যুক্ত করা যাবে না।',
                    'product-not-added' => 'প্রি-অর্ডার পেমেন্ট সহ পণ্য যুক্ত করা যাবে না।',
                    'quantity-error' => 'প্রি-অর্ডারের জন্য অনুরোধকৃত পরিমাণ পাওয়া যায়নি।',
                    'quantity-update-error' => 'প্রি-অর্ডারের পরিমাণ আপডেট করা যায়নি।',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>উপলব্ধ:</span> :date',
                    'available-soon-for-preorder' => 'প্রি-অর্ডার জন্য শীঘ্রই উপলব্ধ',
                    'complete-preorder' => 'প্রি-অর্ডার সম্পন্ন করুন',
                    'complete-preorder-error' => 'প্রি-অর্ডার পেমেন্ট সম্পন্ন হয়নি।',
                    'payment-order' => 'পেমেন্ট অর্ডার',
                    'percent-to-pay' => ':percent% প্রি-অর্ডার হিসাবে পরিশোধ করুন।',
                    'preorder' => 'প্রি-অর্ডার',
                    'preorder-information' => 'প্রি-অর্ডার তথ্য',
                    'preorder-summary' => 'এই অর্ডারে প্রি-অর্ডার আইটেম রয়েছে।',
                    'reference-order' => 'রেফারেন্স অর্ডার',
                    'status' => 'অবস্থা: ',
                    'type' => 'ধরন: ',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>উপলব্ধ:</span> :date',
            'preorder' => 'প্রি-অর্ডার',
        ],
    ],
];
