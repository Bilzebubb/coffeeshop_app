@extends('layouts.customer')

@section('content')
<section class="hero di-toska">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6">
                <h1 class="plang plang-bayang hero-nama">Cafein<br>Holic</h1>
                <p class="hero-ajak mt-4 mb-4">Kopi dan teh diseduh di tempat. Pesan dari HP untuk diminum di meja, atau diantar ke rumahmu.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('menu.index') }}" class="tombol tombol-besar">
                        <i class="bi bi-bag-plus" aria-hidden="true"></i> Pesan Sekarang
                    </a>
                    <a href="{{ route('reservation') }}" class="tombol tombol-besar tombol-garis">
                        <i class="bi bi-calendar-check" aria-hidden="true"></i> Reservasi Meja
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="panel panel-list di-kertas papan-harga">
                    <div class="d-flex justify-content-between align-items-baseline gap-3 mb-2">
                        <h2 class="judul-kecil">Menu Andalan</h2>
                        <a href="{{ route('menu.index') }}" class="fw-bold">Semua menu</a>
                    </div>
                    @forelse ($featured as $item)
                        <div class="baris-menu">
                            @if ($item->image_url)
                                <img src="{{ $item->image_url }}" alt="" loading="lazy">
                            @else
                                <span class="d-grid rounded-circle di-toska" style="width:56px;height:56px;place-items:center;" aria-hidden="true"><i class="bi bi-cup-hot"></i></span>
                            @endif
                            <div>
                                <div class="nama">{{ $item->name }}</div>
                                <div class="small teks-lembut">{{ App\Models\Menu::CATEGORIES[$item->category] ?? $item->category }}</div>
                            </div>
                            <div class="harga">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                            <form action="{{ route('cart.add', $item->id) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="tombol tombol-ikon" aria-label="Tambah {{ $item->name }} ke keranjang">
                                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="teks-lembut mb-0 py-3">Menu belum tersedia.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bagian di-kuning" aria-labelledby="cara-pesan">
    <div class="container">
        <h2 id="cara-pesan" class="judul mb-4">Dua cara pesan</h2>
        <div class="panel panel-tepi di-kertas dua-cara">
            <div>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <i class="bi bi-shop fs-2" aria-hidden="true"></i>
                    <h3 class="judul-kecil">Makan di tempat</h3>
                </div>
                <p class="mb-0">Sudah duduk? Pilih menu, isi nomor mejamu saat checkout, dan pesanan diantar ke meja.</p>
            </div>
            <div>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <i class="bi bi-bicycle fs-2" aria-hidden="true"></i>
                    <h3 class="judul-kecil">Diantar</h3>
                </div>
                <p class="mb-0">Tulis alamatmu saat checkout. Ongkos kirim tetap <strong class="harga">Rp {{ number_format(App\Models\Order::DELIVERY_FEE, 0, ',', '.') }}</strong> ke mana pun.</p>
            </div>
        </div>
        <p class="mt-4 mb-0 fw-bold">Status pesananmu bisa dicek kapan saja di <a href="{{ route('order.history') }}" class="text-reset">Pesanan Saya</a>.</p>
    </div>
</section>

<section id="tentang" class="bagian" aria-labelledby="judul-tentang">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-7">
                <h2 id="judul-tentang" class="judul">Tentang kami</h2>
                <p class="lebar-baca">Cafein Holic berawal dari gerobak kopi di pinggir jalan. Sekarang kami punya kedai kecil di Jakarta Pusat, dengan menu yang tetap sederhana: kopi dan teh yang diseduh saat dipesan.</p>
                <p class="lebar-baca mb-4">Mau datang beramai-ramai? Pesan meja dulu supaya tempatnya kami siapkan.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('reservation') }}" class="tombol tombol-toska">Reservasi Meja</a>
                    <a href="{{ route('contact') }}" class="tombol tombol-garis">Hubungi Kami</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="panel panel-list di-tinta">
                    <h3 class="judul-kecil mb-3" style="color: var(--kuning);">Jam Buka</h3>
                    <dl class="row mb-3 angka">
                        @foreach (config('cafe.hours') as $hari => $jam)
                            <dt class="col-6 fw-semibold">{{ $hari }}</dt>
                            <dd class="col-6 mb-1 text-end">{{ $jam }}</dd>
                        @endforeach
                    </dl>
                    <hr class="list-pemisah">
                    <p class="mb-0"><i class="bi bi-geo-alt me-2" aria-hidden="true"></i>{{ config('cafe.address') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
