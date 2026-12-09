@extends('layouts.customer')

@section('title', 'Pesanan Saya')

@section('content')
<section class="bagian-rapat">
    <div class="container" style="max-width: 860px;">
        <h1 class="judul mb-4">Pesanan Saya</h1>

        @forelse ($orders as $order)
            @include('order._struk')
        @empty
            <div class="panel panel-tepi di-kertas text-center py-5">
                <i class="bi bi-receipt fs-1 d-block mb-2" aria-hidden="true"></i>
                <p class="fw-bold mb-1">Belum ada pesanan.</p>
                <p class="teks-lembut mb-4">Pesanan yang kamu kirim akan muncul di sini beserta statusnya.</p>
                <a href="{{ route('menu.index') }}" class="tombol">Lihat Menu</a>
            </div>
        @endforelse

        @guest
            @if ($orders->isNotEmpty())
                <p class="bantuan">Daftar ini tersimpan di browser ini saja. <a href="{{ route('register') }}">Daftar</a> agar riwayat dan poinmu tersimpan.</p>
            @endif
        @endguest
    </div>
</section>
@endsection
