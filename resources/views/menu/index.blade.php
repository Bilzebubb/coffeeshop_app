@extends('layouts.customer')

@section('title', 'Menu')

@section('content')
@php
    $cartCount = array_sum(session('keranjang', []));
    $cartTotal = $cartCount ? (new App\Support\Checkout(session('keranjang'), auth()->user()))->subtotal : 0;
@endphp

<section class="di-toska bagian-rapat">
    <div class="container">
        <h1 class="plang plang-bayang" style="font-size: clamp(2.4rem, 6vw, 3.8rem);">Menu</h1>
        @if (session('meja'))
            <p class="mt-3 mb-0 fw-bold"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Kamu di Meja {{ session('meja') }}</p>
        @endif
        <p class="mt-2 mb-0" style="max-width: 44ch;">Tekan <strong>Tambah</strong> pada menu yang kamu mau, lalu checkout dari keranjang.</p>
    </div>
</section>

<nav class="tab-kategori py-3" aria-label="Kategori menu">
    <div class="container d-flex gap-2 flex-wrap">
        @foreach (App\Models\Menu::CATEGORIES as $key => $label)
            <a href="#{{ $key }}">{{ $label }}</a>
        @endforeach
    </div>
</nav>

@foreach (App\Models\Menu::CATEGORIES as $key => $label)
    <section id="{{ $key }}" class="bagian-rapat" aria-labelledby="judul-{{ $key }}">
        <div class="container">
            <h2 id="judul-{{ $key }}" class="judul mb-4">{{ $label }}</h2>
            <div class="row g-3 g-lg-4">
                @forelse ($menus[$key] ?? [] as $item)
                    @include('menu._card')
                @empty
                    <p class="teks-lembut">Belum ada menu di kategori ini.</p>
                @endforelse
            </div>
        </div>
    </section>
@endforeach

@if ($cartCount > 0)
    <div class="bilah-keranjang di-tinta">
        <div class="container d-flex align-items-center justify-content-between gap-3">
            <div>
                <div class="fw-bold">{{ $cartCount }} item di keranjang</div>
                <div class="harga" style="color: var(--kuning); font-weight: 800;">Rp {{ number_format($cartTotal, 0, ',', '.') }}</div>
            </div>
            <a href="{{ route('order.form') }}" class="tombol">Checkout <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </div>
    </div>
@endif
@endsection
