{{-- Harga menu: member melihat harga member, tamu melihat harga normal plus tawaran harga member. --}}
@php $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.'); @endphp
<span class="d-inline-flex flex-column lh-sm">
    @if ($item->member_price === null)
        <span class="harga">{{ $rp($item->price) }}</span>
    @elseif (auth()->check())
        <span class="harga">{{ $rp($item->member_price) }}</span>
        <span class="small teks-lembut"><s>{{ $rp($item->price) }}</s> harga member</span>
    @else
        <span class="harga">{{ $rp($item->price) }}</span>
        <span class="small fw-bold" style="color: var(--toska-tua);">Member {{ $rp($item->member_price) }}</span>
    @endif
</span>
