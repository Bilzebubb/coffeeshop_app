@extends('layouts.customer') @section('title', 'Order Online - Cafein Holic')

@section('content')
    <section class="hero-section" style="background-image: linear-gradient(rgba(60, 42, 33, 0.9), rgba(60, 42, 33, 0.9)), url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); padding: 6rem 0;">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-3 text-white">Order Online</h1>
                    <p class="lead mb-0 text-white-50">Dapatkan kopi favoritmu di meja atau diantar ke rumah</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card border-0 shadow-lg rounded-3 overflow-hidden">
                        <div class="row g-0">
                            
                            <div class="col-lg-5 p-4" style="background-color: #3C2A21; color: #F7F3E9;">
                                <h3 class="fw-bold mb-4"><i class="bi bi-cart3 me-2"></i> Keranjang Anda</h3>
                                
                                <div class="order-items mb-4">
                                    @php
                                        $total = 0;
                                        $cart = session('cart') ?? [];
                                    @endphp

                                    @forelse ($cart as $id => $details)
                                        @php $total += $details['price'] * $details['quantity']; @endphp
                                        <div class="order-item d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom border-secondary">
                                            <div>
                                                <h6 class="fw-bold mb-1">{{ $details['name'] }}</h6>
                                                <small class="text-muted">Qty: {{ $details['quantity'] }} x Rp {{ number_format($details['price'], 0, ',', '.') }}</small>
                                            </div>
                                            <div class="d-flex align-items-center gap-3">
                                                <span class="fw-bold">Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</span>
                                                <form action="{{ route('cart.remove', $id) }}" method="POST" class="m-0">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger border-0"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center text-muted py-3">
                                            <i class="bi bi-cart-x fs-1 d-block mb-2"></i>
                                            Keranjangmu masih kosong.
                                        </div>
                                    @endforelse
                                </div>

                                <div class="order-summary">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal</span>
                                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2" id="deliveryFeeDisplay" style="display: none !important;">
                                        <span>Ongkos Kirim</span>
                                        <span>Rp 15.000</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-3 fw-bold fs-5 pt-3 border-top border-secondary">
                                        <span>Total</span>
                                        <span id="totalPriceDisplay">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-7 p-4 bg-white">
                                <h3 class="fw-bold mb-4 text-brown" style="color: #5C3D2E;">Detail Pesanan</h3>
                                
                                <form action="{{ route('order.store') }}" method="POST" id="checkoutForm">
                                    @csrf
                                    
                                    <div class="mb-4 p-3 bg-light rounded-3 border">
                                        <label class="form-label fw-bold mb-3 d-block">Pilih Layanan *</label>
                                        <div class="row g-3">
                                            <div class="col-6">
                                                <input type="radio" class="btn-check" name="order_type" id="typeDineIn" value="dine_in" checked autocomplete="off">
                                                <label class="btn btn-outline-secondary w-100 py-3 text-start d-flex align-items-center" for="typeDineIn">
                                                    <i class="bi bi-shop fs-4 me-3"></i>
                                                    <div>
                                                        <strong>Makan di Tempat</strong><br>
                                                        <small>Dine-in</small>
                                                    </div>
                                                </label>
                                            </div>
                                            <div class="col-6">
                                                <input type="radio" class="btn-check" name="order_type" id="typeOnline" value="online" autocomplete="off">
                                                <label class="btn btn-outline-secondary w-100 py-3 text-start d-flex align-items-center" for="typeOnline">
                                                    <i class="bi bi-bicycle fs-4 me-3"></i>
                                                    <div>
                                                        <strong>Pesan Antar</strong><br>
                                                        <small>Delivery</small>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-12" id="dineInFields">
                                            <label for="table_number" class="form-label fw-bold">Nomor Meja *</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-hash"></i></span>
                                                <input type="text" class="form-control form-control-lg" name="table_number" id="table_number" placeholder="Contoh: 05">
                                            </div>
                                            <small class="text-muted">Isi dengan nomor mejamu sekarang.</small>
                                        </div>
                                        
                                        <div class="col-12 d-none" id="onlineFields">
                                            <label for="delivery_address" class="form-label fw-bold">Alamat Pengiriman *</label>
                                            <textarea class="form-control" name="delivery_address" id="delivery_address" rows="3" placeholder="Masukkan alamat lengkap (Jalan, RT/RW, Patokan)..."></textarea>
                                        </div>
                                        
                                        <div class="col-12 mt-4">
                                            <label for="notes" class="form-label fw-bold">Catatan Khusus (Opsional)</label>
                                            <textarea class="form-control" name="notes" id="notes" rows="2" placeholder="Contoh: Es dipisah, gula sedikit..."></textarea>
                                        </div>
                                        
                                        <div class="col-12 mt-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="terms" required>
                                                <label class="form-check-label" for="terms">
                                                    Saya setuju dengan <a href="#" style="color: #B85C38;">syarat dan ketentuan</a>
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <div class="col-12 mt-4">
                                            <button type="submit" class="btn w-100 py-3 rounded-pill text-white fw-bold" style="background-color: #B85C38;">
                                                <i class="bi bi-check-circle me-2"></i> Konfirmasi & Pesan
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .btn-check:checked + .btn-outline-secondary {
            background-color: #f7f3e9;
            border-color: #B85C38;
            color: #5C3D2E;
        }
        .btn-check:checked + .btn-outline-secondary i {
            color: #B85C38;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const typeDineIn = document.getElementById('typeDineIn');
            const typeOnline = document.getElementById('typeOnline');
            
            const dineInFields = document.getElementById('dineInFields');
            const onlineFields = document.getElementById('onlineFields');
            
            const inputTable = document.getElementById('table_number');
            const inputAddress = document.getElementById('delivery_address');
            
            const deliveryFeeDisplay = document.getElementById('deliveryFeeDisplay');
            const totalPriceDisplay = document.getElementById('totalPriceDisplay');
            
            const basePrice = {{ $total }};
            const deliveryFee = 15000;

            function toggleFields() {
                if (typeDineIn.checked) {
                    // Tampilan Dine In
                    dineInFields.classList.remove('d-none');
                    onlineFields.classList.add('d-none');
                    
                    inputTable.setAttribute('required', 'required');
                    inputAddress.removeAttribute('required');
                    
                    // Sembunyikan Ongkir
                    deliveryFeeDisplay.style.setProperty('display', 'none', 'important');
                    totalPriceDisplay.textContent = 'Rp ' + basePrice.toLocaleString('id-ID');
                } else {
                    // Tampilan Online
                    onlineFields.classList.remove('d-none');
                    dineInFields.classList.add('d-none');
                    
                    inputTable.removeAttribute('required');
                    inputAddress.setAttribute('required', 'required');
                    
                    // Munculkan Ongkir
                    deliveryFeeDisplay.style.setProperty('display', 'flex', 'important');
                    totalPriceDisplay.textContent = 'Rp ' + (basePrice + deliveryFee).toLocaleString('id-ID');
                }
            }

            typeDineIn.addEventListener('change', toggleFields);
            typeOnline.addEventListener('change', toggleFields);
            
            // Run on load
            toggleFields();
        });
    </script>
@endsection