@extends('layouts.admin')

@section('title', 'Pesanan Masuk')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h2 class="mb-0">Pesanan Masuk</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="15%">No. Struk</th>
                            <th width="15%">Pelanggan</th>
                            <th width="20%">Detail Pesanan</th>
                            <th width="15%">Tipe Layanan</th>
                            <th width="15%">Total Harga</th>
                            <th width="20%" class="text-center">Aksi / Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td class="fw-bold text-primary">{{ $order->order_number }}
                                <br>
                                <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
                            </td>
                            <td>{{ $order->user->name ?? 'User Dihapus' }}</td>
                            <td>
                                <ul class="list-unstyled mb-0" style="font-size: 0.85rem;">
                                    @foreach($order->items as $item)
                                        <li>- {{ $item->quantity }}x {{ $item->menu->name ?? 'Menu Dihapus' }}</li>
                                    @endforeach
                                </ul>
                                @if($order->notes)
                                    <small class="text-danger fst-italic">Catatan: {{ $order->notes }}</small>
                                @endif
                            </td>
                            <td>
                                @if($order->order_type == 'dine_in')
                                    <span class="badge bg-info text-dark mb-1"><i class="bi bi-shop me-1"></i> Dine In</span>
                                    <br>
                                    <small class="fw-bold">Meja: {{ $order->table_number }}</small>
                                @else
                                    <span class="badge bg-warning text-dark mb-1"><i class="bi bi-bicycle me-1"></i> Delivery</span>
                                    <br>
                                    <small class="text-truncate d-inline-block" style="max-width: 150px;" title="{{ $order->delivery_address }}">
                                        {{ $order->delivery_address }}
                                    </small>
                                @endif
                            </td>
                            <td class="fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <form action="{{ route('admin.orders.update_status', $order->id) }}" method="POST" class="d-flex align-items-center justify-content-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm w-auto {{ 
                                        $order->status == 'pending' ? 'border-danger text-danger' : 
                                        ($order->status == 'processing' ? 'border-primary text-primary' : 
                                        ($order->status == 'completed' ? 'border-success text-success' : 'border-secondary')) 
                                    }}">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Proses (Chef)</option>
                                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Batal</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-dark"><i class="bi bi-check-lg"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-receipt fs-1 d-block mb-3"></i>
                                Belum ada pesanan masuk.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection