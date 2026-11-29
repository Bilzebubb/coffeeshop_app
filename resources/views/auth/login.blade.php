@extends('layouts.customer')

@section('title', 'Masuk')

@section('content')
<section class="di-toska bagian">
    <div class="container" style="max-width: 480px;">
        <h1 class="plang plang-bayang text-center mb-4" style="font-size: clamp(2.2rem, 7vw, 3.2rem);">Masuk</h1>

        <form method="POST" action="{{ route('login') }}" class="panel panel-tepi di-kertas">
            @csrf
            <div class="mb-3">
                <label for="email" class="label">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="isian @error('email') is-invalid @enderror" required autocomplete="email" autofocus>
                @error('email') <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="label">Kata sandi</label>
                <input id="password" type="password" name="password" class="isian @error('password') is-invalid @enderror" required autocomplete="current-password">
                @error('password') <div class="pesan-salah">{{ $message }}</div> @enderror
            </div>

            <label class="centang mb-4">
                <input type="checkbox" name="remember" @checked(old('remember'))> Ingat saya
            </label>

            <button type="submit" class="tombol tombol-besar w-100">Masuk</button>

            <p class="text-center mt-4 mb-0">Belum punya akun? <a href="{{ route('register') }}" class="fw-bold">Daftar</a></p>
        </form>
    </div>
</section>
@endsection
