@php
    // Current path untuk active state
    $currentPath = request()->path();
    $currentRoute = request()->route()->getName() ?? '';
    
    // Navigation items - HANYA YANG PENTING
    $navItems = [
        [
            'name' => 'Home',
            'url' => url('/home'),
            'route' => 'home',
            'icon' => 'bi-house',
            'is_active' => $currentPath === 'home' || $currentRoute === 'home'
        ],
        [
            'name' => 'About',
            'url' => url('/about'),
            'route' => 'about',
            'icon' => 'bi-info-circle',
            'is_active' => $currentPath === 'about' || $currentRoute === 'about'
        ],
        [
            'name' => 'Menu',
            'url' => url('/menu'),
            'route' => 'menu.index',
            'icon' => 'bi-cup-hot',
            'is_active' => str_contains($currentPath, 'menu') || $currentRoute === 'menu.index'
        ],
        [
            'name' => 'Reservation',
            'url' => url('/reservation'),
            'route' => 'reservation',
            'icon' => 'bi-calendar-check',
            'is_active' => $currentPath === 'reservation' || $currentRoute === 'reservation'
        ],
        [
            'name' => 'Contact',
            'url' => url('/contact'),
            'route' => 'contact',
            'icon' => 'bi-telephone',
            'is_active' => $currentPath === 'contact' || $currentRoute === 'contact'
        ]
    ];
    
    // Cart count (Nanti ini kita ganti pakai database beneran di Tahap 3)
    $cartCount = 3;
    $cartTotal = 24.50;
@endphp

<nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/home') }}">
            <div class="d-flex align-items-center">
                <div class="logo-wrapper me-2">
                    <i class="bi bi-cup-hot-fill"></i>
                </div>
                <div>
                    <span class="brand-text">Cafein Holic</span>
                    <small class="brand-subtitle">Premium Coffee</small>
                </div>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarContent" aria-controls="navbarContent" 
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                @foreach($navItems as $item)
                <li class="nav-item">
                    <a class="nav-link {{ $item['is_active'] ? 'active' : '' }}" 
                       href="{{ $item['url'] }}"
                       title="{{ $item['name'] }}">
                        <i class="bi {{ $item['icon'] }} d-lg-none me-1"></i>
                        {{ $item['name'] }}
                        @if($item['is_active'])
                        <span class="visually-hidden">(current)</span>
                        @endif
                    </a>
                </li>
                @endforeach
            </ul>

            <div class="navbar-actions d-flex align-items-center">
                
                <div class="nav-item dropdown me-3">
                    <a href="#" class="nav-link position-relative" data-bs-toggle="dropdown" aria-expanded="false" title="Shopping Cart">
                        <i class="bi bi-cart3 fs-5"></i>
                        @if($cartCount > 0)
                        <span class="cart-badge">{{ $cartCount }}</span>
                        @endif
                    </a>
                    
                    <div class="dropdown-menu dropdown-menu-end cart-dropdown">
                        <div class="dropdown-header bg-light py-3 px-4">
                            <h6 class="mb-0 fw-bold">Your Cart</h6>
                            <small class="text-muted">{{ $cartCount }} items</small>
                        </div>
                        <div class="dropdown-footer p-3 border-top">
                            <a href="{{ url('/order/form') }}" class="btn btn-brown w-100">
                                <i class="bi bi-cart-check me-2"></i> Checkout Now
                            </a>
                        </div>
                    </div>
                </div>

                @auth
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-avatar me-2">
                            <i class="bi bi-person-circle fs-4"></i>
                        </div>
                        <span class="d-none d-lg-inline">{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        @if(Auth::user()->is_admin)
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2 me-2"></i> Dashboard Admin
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        @endif
                        
                        @if(!Auth::user()->is_admin)
                        <li>
                            <a class="dropdown-item" href="{{ route('order.history') }}">
                                <i class="bi bi-receipt me-2"></i> Pesanan Saya
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        @endif

                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="dropdown-item p-0">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger w-100 text-start border-0 bg-transparent">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                @else
                <div class="d-flex gap-2">
                    <a href="{{ url('/login') }}" class="btn btn-outline-brown btn-sm">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </a>
                </div>
                @endauth
            </div>
        </div>
    </div>
</nav>