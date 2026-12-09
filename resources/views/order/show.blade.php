@extends('layouts.customer')

@section('title', 'Pesanan '.$order->order_number)

@if ($order->isActive())
    {{-- Muat ulang tiap 30 detik selama pesanan belum selesai, agar status terbaru terlihat. --}}
    @push('head')<meta http-equiv="refresh" content="30">@endpush
@endif

@section('content')
<section class="bagian-rapat">
    <div class="container" style="max-width: 860px;">
        <h1 class="judul mb-2">
            @switch($order->status)
                @case('pending') Pesanan diterima @break
                @case('processing') Sedang dibuat @break
                @case('completed') Pesanan selesai @break
                @default Pesanan dibatalkan
            @endswitch
        </h1>
        <p class="lebar-baca mb-4">
            @if ($order->isActive())
                Tunggu di meja {{ $order->table_number }}, pesananmu akan diantar. Halaman ini memperbarui status sendiri.
            @elseif ($order->status === 'completed')
                Selamat menikmati!
            @else
                Pesanan ini dibatalkan. {{ $order->points_used ? 'Poin yang dipakai sudah dikembalikan.' : '' }}
            @endif
        </p>

        @if (! $order->paid_at && $order->status !== 'cancelled')
            <div class="panel panel-tepi di-kertas mb-3 d-flex flex-column flex-sm-row align-items-center gap-4">
                @if (file_exists(public_path(config('cafe.qris_image'))))
                    <img src="{{ asset(config('cafe.qris_image')) }}" alt="QRIS {{ config('cafe.name') }}" style="width: 220px; max-width: 100%; border: 2px solid var(--tinta); border-radius: var(--sudut-kecil);">
                @else
                    <p class="mb-0 teks-lembut" style="max-width: 220px;">Gambar QRIS belum dipasang. Silakan bayar di kasir.</p>
                @endif
                <div>
                    <h2 class="judul-kecil mb-2">Bayar pakai QRIS</h2>
                    <p class="mb-1">Scan dengan m-banking atau e-wallet, lalu bayar tepat</p>
                    <p class="harga fs-3 fw-bold mb-2">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                    <p class="bantuan mb-0">Kasir akan mengecek pembayaranmu, lalu status berubah jadi <strong>Lunas</strong>.</p>
                </div>
            </div>
        @endif

        @include('order._struk')

        @if ($order->user_id)
            @if ($order->isActive())
                <p class="fw-bold" style="color: var(--toska-tua);">Kamu akan dapat {{ App\Support\Checkout::pointsFor($order->total_price) }} poin setelah pesanan selesai.</p>
            @endif
        @else
            <div class="panel panel-tepi di-kuning d-flex flex-wrap justify-content-between align-items-center gap-3">
                <p class="mb-0 fw-bold">Pesanan ini senilai {{ App\Support\Checkout::pointsFor($order->total_price) }} poin kalau kamu member. Daftar untuk dapat {{ config('cafe.points.signup_bonus') }} poin hadiah.</p>
                <a href="{{ route('register') }}" class="tombol tombol-toska">Daftar</a>
            </div>
        @endif

        <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="{{ route('menu.index') }}" class="tombol tombol-garis">Pesan lagi</a>
            <a href="{{ route('order.history') }}" class="tombol tombol-garis">Semua pesanan</a>
        </div>
    </div>
</section>
@endsection
