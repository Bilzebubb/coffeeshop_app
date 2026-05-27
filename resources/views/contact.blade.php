@extends('layouts.customer')

@section('title', 'Contact - Cafein Holic')

@section('content')
    <section class="hero-section text-center d-flex align-items-center justify-content-center" style="background-image: linear-gradient(rgba(60, 42, 33, 0.8), rgba(60, 42, 33, 0.9)), url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); min-height: 50vh; background-size: cover; background-position: center; margin-top: -70px; padding-top: 70px;">
        <div class="container text-white py-5 mt-4">
            <h1 class="display-4 fw-bold mb-3">Get in Touch</h1>
            <p class="lead mb-0 text-white-50">We'd love to hear from you. Reach out with any questions or feedback.</p>
        </div>
    </section>

    <section class="py-5" style="background-color: #F7F3E9;">
        <div class="container py-4">
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="sticky-top" style="top: 100px;">
                        <h3 class="fw-bold mb-4" style="color: #5C3D2E;">Contact Information</h3>
                        
                        <div class="d-flex mb-4 align-items-start gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 50px; height: 50px; background-color: #B85C38; color: #F7F3E9;">
                                <i class="bi bi-geo-alt-fill fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1" style="color: #5C3D2E;">Our Location</h6>
                                <p class="text-muted small mb-0">Jl. Utama Raya No. 12<br>Cimahi Selatan, Kota Cimahi 40533</p>
                            </div>
                        </div>
                        
                        <div class="d-flex mb-4 align-items-start gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 50px; height: 50px; background-color: #B85C38; color: #F7F3E9;">
                                <i class="bi bi-telephone-fill fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1" style="color: #5C3D2E;">Phone Number</h6>
                                <p class="text-muted small mb-0">(022) 555-7890<br>Mon-Sun, 8 AM - 10 PM</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 50px; height: 50px; background-color: #B85C38; color: #F7F3E9;">
                                <i class="bi bi-envelope-fill fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1" style="color: #5C3D2E;">Email Address</h6>
                                <p class="text-muted small mb-0">hello@cafeinholic.com<br>inquiries@cafeinholic.com</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
                        <div class="card-body p-4 p-md-5">
                            <h3 class="fw-bold mb-4" style="color: #5C3D2E;">Send us a Message</h3>
                            
                            <form class="needs-validation" novalidate>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-muted small">Your Name *</label>
                                        <input type="text" class="form-control form-control-lg bg-light border-0" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-muted small">Email Address *</label>
                                        <input type="email" class="form-control form-control-lg bg-light border-0" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold text-muted small">Subject *</label>
                                        <select class="form-select form-select-lg bg-light border-0" required>
                                            <option value="" selected disabled>Select a subject</option>
                                            <option value="general">General Inquiry</option>
                                            <option value="reservation">Reservation Question</option>
                                            <option value="feedback">Feedback & Suggestions</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold text-muted small">Message *</label>
                                        <textarea class="form-control bg-light border-0" rows="5" required placeholder="Type your message here..."></textarea>
                                    </div>
                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn btn-lg w-100 rounded-pill text-white fw-bold shadow-sm custom-btn-submit" style="background-color: #5C3D2E;">
                                            <i class="bi bi-send me-2"></i> Send Message
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <h3 class="fw-bold mb-4" style="color: #5C3D2E;">Frequently Asked Questions</h3>
                    <div class="accordion border-0" id="faqAccordion">
                        <div class="accordion-item border-0 mb-3 rounded-4 shadow-sm overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button fw-bold collapsed" style="color: #5C3D2E;" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Do you offer takeaway and delivery?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted bg-white">
                                    Yes! We offer both takeaway and delivery services through our website. Delivery is available within a 5km radius.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const contactForm = document.querySelector('.needs-validation');
            
            contactForm.addEventListener('submit', function(event) {
                event.preventDefault();
                event.stopPropagation();
                
                if (this.checkValidity()) {
                    const submitButton = this.querySelector('button[type="submit"]');
                    const originalText = submitButton.innerHTML;
                    
                    submitButton.innerHTML = '<i class="bi bi-check-circle me-2"></i> Message Sent!';
                    submitButton.style.backgroundColor = '#198754'; // Bootstrap success green
                    
                    setTimeout(() => {
                        this.reset();
                        submitButton.innerHTML = originalText;
                        submitButton.style.backgroundColor = '#5C3D2E';
                        this.classList.remove('was-validated');
                    }, 3000);
                }
                
                this.classList.add('was-validated');
            }, false);
        });
    </script>
@endsection