@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <div>
            <h2 class="mb-0">Dashboard Overview</h2>
            <p class="text-muted mb-0">Ringkasan performa Cafein Holic hari ini.</p>
        </div>
        <div>
            <span class="text-muted"><i class="bi bi-calendar3 me-2"></i> {{ date('d F Y') }}</span>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row g-4 mb-5">
        <!-- Total Pendapatan -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-muted fw-bold mb-0">Total Pendapatan</h6>
                        <div class="p-2 bg-success bg-opacity-10 rounded-3 text-success">
                            <i class="bi bi-cash-stack fs-4"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0 text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                    <small class="text-muted">Dari pesanan selesai</small>
                </div>
            </div>
        </div>

        <!-- Pesanan Aktif -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-muted fw-bold mb-0">Pesanan Aktif</h6>
                        <div class="p-2 bg-warning bg-opacity-10 rounded-3 text-warning">
                            <i class="bi bi-hourglass-split fs-4"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0 text-warning">{{ $activeOrders }}</h3>
                    <small class="text-muted">Perlu tindakan segera</small>
                </div>
            </div>
        </div>

        <!-- Total Pesanan -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-muted fw-bold mb-0">Total Struk</h6>
                        <div class="p-2 bg-primary bg-opacity-10 rounded-3 text-primary">
                            <i class="bi bi-receipt fs-4"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0 text-primary">{{ $totalOrders }}</h3>
                    <small class="text-muted">Keseluruhan pesanan masuk</small>
                </div>
            </div>
        </div>

        <!-- Total Menu -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-muted fw-bold mb-0">Menu Tersedia</h6>
                        <div class="p-2 rounded-3" style="background-color: rgba(92, 61, 46, 0.1); color: #5C3D2E;">
                            <i class="bi bi-cup-hot fs-4"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0" style="color: #5C3D2E;">{{ $totalMenus }}</h3>
                    <small class="text-muted">Item di katalog</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Pesanan Terbaru -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">Pesanan Terbaru</h5>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Lihat Semua</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No. Struk</th>
                            <th>Pelanggan</th>
                            <th>Tipe Layanan</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $order->order_number }}</td>
                            <td>{{ $order->user->name ?? 'Guest' }}</td>
                            <td>
                                @if($order->order_type == 'dine_in')
                                    <span class="badge bg-info text-dark"><i class="bi bi-shop me-1"></i> Dine-in</span>
                                @else
                                    <span class="badge bg-warning text-dark"><i class="bi bi-bicycle me-1"></i> Delivery</span>
                                @endif
                            </td>
                            <td class="fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td>
                                @if($order->status == 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($order->status == 'processing')
                                    <span class="badge bg-primary">Processing</span>
                                @elseif($order->status == 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @else
                                    <span class="badge bg-danger">Cancelled</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada transaksi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection