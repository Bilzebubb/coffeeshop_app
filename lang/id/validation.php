<?php

// Pesan validasi Bahasa Indonesia untuk aturan yang dipakai aplikasi ini.
return [
    'accepted' => ':Attribute harus disetujui.',
    'after_or_equal' => ':Attribute harus :date atau sesudahnya.',
    'before_or_equal' => ':Attribute harus :date atau sebelumnya.',
    'boolean' => ':Attribute harus ya atau tidak.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'date' => ':Attribute bukan tanggal yang benar.',
    'date_format' => ':Attribute harus berformat :format.',
    'email' => ':Attribute harus berupa alamat email yang benar.',
    'image' => ':Attribute harus berupa gambar.',
    'in' => ':Attribute yang dipilih tidak tersedia.',
    'integer' => ':Attribute harus berupa angka bulat.',
    'max' => [
        'file' => ':Attribute maksimal :max kilobyte.',
        'numeric' => ':Attribute maksimal :max.',
        'string' => ':Attribute maksimal :max karakter.',
    ],
    'mimes' => ':Attribute harus berupa file: :values.',
    'min' => [
        'numeric' => ':Attribute minimal :min.',
        'string' => ':Attribute minimal :min karakter.',
    ],
    'numeric' => ':Attribute harus berupa angka.',
    'required' => ':Attribute wajib diisi.',
    'required_if' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'unique' => ':Attribute sudah terdaftar.',

    'custom' => [
        'tanggal' => ['after_or_equal' => 'Tanggal reservasi tidak boleh sebelum hari ini.'],
        'jam' => [
            'after_or_equal' => 'Reservasi bisa untuk jam 07.00–21.00.',
            'before_or_equal' => 'Reservasi bisa untuk jam 07.00–21.00.',
        ],
    ],

    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'phone' => 'nomor HP',
        'password' => 'kata sandi',
        'order_type' => 'cara pesan',
        'table_number' => 'nomor meja',
        'delivery_address' => 'alamat pengiriman',
        'notes' => 'catatan',
        'nama' => 'nama',
        'telepon' => 'nomor HP',
        'tanggal' => 'tanggal',
        'jam' => 'jam',
        'jumlah_orang' => 'jumlah orang',
        'catatan' => 'catatan',
        'pesan' => 'pesan',
        'category' => 'kategori',
        'price' => 'harga',
        'description' => 'deskripsi',
        'image' => 'foto',
        'calories' => 'kalori',
        'preparation_time' => 'waktu penyajian',
        'status' => 'status',
    ],
];
