@extends('layouts.customer')

@section('title', 'Pesanan Saya')

@section('content')
<section class="bagian-rapat">
    <div class="container" style="max-width: 860px;">
        <h1 class="judul mb-4">Pesanan Saya</h1>

        @forelse ($orders as $order)
            <article class="panel panel-tepi di-kertas mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <div class="fw-bold angka">{{ $order->order_number }}</div>
                        <div class="small teks-lembut">{{ $order->created_at->translatedFormat('d M Y, H.i') }}</div>
                    </div>
                    @include('components.status', ['status' => $order->status])
                </div>

                <ul class="list-unstyled mb-3">
                    @foreach ($order->items as $item)
                        <li class="d-flex justify-content-between gap-3 py-1">
                            <span><span class="fw-bold angka">{{ $item->quantity }}×</span> {{ $item->menu->name ?? 'Menu sudah dihapus' }}</span>
                            <span class="harga">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                    @if ($order->order_type === 'online')
                        <li class="d-flex justify-content-between gap-3 py-1 teks-lembut">
                            <span>Ongkos kirim</span>
                            <span class="harga">Rp {{ number_format(App\Models\Order::DELIVERY_FEE, 0, ',', '.') }}</span>
                        </li>
                    @endif
                </ul>

                <hr class="list-pemisah">
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
                    <div class="small">
                        @if ($order->order_type === 'dine_in')
                            <i class="bi bi-shop me-1" aria-hidden="true"></i> Makan di tempat · Meja <strong>{{ $order->table_number }}</strong>
                        @else
                            <i class="bi bi-bicycle me-1" aria-hidden="true"></i> Diantar ke {{ $order->delivery_address }}
                        @endif
                        @if ($order->notes)
                            <div class="teks-lembut mt-1">Catatan: {{ $order->notes }}</div>
                        @endif
                    </div>
                    <div class="text-end">
                        <div class="small teks-lembut">Total</div>
                        <div class="harga fs-5 fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                    </div>
                </div>
            </article>
        @empty
            <div class="panel panel-tepi di-kertas text-center py-5">
                <i class="bi bi-receipt fs-1 d-block mb-2" aria-hidden="true"></i>
                <p class="fw-bold mb-1">Belum ada pesanan.</p>
                <p class="teks-lembut mb-4">Pesanan yang kamu kirim akan muncul di sini beserta statusnya.</p>
                <a href="{{ route('menu.index') }}" class="tombol">Lihat Menu</a>
            </div>
        @endforelse
    </div>
</section>
@endsection
