<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Cafein Holic: scan QR di meja, pesan kopi dan teh tanpa antre. Member dapat poin dan promo.">
    <meta name="theme-color" content="#1c1a17">
    <title>@hasSection('title')@yield('title') · @endif{{ config('cafe.name') }}</title>
    @stack('head')

    <link rel="preload" href="{{ asset('fonts/bungee-400-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">
    <a href="#isi" class="visually-hidden-focusable tombol position-absolute m-2" style="z-index: 3000;">Lewati ke isi</a>
    @include('components.navbar')
    @include('components.toast')

    <main id="isi" class="flex-grow-1">
        @yield('content')
    </main>

    @include('components.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
