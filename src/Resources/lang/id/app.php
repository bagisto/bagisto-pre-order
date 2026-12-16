<?php

return [
    'acl' => [
        'notify-customer' => 'Beritahu Pelanggan',
        'pre-order' => 'Preorder',
    ],

    'admin' => [
        'configuration' => [
            'info' => 'Atur opsi preorder.',
            'title' => 'Preorder',

            'settings' => [
                'info' => 'Atur opsi preorder.',
                'title' => 'Pengaturan',
            ],

            'system' => [
                'accept-until' => 'Terima pre-order hingga',
                'auto-cancel-days' => 'Batalkan sisa yang belum dibayar setelah (hari)',
                'complete-payment' => 'Pembayaran Penuh',
                'default-message' => 'Pesan sekarang, bayar sisanya saat produk tersedia kembali.',
                'enable-automatic-mail' => 'Aktifkan Email Otomatis',
                'enable-pre-order' => 'Aktifkan Preorder',
                'max-qty' => 'Kuantitas pre-order maksimum',
                'message' => 'Pesan',
                'partial-payment' => 'Pembayaran Sebagian',
                'pre-order-percent' => 'Persentase Preorder',
                'pre-order-type' => 'Tipe Preorder',

                'general' => [
                    'info' => 'Atur tipe preorder, persentase preorder, dan pesan.',
                    'title' => 'Umum',
                ],
            ],
        ],

        'datagrid' => [
            'canceled' => 'Dibatalkan',
            'complete-payment' => 'Pembayaran Penuh',
            'completed' => 'Selesai',
            'customer-email' => 'Email Pelanggan',
            'customer-name' => 'Nama Pelanggan',
            'date' => 'Tanggal',
            'email-sent' => 'Email Terkirim',
            'id' => 'ID',
            'no' => 'Tidak',
            'not-applicable' => 'N/A',
            'notify-customer' => 'Beritahu Pelanggan',
            'order-id' => 'ID Pesanan',
            'paid-amount' => 'Jumlah Dibayar',
            'partial-payment' => 'Pembayaran Sebagian',
            'payment-order-id' => 'ID Pesanan Pembayaran',
            'pending' => 'Menunggu',
            'pre-order-type' => 'Tipe Preorder',
            'processing' => 'Diproses',
            'product-name' => 'Nama Produk',
            'reference-order' => 'Pesanan Referensi',
            'remaining-amount' => 'Sisa',
            'status' => 'Status',
            'yes' => 'Ya',
        ],

        'layouts' => [
            'pre-order' => 'Preorder',
        ],

        'orders' => [
            'amount' => 'Jumlah',
            'awaiting-payment' => 'Menunggu pembayaran',
            'balance' => 'Sisa pembayaran',
            'not-raised' => 'Belum dibuat',
            'paid' => 'Dibayar',
            'reservation' => 'Reservasi',
            'this-order' => 'Pesanan ini',
        ],

        'pre-orders' => [
            'mass-notify-error' => 'Email notifikasi stok gagal dikirim.',
            'mass-notify-partial-success' => 'Email berhasil dikirim. Kecuali untuk pesanan (:order_ids)',
            'mass-notify-success' => 'Email notifikasi stok berhasil dikirim.',
            'no-records-available' => 'Tidak Ada Data Tersedia.',
            'no-records-hint' => 'Coba sesuaikan filter Anda, atau periksa kembali nanti setelah data ditambahkan.',
            'title' => 'Preorder',
        ],
    ],

    'mail' => [
        'due' => 'Jumlah terutang',
        'paid' => 'Jumlah dibayar',
        'restock-note' => 'Kami akan mengirim email begitu produk tersedia kembali.',
        'view-order' => 'Lihat pesanan Anda',

        'confirmation' => [
            'info' => 'Terima kasih telah melakukan pre-order :name. Kami telah menerima :paid, dan sisa :remaining akan ditagih setelah barang tersedia kembali. Kami akan memberi tahu Anda begitu barang tiba.',
            'subject' => 'Pre-order Anda telah dikonfirmasi',
        ],

        'in-stock' => [
            'dear' => 'Yth. :name',
            'info' => 'Produk :name kini telah tersedia kembali. <a style="color:#0041FF" href=":link">Klik di sini</a> untuk menyelesaikan preorder.',
            'subject' => 'Notifikasi Produk Tersedia Kembali',
        ],

        'reminder' => [
            'complete' => 'Selesaikan pre-order Anda',
            'info' => ':name telah tersedia kembali. Sisa :remaining masih belum dibayar untuk pre-order Anda.',
            'subject' => 'Selesaikan pembayaran pre-order Anda',
        ],
    ],

    'shop' => [
        'checkout' => [
            'cart' => [
                'error' => [
                    'payment-done' => 'Pembayaran untuk pesanan ini sudah dilakukan.',
                    'preorder-payment' => 'Pembayaran preorder tidak dapat ditambahkan bersama produk lain.',
                    'product-not-added' => 'Produk tidak dapat ditambahkan bersama pembayaran preorder.',
                    'quantity-error' => 'Jumlah yang diminta tidak tersedia untuk preorder.',
                    'quantity-update-error' => 'Jumlah pembayaran preorder tidak dapat diperbarui.',
                ],
            ],
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'available-on' => '<span>Tersedia pada:</span> :date',
                    'available-soon-for-preorder' => 'Segera Tersedia',
                    'complete-preorder' => 'Selesaikan Preorder',
                    'complete-preorder-error' => 'Pembayaran preorder tidak dapat diselesaikan.',
                    'payment-order' => 'Pesanan Pembayaran',
                    'percent-to-pay' => 'Bayar :percent% sebagai preorder.',
                    'preorder' => 'Preorder',
                    'preorder-information' => 'Informasi Preorder',
                    'preorder-summary' => 'Pesanan ini berisi item preorder.',
                    'reference-order' => 'Pesanan Referensi',
                    'status' => 'Status : ',
                    'type' => 'Tipe : ',
                ],
            ],
        ],

        'products' => [
            'available-on' => '<span>Tersedia Pada:</span> :date',
            'preorder' => 'Preorder',
        ],
    ],
];
