@extends('layouts.customer')

@section('content')
@php $poin = config('cafe.points'); @endphp

<section class="hero di-toska">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6">
                <h1 class="plang plang-bayang hero-nama">Cafein<br>Holic</h1>
                <p class="hero-ajak mt-4 mb-4">Scan QR di mejamu, pilih menu, dan pesanan diantar ke meja. Tanpa antre, tanpa harus daftar.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('menu.index') }}" class="tombol tombol-besar">
                        <i class="bi bi-bag-plus" aria-hidden="true"></i> Pesan Sekarang
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="tombol tombol-besar tombol-garis">
                            <i class="bi bi-star" aria-hidden="true"></i> Jadi Member
                        </a>
                    @endguest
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
                            <div class="text-end">@include('components.harga')</div>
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
        <h2 id="cara-pesan" class="judul mb-4">Cara pesan</h2>
        <ol class="panel panel-tepi di-kertas bagi-kolom list-unstyled mb-0">
            <li>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <i class="bi bi-qr-code-scan fs-2" aria-hidden="true"></i>
                    <h3 class="judul-kecil">1. Scan QR</h3>
                </div>
                <p class="mb-0">QR ada di setiap meja. Nomor mejamu langsung terisi.</p>
            </li>
            <li>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <i class="bi bi-cup-hot fs-2" aria-hidden="true"></i>
                    <h3 class="judul-kecil">2. Pilih menu</h3>
                </div>
                <p class="mb-0">Tambahkan ke keranjang, tulis catatan kalau perlu, lalu kirim pesanan.</p>
            </li>
            <li>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <i class="bi bi-bell fs-2" aria-hidden="true"></i>
                    <h3 class="judul-kecil">3. Bayar &amp; tunggu</h3>
                </div>
                <p class="mb-0">Bayar pakai QRIS dari HP. Pesanan diantar ke mejamu, statusnya bisa kamu pantau.</p>
            </li>
        </ol>
    </div>
</section>

<section class="bagian" aria-labelledby="judul-member">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-5">
                <h2 id="judul-member" class="judul">Lebih untung jadi member</h2>
                <p class="lebar-baca mb-4">Pesan tanpa daftar tetap bisa. Tapi kalau masuk dulu, tiap pesanan menambah poin yang bisa dipakai sebagai potongan.</p>
                @guest
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('register') }}" class="tombol tombol-toska">Daftar Gratis</a>
                        <a href="{{ route('login') }}" class="tombol tombol-garis">Sudah punya akun</a>
                    </div>
                @else
                    <p class="fw-bold mb-0">Poinmu sekarang: <span class="angka">{{ number_format(auth()->user()->points, 0, ',', '.') }}</span> poin</p>
                @endguest
            </div>
            <div class="col-lg-7">
                <ul class="panel panel-list di-tinta list-unstyled mb-0 d-grid gap-3">
                    <li class="d-flex gap-3">
                        <i class="bi bi-gift fs-3" style="color: var(--kuning);" aria-hidden="true"></i>
                        <div><strong class="d-block">{{ $poin['signup_bonus'] }} poin hadiah</strong>Langsung masuk setelah daftar, senilai Rp {{ number_format($poin['signup_bonus'] * $poin['value'], 0, ',', '.') }}.</div>
                    </li>
                    <li class="d-flex gap-3">
                        <i class="bi bi-star fs-3" style="color: var(--kuning);" aria-hidden="true"></i>
                        <div><strong class="d-block">1 poin tiap Rp {{ number_format($poin['earn_per'], 0, ',', '.') }}</strong>1 poin = potongan Rp {{ number_format($poin['value'], 0, ',', '.') }} di pesanan berikutnya.</div>
                    </li>
                    <li class="d-flex gap-3">
                        <i class="bi bi-tag fs-3" style="color: var(--kuning);" aria-hidden="true"></i>
                        <div><strong class="d-block">Harga member</strong>Beberapa menu lebih murah untuk member.</div>
                    </li>
                    <li class="d-flex gap-3">
                        <i class="bi bi-ticket-perforated fs-3" style="color: var(--kuning);" aria-hidden="true"></i>
                        <div><strong class="d-block">Kode promo</strong>Promo khusus member yang bisa dipakai saat checkout.</div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section id="tentang" class="bagian di-kertas" aria-labelledby="judul-tentang">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-7">
                <h2 id="judul-tentang" class="judul">Tentang kami</h2>
                <p class="lebar-baca">Cafein Holic berawal dari gerobak kopi di pinggir jalan. Sekarang kami punya kedai kecil di Jakarta Pusat, dengan menu yang tetap sederhana: kopi dan teh yang diseduh saat dipesan.</p>
                <a href="{{ route('contact') }}" class="tombol tombol-garis">Hubungi Kami</a>
            </div>
            <div class="col-lg-5">
                <div class="panel panel-list di-toska">
                    <h3 class="judul-kecil mb-3">Jam Buka</h3>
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
