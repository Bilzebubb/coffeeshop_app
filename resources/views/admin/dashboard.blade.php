@extends('layouts.admin')

@section('title', 'Dasbor')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <h1 class="judul mb-0">Dasbor</h1>
    <span class="teks-lembut">{{ now()->translatedFormat('l, d F Y') }}</span>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('admin.orders.index') }}" class="panel panel-tepi di-kuning d-block text-decoration-none h-100">
            <div class="fw-bold">Perlu diproses</div>
            <div class="angka-besar">{{ $activeOrders }}</div>
            <div class="small">pesanan menunggu atau sedang dibuat</div>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="panel panel-tepi di-kertas h-100">
            <div class="fw-bold">Pendapatan</div>
            <div class="angka-besar">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <div class="small teks-lembut">dari pesanan selesai</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="panel panel-tepi di-kertas h-100">
            <div class="fw-bold">Semua pesanan</div>
            <div class="angka-besar">{{ $totalOrders }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('admin.reservations.index') }}" class="panel panel-tepi di-kertas d-block text-decoration-none text-reset h-100">
            <div class="fw-bold">Reservasi mendatang</div>
            <div class="angka-besar">{{ $upcomingReservations }}</div>
            <div class="small teks-lembut">mulai hari ini</div>
        </a>
    </div>
</div>

<section class="panel panel-tepi di-kertas p-0 overflow-hidden" aria-labelledby="judul-terbaru">
    <div class="d-flex justify-content-between align-items-center gap-2 p-3 px-md-4">
        <h2 id="judul-terbaru" class="judul-kecil">Pesanan terbaru</h2>
        <a href="{{ route('admin.orders.index') }}" class="fw-bold">Lihat semua</a>
    </div>
    <div class="table-responsive">
        <table class="tabel">
            <thead>
                <tr><th>No. struk</th><th>Pelanggan</th><th>Cara pesan</th><th class="kanan">Total</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse ($recentOrders as $order)
                    <tr>
                        <td class="fw-bold angka">{{ $order->order_number }}</td>
                        <td>{{ $order->user->name ?? 'Akun dihapus' }}</td>
                        <td>{{ App\Models\Order::TYPE_LABELS[$order->order_type] }}</td>
                        <td class="kanan harga fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td>@include('components.status', ['status' => $order->status])</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4 teks-lembut">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
