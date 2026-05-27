@extends('layouts.customer')

@section('title', 'Riwayat Pesanan - Cafein Holic')

@section('content')
<section class="py-5 bg-light min-vh-100">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                <h2 class="fw-bold mb-4" style="color: #5C3D2E;">
                    <i class="bi bi-receipt me-2"></i> Riwayat Pesanan Saya
                </h2>

                @forelse($orders as $order)
                <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                    <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <span class="text-muted small d-block">Nomor Struk</span>
                            <span class="fw-bold fs-5" style="color: #B85C38;">{{ $order->order_number }}</span>
                        </div>
                        
                        <div class="text-end">
                            <span class="text-muted small d-block mb-1">{{ $order->created_at->format('d M Y, H:i') }}</span>
                            @if($order->status == 'pending')
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i class="bi bi-clock me-1"></i> Menunggu Konfirmasi</span>
                            @elseif($order->status == 'processing')
                                <span class="badge bg-primary px-3 py-2 rounded-pill"><i class="bi bi-fire me-1"></i> Sedang Diproses Chef</span>
                            @elseif($order->status == 'completed')
                                <span class="badge bg-success px-3 py-2 rounded-pill"><i class="bi bi-check2-all me-1"></i> Selesai</span>
                            @else
                                <span class="badge bg-danger px-3 py-2 rounded-pill"><i class="bi bi-x-circle me-1"></i> Dibatalkan</span>
                            @endif
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-7 mb-4 mb-md-0 border-end">
                                <h6 class="fw-bold text-muted mb-3">Detail Menu</h6>
                                @foreach($order->items as $item)
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fw-bold text-brown">{{ $item->quantity }}x</span>
                                        <span>{{ $item->menu->name ?? 'Menu tidak tersedia' }}</span>
                                    </div>
                                    <span class="text-muted small">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                                </div>
                                @endforeach
                            </div>

                            <div class="col-md-5 ps-md-4">
                                <h6 class="fw-bold text-muted mb-3">Tipe Layanan</h6>
                                @if($order->order_type == 'dine_in')
                                    <div class="d-flex align-items-start gap-2 mb-2">
                                        <i class="bi bi-shop text-brown fs-5"></i>
                                        <div>
                                            <span class="d-block fw-bold">Makan di Tempat (Dine-in)</span>
                                            <span class="text-muted">Nomor Meja: {{ $order->table_number }}</span>
                                        </div>
                                    </div>
                                @else
                                    <div class="d-flex align-items-start gap-2 mb-2">
                                        <i class="bi bi-bicycle text-brown fs-5"></i>
                                        <div>
                                            <span class="d-block fw-bold">Pesan Antar (Delivery)</span>
                                            <span class="text-muted">{{ $order->delivery_address }}</span>
                                        </div>
                                    </div>
                                @endif
                                
                                @if($order->notes)
                                    <div class="mt-3 p-3 bg-light rounded-3 small">
                                        <strong>Catatan:</strong> {{ $order->notes }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-white border-top p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Total Pembayaran</span>
                            <span class="fw-bold fs-4" style="color: #5C3D2E;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                    <i class="bi bi-receipt fs-1 text-muted d-block mb-3"></i>
                    <h5 class="fw-bold text-brown">Belum ada pesanan</h5>
                    <p class="text-muted mb-4">Kamu belum pernah memesan apapun. Yuk, mulai ngopi!</p>
                    <a href="{{ url('/menu') }}" class="btn btn-brown rounded-pill px-4">Lihat Menu</a>
                </div>
                @endforelse

            </div>
        </div>
    </div>
</section>

<style>
    .text-brown { color: #5C3D2E !important; }
    .btn-brown { background: #5C3D2E; color: white; }
    .btn-brown:hover { background: #B85C38; color: white; }
</style>
@endsection