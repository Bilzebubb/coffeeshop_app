<?php

// Data kedai dan aturan member. Ubah di satu tempat ini.
return [
    'name' => 'Cafein Holic',
    'address' => '123 Coffee Street, Jakarta Pusat 10110',
    'phone' => '(021) 555-7890',
    'email' => 'hello@cafeinholic.com',
    'hours' => [
        'Senin–Jumat' => '07.00–22.00',
        'Sabtu' => '08.00–23.00',
        'Minggu' => '08.00–21.00',
    ],

    // Gambar QRIS statis kedai (dari aplikasi bank/merchant), relatif ke folder public/.
    'qris_image' => 'images/qris.png',

    // Jumlah meja; QR untuk meja 1..tables dicetak dari panel admin.
    'tables' => 10,

    'points' => [
        'earn_per' => 10000,   // 1 poin tiap Rp 10.000, masuk saat pesanan Selesai
        'value' => 100,        // 1 poin = potongan Rp 100
        'signup_bonus' => 50,  // poin hadiah saat daftar
    ],
];
