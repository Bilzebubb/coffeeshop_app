@extends('layouts.customer')

@section('title', 'Keranjang & Checkout')

@section('content')
@php
    $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.');
    $promo = request('promo', old('promo'));
    $pakaiPoin = request()->boolean('poin', (bool) old('poin'));
@endphp

<section class="bagian-rapat">
    <div class="container">
        <h1 class="judul mb-4">Keranjang</h1>

        @if ($checkout->lines->isEmpty())
            <div class="panel panel-tepi di-kertas text-center py-5">
                <i class="bi bi-bag fs-1 d-block mb-2" aria-hidden="true"></i>
                <p class="fw-bold mb-1">Keranjangmu masih kosong.</p>
                <p class="teks-lembut mb-4">Pilih kopi atau teh dulu dari menu.</p>
                <a href="{{ route('menu.index') }}" class="tombol">Lihat Menu</a>
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-5 order-lg-last">
                    <div class="panel panel-list di-tinta">
                        <h2 class="judul-kecil mb-3" style="color: var(--kuning);">Pesananmu</h2>
                        <ul class="list-unstyled mb-0">
                            @foreach ($checkout->lines as $line)
                                <li class="d-flex align-items-center justify-content-between gap-3 py-2 {{ $loop->first ? '' : 'border-top' }}" style="border-color: rgba(255,248,236,.25) !important;">
                                    <div class="flex-grow-1">
                                        <div class="fw-bold">{{ $line->menu->name }}</div>
                                        <div class="small harga" style="color: #e6dccb;">{{ $rp($line->price) }} / item</div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <form action="{{ route('cart.decrease', $line->menu->id) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="tombol tombol-ikon tombol-garis" aria-label="Kurangi {{ $line->menu->name }}"><i class="bi bi-dash-lg" aria-hidden="true"></i></button>
                                        </form>
                                        <span class="fw-bold angka" style="min-width: 1.5rem; text-align: center;">{{ $line->qty }}</span>
                                        <form action="{{ route('cart.add', $line->menu->id) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="tombol tombol-ikon" aria-label="Tambah {{ $line->menu->name }}"><i class="bi bi-plus-lg" aria-hidden="true"></i></button>
                                        </form>
                                    </div>
                                    <div class="harga fw-bold text-end" style="min-width: 6.5rem;">{{ $rp($line->total) }}</div>
                                </li>
                            @endforeach
                        </ul>

                        <hr class="list-pemisah">
                        <dl class="mb-0 angka">
                            <div class="d-flex justify-content-between"><dt class="fw-normal">Subtotal</dt><dd class="mb-1">{{ $rp($checkout->subtotal) }}</dd></div>
                            @if ($checkout->promoDiscount)
                                <div class="d-flex justify-content-between"><dt class="fw-normal">Promo {{ $checkout->promo->code }} ({{ $checkout->promo->percent }}%)</dt><dd class="mb-1">−{{ $rp($checkout->promoDiscount) }}</dd></div>
                            @endif
                            @if ($checkout->pointsDiscount)
                                <div class="d-flex justify-content-between"><dt class="fw-normal">Tukar {{ $checkout->pointsUsed }} poin</dt><dd class="mb-1">−{{ $rp($checkout->pointsDiscount) }}</dd></div>
                            @endif
                            <div class="d-flex justify-content-between fs-5 fw-bold pt-2">
                                <dt>Total</dt>
                                <dd class="mb-0" style="color: var(--kuning);">{{ $rp($checkout->total) }}</dd>
                            </div>
                        </dl>
                        @auth
                            <p class="small mb-0 mt-2">Dapat <strong>{{ App\Support\Checkout::pointsFor($checkout->total) }} poin</strong> setelah pesanan selesai.</p>
                        @endauth
                    </div>
                    <a href="{{ route('menu.index') }}" class="d-inline-block mt-3 fw-bold"><i class="bi bi-arrow-left" aria-hidden="true"></i> Tambah menu lain</a>
                </div>

                <div class="col-lg-7 d-grid gap-4 align-content-start">
                    @auth
                        {{-- Pratinjau potongan lewat GET; angka final tetap dihitung ulang saat pesanan dikirim. --}}
                        <form action="{{ route('order.form') }}" method="GET" class="panel panel-tepi di-kuning">
                            <h2 class="judul-kecil mb-3">Untung member</h2>
                            <label for="promo" class="label">Kode promo</label>
                            <div class="d-flex gap-2 mb-1">
                                <input type="text" class="isian text-uppercase @if ($checkout->promoInvalid || $errors->has('promo')) is-invalid @endif" name="promo" id="promo" value="{{ $promo }}" maxlength="30" autocomplete="off">
                                <button type="submit" class="tombol tombol-garis">Pakai</button>
                            </div>
                            @if ($checkout->promoInvalid)
                                <div class="pesan-salah">Kode promo tidak berlaku.</div>
                            @endif
                            <label class="centang mt-3">
                                <input type="checkbox" name="poin" value="1" @checked($pakaiPoin) @disabled(! auth()->user()->points) onchange="this.form.submit()">
                                Pakai poin (punya {{ number_format(auth()->user()->points, 0, ',', '.') }} poin, 1 poin = {{ $rp(config('cafe.points.value')) }})
                            </label>
                        </form>
                    @endauth

                    <form action="{{ route('order.store') }}" method="POST" class="panel panel-tepi di-kertas">
                        @csrf
                        <h2 class="judul-kecil mb-3">Detail Pesanan</h2>
                        @auth
                            <input type="hidden" name="promo" value="{{ $checkout->promo?->code }}">
                            <input type="hidden" name="poin" value="{{ $pakaiPoin ? 1 : 0 }}">
                        @endauth

                        <div class="mb-3">
                            <label for="table_number" class="label">Nomor meja</label>
                            <input type="number" inputmode="numeric" class="isian @error('table_number') is-invalid @enderror" name="table_number" id="table_number"
                                   value="{{ old('table_number', session('meja')) }}" min="1" max="{{ config('cafe.tables') }}" required style="max-width: 10rem;">
                            <div class="bantuan">{{ session('meja') ? 'Terisi otomatis dari QR di mejamu.' : 'Nomornya tertempel di mejamu.' }}</div>
                            @error('table_number') <div class="pesan-salah">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="label">Catatan <small>(opsional)</small></label>
                            <textarea class="isian" name="notes" id="notes" rows="2" maxlength="500" placeholder="Contoh: es dipisah, gula sedikit">{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit" class="tombol tombol-besar w-100">
                            <i class="bi bi-check2-circle" aria-hidden="true"></i> Kirim Pesanan · {{ $rp($checkout->total) }}
                        </button>
                        <p class="bantuan text-center mt-2 mb-0"><i class="bi bi-qr-code" aria-hidden="true"></i> Bayar pakai QRIS setelah pesanan terkirim.</p>
                        @guest
                            <p class="bantuan text-center mt-3 mb-0">
                                Mau dapat poin dan promo? <a href="{{ route('login') }}">Masuk</a> atau <a href="{{ route('register') }}">daftar</a> dulu, keranjangmu tetap tersimpan.
                            </p>
                        @endguest
                    </form>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
