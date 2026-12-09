<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dasbor') · Admin {{ config('cafe.name') }}</title>

    <link rel="preload" href="{{ asset('fonts/bungee-400-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @include('components.toast')

    @php
        $menuAdmin = [
            ['route' => 'admin.dashboard', 'aktif' => 'admin.dashboard', 'icon' => 'bi-speedometer2', 'label' => 'Dasbor'],
            ['route' => 'admin.orders.index', 'aktif' => 'admin.orders.*', 'icon' => 'bi-receipt', 'label' => 'Pesanan'],
            ['route' => 'admin.menus.index', 'aktif' => 'admin.menus.*', 'icon' => 'bi-cup-hot', 'label' => 'Menu'],
            ['route' => 'admin.promos.index', 'aktif' => 'admin.promos.*', 'icon' => 'bi-ticket-perforated', 'label' => 'Promo'],
            ['route' => 'admin.tables', 'aktif' => 'admin.tables', 'icon' => 'bi-qr-code', 'label' => 'QR Meja'],
            ['route' => 'admin.contacts.index', 'aktif' => 'admin.contacts.*', 'icon' => 'bi-envelope', 'label' => 'Pesan Masuk'],
        ];
    @endphp

    <div class="d-flex admin-tata min-vh-100">
        <nav class="admin-sisi di-tinta p-3 d-print-none d-flex flex-column gap-3" aria-label="Navigasi admin">
            <a class="merek px-2 pt-1" href="{{ route('admin.dashboard') }}">
                <span class="merek-logo" aria-hidden="true"><i class="bi bi-cup-hot-fill"></i></span>
                <span class="merek-nama">Admin</span>
            </a>
            <ul class="nav flex-column gap-1">
                @foreach ($menuAdmin as $m)
                    @php $aktif = request()->routeIs($m['aktif']); @endphp
                    <li class="nav-item">
                        <a href="{{ route($m['route']) }}" class="nav-link {{ $aktif ? 'active' : '' }}" @if ($aktif) aria-current="page" @endif>
                            <i class="bi {{ $m['icon'] }}" aria-hidden="true"></i> {{ $m['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="mt-lg-auto d-flex flex-column gap-1">
                <a href="{{ route('home') }}" class="nav-link"><i class="bi bi-shop" aria-hidden="true"></i> Lihat situs</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Keluar</button>
                </form>
            </div>
        </nav>

        <main class="admin-isi">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
