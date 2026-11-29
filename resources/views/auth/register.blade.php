@extends('layouts.customer')

@section('title', 'Daftar')

@section('content')
<section class="di-toska bagian">
    <div class="container" style="max-width: 520px;">
        <h1 class="plang plang-bayang text-center mb-4" style="font-size: clamp(2.2rem, 7vw, 3.2rem);">Daftar</h1>

        <form method="POST" action="{{ route('register') }}" class="panel panel-tepi di-kertas">
            @csrf
            <div class="mb-3">
                <label for="name" class="label">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" class="isian @error('name') is-invalid @enderror" required maxlength="255" autocomplete="name" autofocus>
                @error('name') <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="label">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="isian @error('email') is-invalid @enderror" required maxlength="255" autocomplete="email">
                @error('email') <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="phone" class="label">Nomor HP</label>
                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" class="isian @error('phone') is-invalid @enderror" required maxlength="20" autocomplete="tel" placeholder="08xxxxxxxxxx">
                @error('phone') <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <label for="password" class="label">Kata sandi</label>
                    <input id="password" type="password" name="password" class="isian @error('password') is-invalid @enderror" required minlength="6" autocomplete="new-password">
                    <div class="bantuan">Minimal 6 karakter.</div>
                    @error('password') <div class="pesan-salah">{{ $message }}</div> @enderror
                </div>
                <div class="col-sm-6">
                    <label for="password_confirmation" class="label">Ulangi kata sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="isian" required autocomplete="new-password">
                </div>
            </div>

            <button type="submit" class="tombol tombol-besar w-100">Buat Akun</button>

            <p class="text-center mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold">Masuk</a></p>
        </form>
    </div>
</section>
@endsection
