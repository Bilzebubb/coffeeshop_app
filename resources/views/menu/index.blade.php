@extends('layouts.customer')

@section('title', 'Menu - Cafein Holic')

@section('content')

<section class="hero-section"
    style="background-image: linear-gradient(rgba(60,42,33,.85), rgba(60,42,33,.85)),
    url('https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=1920&q=80');
    padding:6rem 0;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold text-white mb-3">Our Menu</h1>
        <p class="lead text-beige mb-0" style="color: #F7F3E9;">
            Discover our carefully curated coffee & tea selections
        </p>
    </div>
</section>

<div class="sticky-top bg-light py-3 border-bottom shadow-sm" style="top: 70px; z-index:1020;">
    <div class="container d-flex justify-content-center gap-2 flex-wrap">
        <a href="#coffee" class="btn btn-outline-brown btn-sm rounded-pill px-4 active">
            ☕ Coffee
        </a>
        <a href="#tea" class="btn btn-outline-brown btn-sm rounded-pill px-4">
            🍵 Tea
        </a>
    </div>
</div>

<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-pill shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
</div>

<section id="coffee" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: #5C3D2E;">Coffee Selection</h2>
            <p class="text-muted">Expertly brewed from premium Arabica beans</p>
        </div>

        <div class="row g-4">
            @forelse($coffeeItems as $item)
            <div class="col-lg-4 col-md-6">
                <div class="menu-card bg-white shadow-sm h-100">

                    @if($item->image)
                        @if(Str::startsWith($item->image, ['http://', 'https://']))
                            <img src="{{ $item->image }}" class="card-img-top" alt="{{ $item->name }}" style="height:200px; object-fit:cover;">
                        @else
                            <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top" alt="{{ $item->name }}" style="height:200px; object-fit:cover;">
                        @endif
                    @else
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="bi bi-image text-muted fs-1"></i>
                        </div>
                    @endif

                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="fw-bold" style="color: #5C3D2E;">{{ $item->name }}</h5>

                        <p class="text-muted small flex-grow-1">
                            {{ Str::limit($item->description, 80) }}
                        </p>

                        <div class="mb-3">
                            @if($item->is_popular)
                                <span class="badge me-1" style="background-color: #5C3D2E;">🔥 Popular</span>
                            @endif
                            @if($item->is_new)
                                <span class="badge bg-warning text-dark">⭐ New</span>
                            @endif
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                            <div class="fw-bold fs-5" style="color: #B85C38;">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </div>

                            <form action="{{ route('cart.add', $item->id) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-brown btn-sm rounded-pill px-3">
                                    <i class="bi bi-cart-plus me-1"></i> Add
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-4 text-muted">
                Menu kopi belum tersedia.
            </div>
            @endforelse
        </div>
    </div>
</section>

<section id="tea" class="py-5" style="background-color: #F7F3E9;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: #5C3D2E;">Tea & Infusions</h2>
            <p class="text-muted">Soothing blends from around the world</p>
        </div>

        <div class="row g-4">
            @forelse($teaItems as $item)
            <div class="col-lg-4 col-md-6">
                <div class="menu-card bg-white shadow-sm h-100">

                    @if($item->image)
                        @if(Str::startsWith($item->image, ['http://', 'https://']))
                            <img src="{{ $item->image }}" class="card-img-top" alt="{{ $item->name }}" style="height:200px; object-fit:cover;">
                        @else
                            <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top" alt="{{ $item->name }}" style="height:200px; object-fit:cover;">
                        @endif
                    @else
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="bi bi-image text-muted fs-1"></i>
                        </div>
                    @endif

                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="fw-bold" style="color: #5C3D2E;">{{ $item->name }}</h5>

                        <p class="text-muted small flex-grow-1">
                            {{ Str::limit($item->description, 80) }}
                        </p>

                        <div class="mb-3">
                            @if($item->is_popular)
                                <span class="badge me-1" style="background-color: #5C3D2E;">🔥 Popular</span>
                            @endif
                            @if($item->is_new)
                                <span class="badge bg-warning text-dark">⭐ New</span>
                            @endif
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                            <div class="fw-bold fs-5" style="color: #B85C38;">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </div>

                            <form action="{{ route('cart.add', $item->id) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-brown btn-sm rounded-pill px-3">
                                    <i class="bi bi-cart-plus me-1"></i> Add
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-4 text-muted">
                Menu teh belum tersedia.
            </div>
            @endforelse
        </div>
    </div>
</section>

@endsection

@section('styles')
<style>
.menu-card {
    border-radius: 14px;
    overflow: hidden;
    transition: 0.3s ease;
}
.menu-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(92, 61, 46, 0.15) !important;
}
.btn-brown {
    background: linear-gradient(135deg, #5C3D2E, #B85C38);
    border: none;
    color: white;
}
.btn-brown:hover {
    background: #5C3D2E;
    color: white;
    transform: translateY(-2px);
}
.btn-outline-brown {
    border: 1px solid #5C3D2E;
    color: #5C3D2E;
    background: transparent;
}
.btn-outline-brown:hover, .btn-outline-brown.active {
    background: #5C3D2E;
    color: white;
}
@media(max-width:768px) {
    .hero-section { padding: 4rem 0 !important; }
    .sticky-top { position: static !important; }
}
</style>
@endsection