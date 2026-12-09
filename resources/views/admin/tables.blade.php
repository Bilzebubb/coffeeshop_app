@extends('layouts.admin')

@section('title', 'QR Meja')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-2 d-print-none">
    <h1 class="judul mb-0">QR Meja</h1>
    <button type="button" class="tombol tombol-toska" onclick="window.print()"><i class="bi bi-printer" aria-hidden="true"></i> Cetak</button>
</div>
<p class="teks-lembut mb-4 d-print-none">Tempel di tiap meja. Pelanggan yang scan langsung masuk ke menu dengan nomor meja terisi. Jumlah meja diatur di <code>config/cafe.php</code>.</p>

<div class="row g-3">
    @foreach (range(1, config('cafe.tables')) as $n)
        <div class="col-6 col-md-4 col-xl-3">
            <figure class="panel panel-tepi di-kertas text-center m-0 h-100" style="break-inside: avoid;">
                <div class="plang mb-2" style="font-size: 1.6rem;">Meja {{ $n }}</div>
                <div class="qr-meja mx-auto" data-url="{{ route('table.scan', $n) }}" role="img" aria-label="QR meja {{ $n }}"></div>
                <figcaption class="small teks-lembut mt-2 text-break">{{ route('table.scan', $n) }}</figcaption>
            </figure>
        </div>
    @endforeach
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
<script>
    // QR dibuat di browser; tidak ada data yang dikirim ke layanan luar.
    document.querySelectorAll('.qr-meja').forEach(el => {
        const qr = qrcode(0, 'M');
        qr.addData(el.dataset.url);
        qr.make();
        el.innerHTML = qr.createSvgTag({ cellSize: 5, margin: 2, scalable: true });
        el.firstElementChild.style.width = '100%';
        el.firstElementChild.style.maxWidth = '200px';
    });
</script>
@endpush
