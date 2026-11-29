@php
    $links = [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Menu', 'route' => 'menu.index'],
        ['label' => 'Reservasi', 'route' => 'reservation'],
        ['label' => 'Kontak', 'route' => 'contact'],
    ];
    $cartCount = collect(session('cart', []))->sum('quantity');
@endphp

<nav class="navbar navbar-expand-lg navbar-gerobak di-tinta" aria-label="Navigasi utama">
    <div class="container">
        <a class="merek" href="{{ route('home') }}">
            <span class="merek-logo" aria-hidden="true"><i class="bi bi-cup-hot-fill"></i></span>
            <span class="merek-nama">{{ config('cafe.name') }}</span>
        </a>

        <div class="d-flex align-items-center gap-2 order-lg-last">
            <a href="{{ route('order.form') }}" class="tombol tombol-kecil tombol-keranjang" aria-label="Keranjang, {{ $cartCount }} item">
                <i class="bi bi-bag" aria-hidden="true"></i>
                <span class="d-none d-sm-inline">Keranjang</span>
                @if ($cartCount > 0)
                    <span class="jumlah-keranjang">{{ $cartCount }}</span>
                @endif
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUtama"
                    aria-controls="navUtama" aria-expanded="false" aria-label="Buka menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="navUtama">
            <ul class="navbar-nav mx-lg-auto my-2 my-lg-0">
                @foreach ($links as $link)
                    @php $aktif = request()->routeIs($link['route']); @endphp
                    <li class="nav-item">
                        <a class="nav-link {{ $aktif ? 'active' : '' }}" href="{{ route($link['route']) }}" @if ($aktif) aria-current="page" @endif>{{ $link['label'] }}</a>
                    </li>
                @endforeach
            </ul>

            <div class="me-lg-2 mb-2 mb-lg-0">
                @auth
                    <div class="dropdown">
                        <button class="tombol tombol-kecil tombol-garis dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person" aria-hidden="true"></i> {{ Str::words(Auth::user()->name, 1, '') }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end menu-akun">
                            @if (Auth::user()->is_admin)
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2" aria-hidden="true"></i>Panel Admin</a></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('order.history') }}"><i class="bi bi-receipt me-2" aria-hidden="true"></i>Pesanan Saya</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="tombol tombol-kecil tombol-garis">Masuk</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
