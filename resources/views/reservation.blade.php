@extends('layouts.customer')

@section('title', 'Reservasi Meja')

@section('content')
<section class="di-toska bagian-rapat">
    <div class="container">
        <h1 class="plang plang-bayang" style="font-size: clamp(2.2rem, 6vw, 3.6rem);">Reservasi Meja</h1>
        <p class="mt-3 mb-0" style="max-width: 46ch;">Isi formulir di bawah. Kami akan menelepon atau mengirim pesan untuk konfirmasi.</p>
    </div>
</section>

<section class="bagian-rapat">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <form action="{{ route('reservation.store') }}" method="POST" class="panel panel-tepi di-kertas">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nama" class="label">Nama</label>
                            <input type="text" id="nama" name="nama" class="isian @error('nama') is-invalid @enderror" value="{{ old('nama', auth()->user()->name ?? '') }}" required maxlength="100" autocomplete="name">
                            @error('nama') <div class="pesan-salah">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="telepon" class="label">Nomor HP / WhatsApp</label>
                            <input type="tel" id="telepon" name="telepon" class="isian @error('telepon') is-invalid @enderror" value="{{ old('telepon', auth()->user()->phone ?? '') }}" required maxlength="20" autocomplete="tel" placeholder="08xxxxxxxxxx">
                            @error('telepon') <div class="pesan-salah">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label for="email" class="label">Email</label>
                            <input type="email" id="email" name="email" class="isian @error('email') is-invalid @enderror" value="{{ old('email', auth()->user()->email ?? '') }}" required maxlength="255" autocomplete="email">
                            @error('email') <div class="pesan-salah">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-sm-5">
                            <label for="tanggal" class="label">Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal" class="isian @error('tanggal') is-invalid @enderror" value="{{ old('tanggal') }}" min="{{ now()->toDateString() }}" required>
                            @error('tanggal') <div class="pesan-salah">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-sm-4">
                            <label for="jam" class="label">Jam</label>
                            <input type="time" id="jam" name="jam" class="isian @error('jam') is-invalid @enderror" value="{{ old('jam', '19:00') }}" min="07:00" max="21:00" step="1800" required>
                            @error('jam') <div class="pesan-salah">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-sm-3">
                            <label for="jumlah_orang" class="label">Jumlah orang</label>
                            <input type="number" id="jumlah_orang" name="jumlah_orang" class="isian @error('jumlah_orang') is-invalid @enderror" value="{{ old('jumlah_orang', 2) }}" min="1" max="20" required>
                            @error('jumlah_orang') <div class="pesan-salah">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label for="catatan" class="label">Catatan <small>(opsional)</small></label>
                            <textarea id="catatan" name="catatan" class="isian" rows="3" maxlength="500" placeholder="Contoh: ulang tahun, butuh kursi bayi, dekat colokan">{{ old('catatan') }}</textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="tombol tombol-besar"><i class="bi bi-calendar-check" aria-hidden="true"></i> Kirim Reservasi</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-lg-4">
                <div class="panel panel-list di-kuning">
                    <h2 class="judul-kecil mb-3">Perlu diketahui</h2>
                    <ul class="mb-0 ps-3">
                        <li class="mb-2">Reservasi bisa untuk jam 07.00–21.00, maksimal 20 orang.</li>
                        <li>Mau batal atau ubah jadwal? Telepon <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('cafe.phone')) }}" class="text-reset fw-bold">{{ config('cafe.phone') }}</a>.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
