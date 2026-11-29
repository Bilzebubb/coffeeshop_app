@extends('layouts.customer')

@section('title', 'Keranjang & Checkout')

@section('content')
@php
    $cart = session('cart', []);
    $subtotal = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);
    $isOnline = old('order_type') === 'online';
@endphp

<section class="bagian-rapat">
    <div class="container">
        <h1 class="judul mb-4">Keranjang</h1>

        @if (empty($cart))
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
                            @foreach ($cart as $id => $item)
                                <li class="d-flex align-items-center justify-content-between gap-3 py-2 {{ $loop->first ? '' : 'border-top' }}" style="border-color: rgba(255,248,236,.25) !important;">
                                    <div class="flex-grow-1">
                                        <div class="fw-bold">{{ $item['name'] }}</div>
                                        <div class="small harga" style="color: #e6dccb;">Rp {{ number_format($item['price'], 0, ',', '.') }} / item</div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <form action="{{ route('cart.decrease', $id) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="tombol tombol-ikon tombol-garis" aria-label="Kurangi {{ $item['name'] }}"><i class="bi bi-dash-lg" aria-hidden="true"></i></button>
                                        </form>
                                        <span class="fw-bold angka" style="min-width: 1.5rem; text-align: center;">{{ $item['quantity'] }}</span>
                                        <form action="{{ route('cart.add', $id) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="tombol tombol-ikon" aria-label="Tambah {{ $item['name'] }}"><i class="bi bi-plus-lg" aria-hidden="true"></i></button>
                                        </form>
                                    </div>
                                    <div class="harga fw-bold text-end" style="min-width: 6.5rem;">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</div>
                                </li>
                            @endforeach
                        </ul>

                        <hr class="list-pemisah">
                        <dl class="mb-0 angka">
                            <div class="d-flex justify-content-between"><dt class="fw-normal">Subtotal</dt><dd class="mb-1">Rp {{ number_format($subtotal, 0, ',', '.') }}</dd></div>
                            <div class="d-flex justify-content-between" id="barisOngkir" @unless ($isOnline) hidden @endunless>
                                <dt class="fw-normal">Ongkos kirim</dt><dd class="mb-1">Rp {{ number_format($deliveryFee, 0, ',', '.') }}</dd>
                            </div>
                            <div class="d-flex justify-content-between fs-5 fw-bold pt-2">
                                <dt>Total</dt>
                                <dd class="mb-0" style="color: var(--kuning);" id="teksTotal">Rp {{ number_format($subtotal + ($isOnline ? $deliveryFee : 0), 0, ',', '.') }}</dd>
                            </div>
                        </dl>
                    </div>
                    <a href="{{ route('menu.index') }}" class="d-inline-block mt-3 fw-bold"><i class="bi bi-arrow-left" aria-hidden="true"></i> Tambah menu lain</a>
                </div>

                <div class="col-lg-7">
                    <form action="{{ route('order.store') }}" method="POST" class="panel panel-tepi di-kertas">
                        @csrf
                        <h2 class="judul-kecil mb-3">Detail Pesanan</h2>

                        <fieldset class="mb-4">
                            <legend class="label">Cara pesan</legend>
                            <div class="row g-3">
                                <div class="col-sm-6 pilihan">
                                    <input type="radio" name="order_type" id="tipeMeja" value="dine_in" @checked(! $isOnline)>
                                    <label for="tipeMeja"><i class="bi bi-shop" aria-hidden="true"></i><span><strong class="d-block">Makan di tempat</strong><small>Diantar ke mejamu</small></span></label>
                                </div>
                                <div class="col-sm-6 pilihan">
                                    <input type="radio" name="order_type" id="tipeAntar" value="online" @checked($isOnline)>
                                    <label for="tipeAntar"><i class="bi bi-bicycle" aria-hidden="true"></i><span><strong class="d-block">Diantar</strong><small>Ongkir Rp {{ number_format($deliveryFee, 0, ',', '.') }}</small></span></label>
                                </div>
                            </div>
                        </fieldset>

                        <div class="mb-3" id="isianMeja" @if ($isOnline) hidden @endif>
                            <label for="table_number" class="label">Nomor meja</label>
                            <input type="text" inputmode="numeric" class="isian @error('table_number') is-invalid @enderror" name="table_number" id="table_number"
                                   value="{{ old('table_number') }}" maxlength="10" placeholder="Contoh: 05" @unless ($isOnline) required @endunless>
                            <div class="bantuan">Nomornya tertempel di mejamu.</div>
                            @error('table_number') <div class="pesan-salah">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3" id="isianAlamat" @unless ($isOnline) hidden @endunless>
                            <label for="delivery_address" class="label">Alamat pengiriman</label>
                            <textarea class="isian @error('delivery_address') is-invalid @enderror" name="delivery_address" id="delivery_address" rows="3"
                                      maxlength="500" placeholder="Jalan, nomor rumah, RT/RW, patokan" @if ($isOnline) required @endif>{{ old('delivery_address') }}</textarea>
                            @error('delivery_address') <div class="pesan-salah">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="label">Catatan <small>(opsional)</small></label>
                            <textarea class="isian" name="notes" id="notes" rows="2" maxlength="500" placeholder="Contoh: es dipisah, gula sedikit">{{ old('notes') }}</textarea>
                        </div>

                        @auth
                            <button type="submit" class="tombol tombol-besar w-100">
                                <i class="bi bi-check2-circle" aria-hidden="true"></i> Kirim Pesanan
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="tombol tombol-besar w-100">
                                <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Masuk untuk Memesan
                            </a>
                            <p class="bantuan text-center mt-2 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar dulu</a>, keranjangmu tetap tersimpan.</p>
                        @endauth
                    </form>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
    (() => {
        const meja = document.getElementById('tipeMeja');
        if (!meja) return;
        const subtotal = {{ $subtotal }}, ongkir = {{ $deliveryFee }};
        const rupiah = n => 'Rp ' + n.toLocaleString('id-ID');

        function ubah() {
            const antar = document.getElementById('tipeAntar').checked;
            document.getElementById('isianMeja').hidden = antar;
            document.getElementById('isianAlamat').hidden = !antar;
            document.getElementById('table_number').required = !antar;
            document.getElementById('delivery_address').required = antar;
            document.getElementById('barisOngkir').hidden = !antar;
            document.getElementById('teksTotal').textContent = rupiah(subtotal + (antar ? ongkir : 0));
        }
        document.querySelectorAll('input[name="order_type"]').forEach(r => r.addEventListener('change', ubah));
    })();
</script>
@endpush
