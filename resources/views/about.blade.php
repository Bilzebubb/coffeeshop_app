@extends('layouts.customer')

@section('title', 'About Us - Cafein Holic')

@section('content')
    <section class="hero-section text-center d-flex align-items-center justify-content-center" style="background-image: linear-gradient(rgba(60, 42, 33, 0.8), rgba(60, 42, 33, 0.9)), url('https://images.unsplash.com/photo-1445116572660-236099ec97a0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); min-height: 60vh; background-size: cover; background-position: center; margin-top: -70px; padding-top: 70px;">
        <div class="container text-white py-5 mt-4">
            <h1 class="display-4 fw-bold mb-3">Our Story</h1>
            <p class="lead mb-0 text-white-50">Discover the passion behind every cup at Cafein Holic</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-4" style="color: #5C3D2E;">From Humble Beginnings</h2>
                    <p class="lead mb-4 text-muted">Founded in 2015 by two friends with a shared passion for exceptional coffee, Cafein Holic started as a small corner shop.</p>
                    <p class="mb-4 text-muted">What began as a dream to serve the perfect cup of coffee has evolved into a beloved community hub where coffee lovers gather to connect, create, and enjoy.</p>
                    <p class="mb-0 text-muted">Today, we continue to honor our roots while innovating to bring you the best coffee experience possible.</p>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1516733968668-dbdce39c4651?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                             class="img-fluid rounded-4 shadow-lg" 
                             alt="Cafein Holic Beginnings">
                        <div class="position-absolute top-0 start-0 p-3 rounded-3 shadow" 
                             style="background-color: #B85C38; color: #F7F3E9; transform: translate(-20px, -20px);">
                            <h3 class="fw-bold mb-0">2015</h3>
                            <small>Our Journey Begins</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" style="background-color: #F7F3E9;">
        <div class="container py-4">
            <div class="row mb-5 text-center">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-6 fw-bold mb-3" style="color: #5C3D2E;">Our Core Values</h2>
                    <p class="text-muted">The principles that guide everything we do</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 bg-white shadow-sm h-100 rounded-4 custom-card-hover">
                        <div class="card-body p-4 p-md-5">
                            <div class="mb-4 d-inline-block p-3 rounded-circle" style="background-color: rgba(92, 61, 46, 0.1); color: #5C3D2E;">
                                <i class="bi bi-tree-fill fs-2"></i>
                            </div>
                            <h4 class="fw-bold mb-3" style="color: #5C3D2E;">Sustainability</h4>
                            <p class="text-muted mb-4">We're committed to environmentally responsible practices, from sourcing to serving.</p>
                            <ul class="list-unstyled text-muted small">
                                <li class="mb-2"><i class="bi bi-check-circle-fill me-2" style="color: #B85C38;"></i> Ethically sourced beans</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill me-2" style="color: #B85C38;"></i> Compostable packaging</li>
                                <li><i class="bi bi-check-circle-fill me-2" style="color: #B85C38;"></i> Energy-efficient equipment</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 bg-white shadow-sm h-100 rounded-4 custom-card-hover">
                        <div class="card-body p-4 p-md-5">
                            <div class="mb-4 d-inline-block p-3 rounded-circle" style="background-color: rgba(92, 61, 46, 0.1); color: #5C3D2E;">
                                <i class="bi bi-award-fill fs-2"></i>
                            </div>
                            <h4 class="fw-bold mb-3" style="color: #5C3D2E;">Quality</h4>
                            <p class="text-muted mb-4">Every cup is crafted with precision and care, using only the finest ingredients.</p>
                            <ul class="list-unstyled text-muted small">
                                <li class="mb-2"><i class="bi bi-check-circle-fill me-2" style="color: #B85C38;"></i> Premium Arabica beans</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill me-2" style="color: #B85C38;"></i> Fresh daily preparation</li>
                                <li><i class="bi bi-check-circle-fill me-2" style="color: #B85C38;"></i> Expert barista training</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 bg-white shadow-sm h-100 rounded-4 custom-card-hover">
                        <div class="card-body p-4 p-md-5">
                            <div class="mb-4 d-inline-block p-3 rounded-circle" style="background-color: rgba(92, 61, 46, 0.1); color: #5C3D2E;">
                                <i class="bi bi-people-fill fs-2"></i>
                            </div>
                            <h4 class="fw-bold mb-3" style="color: #5C3D2E;">Community</h4>
                            <p class="text-muted mb-4">We believe in building connections and supporting our local community.</p>
                            <ul class="list-unstyled text-muted small">
                                <li class="mb-2"><i class="bi bi-check-circle-fill me-2" style="color: #B85C38;"></i> Local artists showcase</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill me-2" style="color: #B85C38;"></i> Community events</li>
                                <li><i class="bi bi-check-circle-fill me-2" style="color: #B85C38;"></i> Supporting local suppliers</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" style="background-color: #3C2A21; color: #F7F3E9;">
        <div class="container py-4">
            <div class="row">
                <div class="col-lg-3 col-6 text-center mb-4 mb-lg-0">
                    <h2 class="display-4 fw-bold mb-2" style="color: #B85C38;">8+</h2>
                    <p class="mb-0 text-white-50">Years of Excellence</p>
                </div>
                <div class="col-lg-3 col-6 text-center mb-4 mb-lg-0">
                    <h2 class="display-4 fw-bold mb-2" style="color: #B85C38;">50+</h2>
                    <p class="mb-0 text-white-50">Premium Blends</p>
                </div>
                <div class="col-lg-3 col-6 text-center">
                    <h2 class="display-4 fw-bold mb-2" style="color: #B85C38;">10k+</h2>
                    <p class="mb-0 text-white-50">Happy Customers</p>
                </div>
                <div class="col-lg-3 col-6 text-center">
                    <h2 class="display-4 fw-bold mb-2" style="color: #B85C38;">15+</h2>
                    <p class="mb-0 text-white-50">Industry Awards</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('styles')
<style>
    .custom-card-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .custom-card-hover:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(92, 61, 46, 0.1) !important;
    }
</style>
@endsection