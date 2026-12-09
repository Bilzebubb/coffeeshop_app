{{-- Satu struk pesanan. Butuh: $order (dengan items.menu). --}}
@php $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.'); @endphp
<article class="panel panel-tepi di-kertas mb-3">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
        <div>
            <a href="{{ route('order.show', $order) }}" class="fw-bold angka text-reset">{{ $order->order_number }}</a>
            <div class="small teks-lembut">{{ $order->created_at->translatedFormat('d M Y, H.i') }}</div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @include('components.status', ['status' => $order->status])
            @if ($order->paid_at)
                <span class="status status-completed"><i class="bi bi-check2" aria-hidden="true"></i> Lunas</span>
            @elseif ($order->status !== 'cancelled')
                <span class="status status-pending">Belum bayar</span>
            @endif
        </div>
    </div>

    <ul class="list-unstyled mb-3">
        @foreach ($order->items as $item)
            <li class="d-flex justify-content-between gap-3 py-1">
                <span><span class="fw-bold angka">{{ $item->quantity }}×</span> {{ $item->menu->name ?? 'Menu sudah dihapus' }}</span>
                <span class="harga">{{ $rp($item->price * $item->quantity) }}</span>
            </li>
        @endforeach
        @if ($order->discount)
            <li class="d-flex justify-content-between gap-3 py-1 teks-lembut">
                <span>Potongan{{ $order->promo_code ? ' promo '.$order->promo_code : '' }}{{ $order->points_used ? ' · '.$order->points_used.' poin' : '' }}</span>
                <span class="harga">−{{ $rp($order->discount) }}</span>
            </li>
        @endif
    </ul>

    <hr class="list-pemisah">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div class="small">
            @if ($order->table_number)
                <i class="bi bi-geo-alt me-1" aria-hidden="true"></i> Meja <strong>{{ $order->table_number }}</strong>
            @else
                <i class="bi bi-bicycle me-1" aria-hidden="true"></i> Diantar ke {{ $order->delivery_address }}
            @endif
            @if ($order->notes)
                <div class="teks-lembut mt-1">Catatan: {{ $order->notes }}</div>
            @endif
            @if ($order->points_earned)
                <div class="fw-bold mt-1" style="color: var(--toska-tua);">+{{ $order->points_earned }} poin didapat</div>
            @endif
        </div>
        <div class="text-end">
            <div class="small teks-lembut">Total</div>
            <div class="harga fs-5 fw-bold">{{ $rp($order->total_price) }}</div>
        </div>
    </div>
</article>
