@extends('layouts.admin')

@section('title', 'Pesanan')

@section('content')
<h1 class="judul mb-4">Pesanan</h1>

<div class="panel panel-tepi di-kertas p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="tabel">
            <thead>
                <tr>
                    <th>No. struk</th>
                    <th>Pelanggan</th>
                    <th>Isi pesanan</th>
                    <th>Meja</th>
                    <th class="kanan">Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>
                            <div class="fw-bold angka">{{ $order->order_number }}</div>
                            <div class="small teks-lembut">{{ $order->created_at->translatedFormat('d M, H.i') }}</div>
                        </td>
                        <td>{{ $order->user->name ?? 'Tamu' }}</td>
                        <td>
                            <ul class="list-unstyled mb-0 small">
                                @foreach ($order->items as $item)
                                    <li><span class="fw-bold angka">{{ $item->quantity }}×</span> {{ $item->menu->name ?? 'Menu dihapus' }}</li>
                                @endforeach
                            </ul>
                            @if ($order->notes)
                                <div class="small fw-bold mt-1" style="color: var(--merah-tua);">Catatan: {{ $order->notes }}</div>
                            @endif
                        </td>
                        <td class="small">
                            @if ($order->table_number)
                                <strong class="fs-5 angka">{{ $order->table_number }}</strong>
                            @else
                                <i class="bi bi-bicycle" aria-hidden="true"></i> Diantar<br>
                                <span class="teks-lembut">{{ $order->delivery_address }}</span>
                            @endif
                        </td>
                        <td class="kanan">
                            <div class="harga fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                            @if ($order->discount)
                                <div class="small teks-lembut">potongan Rp {{ number_format($order->discount, 0, ',', '.') }}{{ $order->promo_code ? ' · '.$order->promo_code : '' }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="mb-2 d-flex flex-wrap gap-2 align-items-center">
                                @include('components.status', ['status' => $order->status])
                                @if ($order->paid_at)
                                    <span class="status status-completed">Lunas</span>
                                @elseif ($order->status !== 'cancelled')
                                    <form action="{{ route('admin.orders.paid', $order) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="tombol tombol-kecil" aria-label="Tandai {{ $order->order_number }} lunas">Belum bayar · Tandai Lunas</button>
                                    </form>
                                @endif
                            </div>
                            @unless ($order->status === 'cancelled')
                            <form action="{{ route('admin.orders.update_status', $order) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                @method('PATCH')
                                <label for="status-{{ $order->id }}" class="visually-hidden">Ubah status {{ $order->order_number }}</label>
                                <select id="status-{{ $order->id }}" name="status" class="isian py-1" style="min-height: 40px; width: auto;">
                                    @foreach (App\Models\Order::STATUS_LABELS as $value => $label)
                                        <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="tombol tombol-kecil tombol-toska">Simpan</button>
                            </form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-5 teks-lembut">Belum ada pesanan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Pesanan baru muncul sendiri tiap 30 detik, kecuali admin sedang mengisi form.
    setInterval(() => { if (!document.activeElement.closest('form')) location.reload(); }, 30000);
</script>
@endpush
