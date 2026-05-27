@extends('layouts.customer')

@section('title', 'Welcome to Cafein Holic')

@section('content')
<!-- Hero Section -->
<section class="hero-section text-center d-flex align-items-center justify-content-center position-relative" style="background-image: linear-gradient(rgba(60, 42, 33, 0.7), rgba(60, 42, 33, 0.85)), url('https://images.unsplash.com/photo-1497935586351-b67a49e012bf?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); min-height: 90vh; background-size: cover; background-position: center; margin-top: -70px; padding-top: 70px;">
    <div class="container text-white py-5 mt-4 position-relative" style="z-index: 2;">
        <span class="badge mb-3 px-3 py-2 rounded-pill shadow-sm" style="background-color: #B85C38; font-size: 0.9rem; letter-spacing: 1px;">
            <i class="bi bi-star-fill text-warning me-1"></i> 100% Premium Arabica
        </span>
        <h1 class="display-3 fw-bold mb-4">Start Your Day<br>With The Perfect Brew</h1>
        <p class="lead mb-5 mx-auto text-light" style="max-width: 600px; color: #F7F3E9 !important;">
            Experience the finest coffee blends in a cozy atmosphere. Whether you need to focus, relax, or catch up with friends, Cafein Holic is your place.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('order.form') }}" class="btn btn-lg px-5 py-3 rounded-pill text-white fw-bold shadow custom-hover-btn" style="background-color: #B85C38; border: none;">
                <i class="bi bi-cart3 me-2"></i> Order Now
            </a>
            <a href="{{ url('/menu') }}" class="btn btn-lg px-5 py-3 rounded-pill fw-bold custom-hover-outline" style="background-color: transparent; border: 2px solid #F7F3E9; color: #F7F3E9;">
                View Menu
            </a>
        </div>
    </div>
</section>

<!-- Features Highlight Section -->
<section class="py-5" style="background-color: #F7F3E9; margin-top: -30px;">
    <div class="container relative-container">
        <div class="row g-4 justify-content-center" style="margin-top: -80px;">
            <!-- Feature 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-lg rounded-4 h-100 text-center feature-card overflow-hidden">
                    <div class="card-body p-5 bg-white">
                        <div class="d-inline-block p-4 rounded-circle mb-4" style="background-color: rgba(184, 92, 56, 0.1); color: #B85C38;">
                            <i class="bi bi-cup-hot-fill fs-1"></i>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: #5C3D2E;">Finest Beans</h4>
                        <p class="text-muted mb-0">We source only the highest quality Arabica beans from sustainable farms across the archipelago.</p>
                    </div>
                </div>
            </div>
            
            <!-- Feature 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-lg rounded-4 h-100 text-center feature-card overflow-hidden">
                    <div class="card-body p-5 bg-white">
                        <div class="d-inline-block p-4 rounded-circle mb-4" style="background-color: rgba(92, 61, 46, 0.1); color: #5C3D2E;">
                            <i class="bi bi-magic fs-1"></i>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: #5C3D2E;">Expert Baristas</h4>
                        <p class="text-muted mb-0">Our certified baristas craft every cup with precision, ensuring the perfect balance of flavor and aroma.</p>
                    </div>
                </div>
            </div>
            
            <!-- Feature 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-lg rounded-4 h-100 text-center feature-card overflow-hidden">
                    <div class="card-body p-5 bg-white">
                        <div class="d-inline-block p-4 rounded-circle mb-4" style="background-color: rgba(184, 92, 56, 0.1); color: #B85C38;">
                            <i class="bi bi-shop fs-1"></i>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: #5C3D2E;">Cozy Vibe</h4>
                        <p class="text-muted mb-0">A meticulously designed space perfect for deep work, casual meetings, or weekend relaxation.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mini About/Teaser Section -->
<section class="py-5 bg-white">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1559925393-8be0ec4767c8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Cafein Holic Ambiance" class="img-fluid rounded-4 shadow-lg" style="object-fit: cover; height: 100%; min-height: 400px;">
            </div>
            <div class="col-lg-6">
                <h6 class="fw-bold" style="color: #B85C38; letter-spacing: 2px;">DISCOVER MORE</h6>
                <h2 class="display-5 fw-bold mb-4" style="color: #5C3D2E;">More Than Just A Coffee Shop</h2>
                <p class="lead text-muted mb-4">
                    Since 2015, we've been on a mission to redefine the coffee culture. It's not just about what's in the cup; it's about the connections we build.
                </p>
                <a href="{{ url('/about') }}" class="btn rounded-pill px-4 py-2 fw-bold custom-outline-dark">
                    Read Our Story <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action (CTA) Section -->
<section class="py-5 text-center" style="background-color: #3C2A21;">
    <div class="container py-5">
        <h2 class="display-6 fw-bold mb-4" style="color: #F7F3E9;">Craving Something Special?</h2>
        <p class="lead mb-5 mx-auto" style="color: rgba(247, 243, 233, 0.8); max-width: 600px;">
            Explore our curated selection of signature coffees, soothing teas, and fresh artisan pastries delivered right to your table or home.
        </p>
        <div class="d-flex gap-3 justify-content-center">
            <a href="{{ url('/menu') }}" class="btn btn-lg px-5 py-3 rounded-pill text-white fw-bold custom-hover-btn shadow" style="background-color: #B85C38; border: none;">
                Explore Menu
            </a>
            <a href="{{ url('/contact') }}" class="btn btn-lg px-5 py-3 rounded-pill fw-bold text-white custom-outline-light">
                Find Us
            </a>
        </div>
    </div>
</section>
@endsection

@section('styles')
<style>
    .custom-hover-btn {
        transition: all 0.3s ease;
    }
    .custom-hover-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(184, 92, 56, 0.4) !important;
        background-color: #a35030 !important;
    }
    
    .custom-hover-outline {
        transition: all 0.3s ease;
    }
    .custom-hover-outline:hover {
        background-color: #F7F3E9 !important;
        color: #5C3D2E !important;
        transform: translateY(-3px);
    }
    
    .custom-outline-dark {
        border: 2px solid #5C3D2E;
        color: #5C3D2E;
        transition: all 0.3s ease;
    }
    .custom-outline-dark:hover {
        background-color: #5C3D2E;
        color: #F7F3E9;
    }

    .custom-outline-light {
        border: 2px solid rgba(247, 243, 233, 0.5);
        color: #F7F3E9;
        transition: all 0.3s ease;
    }
    .custom-outline-light:hover {
        border-color: #F7F3E9;
        background-color: rgba(247, 243, 233, 0.1);
    }

    .feature-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(92, 61, 46, 0.15) !important;
    }
</style>
@endsection