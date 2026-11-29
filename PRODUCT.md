# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **Pelanggan:** orang yang mau ngopi di Cafein Holic. Mereka melihat menu, memesan untuk makan di tempat (isi nomor meja) atau diantar (isi alamat), memesan meja, dan mengecek status pesanan. Sebagian besar membuka web dari HP, sering sambil duduk di meja kedai.
- **Admin / staf kedai:** mengelola menu (tambah, edit, hapus, foto), memproses pesanan masuk (pending → diproses → selesai/batal), dan melihat reservasi serta pesan kontak.

## Product Purpose

Web pemesanan untuk satu kedai kopi: pelanggan bisa pesan tanpa antre ke kasir, dan staf melihat semua pesanan di satu panel. Berhasil kalau pelanggan bisa memilih menu dan checkout dalam beberapa ketukan, dan staf tidak melewatkan pesanan.

## Positioning

Satu web yang melayani dua cara memesan, makan di tempat dan antar, dengan alur checkout yang sama, ditambah reservasi meja.

## Operating Context

- Proyek tugas/portofolio dengan kedai fiktif. Data contoh (menu, harga, alamat) boleh dipakai, tapi tanpa klaim berlebihan.
- Bahasa antarmuka: Bahasa Indonesia. Mata uang: Rupiah (Rp 25.000).
- Ongkos kirim tetap Rp 15.000 (`Order::DELIVERY_FEE`).

## Capabilities and Constraints

- Laravel 12, Blade, Bootstrap 5 dan Bootstrap Icons dari CDN, CSS/JS di `public/`. Tanpa build step Vite.
- Kategori menu: kopi, teh.
- Login memakai email (laravel/ui). Keranjang disimpan di session; checkout wajib login.
- Reservasi dan pesan kontak disimpan ke database dan bisa dilihat admin.
- Belum ada: pembayaran online, lupa password, halaman syarat & ketentuan.

## Brand Commitments

- Nama: **Cafein Holic**.
- Alamat contoh: 123 Coffee Street, Jakarta Pusat 10110 · (021) 555-7890.

## Evidence on Hand

- Foto menu dan suasana berupa URL Unsplash (seeder dan view). Tidak ada foto kedai asli.
- Tidak ada testimoni, penghargaan, atau statistik pelanggan yang nyata. Jangan dibuat-buat.

## Product Principles

1. Memesan lebih penting daripada bercerita: menu dan keranjang selalu sedekat mungkin.
2. Ramah HP lebih dulu, karena pelanggan memesan dari meja.
3. Jujur: tidak ada angka, penghargaan, atau testimoni palsu.
4. Staf harus bisa membaca status pesanan sekilas.
