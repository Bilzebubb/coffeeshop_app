# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **Pelanggan:** orang yang mau ngopi di Cafein Holic. Mereka scan QR di meja, memilih menu, mengirim pesanan (tanpa login), dan memantau statusnya. Yang login (member) dapat poin, harga member, dan kode promo. Sebagian besar membuka web dari HP, sering sambil duduk di meja kedai.
- **Admin / staf kedai:** mengelola menu (tambah, edit, hapus, foto), memproses pesanan masuk (pending → diproses → selesai/batal), mengelola kode promo, mencetak QR meja, dan membaca pesan kontak.

## Product Purpose

Web pemesanan untuk satu kedai kopi: pelanggan bisa pesan tanpa antre ke kasir, dan staf melihat semua pesanan di satu panel. Berhasil kalau pelanggan bisa memilih menu dan checkout dalam beberapa ketukan, dan staf tidak melewatkan pesanan.

## Positioning

Pesan dari meja lewat QR, tanpa antre dan tanpa wajib daftar. Daftar jadi member memberi alasan untuk kembali: poin, harga member, promo.

## Operating Context

- Proyek tugas/portofolio dengan kedai fiktif. Data contoh (menu, harga, alamat) boleh dipakai, tapi tanpa klaim berlebihan.
- Bahasa antarmuka: Bahasa Indonesia. Mata uang: Rupiah (Rp 25.000).
- Hanya makan di tempat; tidak ada pesan antar dan reservasi.
- Poin (`config/cafe.php`): 1 poin tiap Rp 10.000 dihitung saat pesanan Selesai, 1 poin = potongan Rp 100, bonus daftar 50 poin.

## Capabilities and Constraints

- Laravel 12, Blade, Bootstrap 5 dan Bootstrap Icons dari CDN, CSS/JS di `public/`. Tanpa build step Vite.
- Kategori menu: kopi, teh.
- Login memakai email (laravel/ui). Keranjang disimpan di session; tamu boleh memesan, nomor meja terisi dari QR `/meja/{nomor}`.
- Pesan kontak disimpan ke database dan bisa dilihat admin.
- Pembayaran: QRIS statis (gambar di `public/images/qris.png`); kasir menandai pesanan Lunas secara manual. Menu bisa ditandai Habis.
- Belum ada: payment gateway (cek bayar otomatis), lupa password, halaman syarat & ketentuan.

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
