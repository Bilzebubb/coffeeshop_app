@extends('layouts.customer')

@section('title', 'Kontak')

@section('content')
<section class="di-toska bagian-rapat">
    <div class="container">
        <h1 class="plang plang-bayang" style="font-size: clamp(2.2rem, 6vw, 3.6rem);">Kontak</h1>
        <p class="mt-3 mb-0" style="max-width: 46ch;">Ada pertanyaan, saran, atau keluhan soal pesanan? Kirim pesan, kami balas lewat email.</p>
    </div>
</section>

<section class="bagian-rapat">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <form action="{{ route('contact.store') }}" method="POST" class="panel panel-tepi di-kertas">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nama" class="label">Nama</label>
                            <input type="text" id="nama" name="nama" class="isian @error('nama') is-invalid @enderror" value="{{ old('nama', auth()->user()->name ?? '') }}" required maxlength="100" autocomplete="name">
                            @error('nama') <div class="pesan-salah">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="label">Email</label>
                            <input type="email" id="email" name="email" class="isian @error('email') is-invalid @enderror" value="{{ old('email', auth()->user()->email ?? '') }}" required maxlength="255" autocomplete="email">
                            @error('email') <div class="pesan-salah">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label for="pesan" class="label">Pesan</label>
                            <textarea id="pesan" name="pesan" class="isian @error('pesan') is-invalid @enderror" rows="6" required maxlength="2000">{{ old('pesan') }}</textarea>
                            @error('pesan') <div class="pesan-salah">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <button type="submit" class="tombol tombol-besar"><i class="bi bi-send" aria-hidden="true"></i> Kirim Pesan</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-lg-5">
                <div class="panel panel-list di-tinta">
                    <h2 class="judul-kecil mb-3" style="color: var(--kuning);">Datang langsung</h2>
                    <address class="mb-3">
                        <i class="bi bi-geo-alt me-2" aria-hidden="true"></i>{{ config('cafe.address') }}<br>
                        <i class="bi bi-telephone me-2" aria-hidden="true"></i><a href="tel:{{ preg_replace('/[^0-9+]/', '', config('cafe.phone')) }}" style="color: var(--tulang);">{{ config('cafe.phone') }}</a><br>
                        <i class="bi bi-envelope me-2" aria-hidden="true"></i><a href="mailto:{{ config('cafe.email') }}" style="color: var(--tulang);">{{ config('cafe.email') }}</a>
                    </address>
                    <hr class="list-pemisah">
                    <dl class="row mb-0 angka">
                        @foreach (config('cafe.hours') as $hari => $jam)
                            <dt class="col-6 fw-semibold">{{ $hari }}</dt>
                            <dd class="col-6 mb-1 text-end">{{ $jam }}</dd>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
