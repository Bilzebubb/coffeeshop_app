@php $qty = session("keranjang.{$item->id}", 0); @endphp
<div class="col-sm-6 col-lg-4">
    <article class="kartu-menu" id="menu-{{ $item->id }}">
        @if ($item->image_url)
            <img src="{{ $item->image_url }}" class="foto" alt="{{ $item->name }}" loading="lazy">
        @else
            <div class="foto foto-kosong" aria-hidden="true"><i class="bi bi-cup-hot"></i></div>
        @endif

        <div class="isi">
            @if ($item->is_popular || $item->is_new)
                <div class="d-flex gap-2">
                    @if ($item->is_popular)<span class="label-menu label-populer">Favorit</span>@endif
                    @if ($item->is_new)<span class="label-menu label-baru">Baru</span>@endif
                </div>
            @endif
            <h3 class="nama">{{ $item->name }}</h3>
            <p class="desk">{{ Str::limit($item->description, 90) }}</p>

            <div class="kaki">
                @include('components.harga')
                @if (! $item->is_available)
                    <span class="status status-cancelled">Habis</span>
                @elseif ($qty > 0)
                    <div class="d-flex align-items-center gap-2" aria-label="Jumlah {{ $item->name }} di keranjang">
                        <form action="{{ route('cart.decrease', $item->id) }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="tombol tombol-ikon tombol-garis" aria-label="Kurangi {{ $item->name }}"><i class="bi bi-dash-lg" aria-hidden="true"></i></button>
                        </form>
                        <span class="fw-bold angka" style="min-width: 1.5rem; text-align: center;">{{ $qty }}</span>
                        <form action="{{ route('cart.add', $item->id) }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="tombol tombol-ikon" aria-label="Tambah {{ $item->name }}"><i class="bi bi-plus-lg" aria-hidden="true"></i></button>
                        </form>
                    </div>
                @else
                    <form action="{{ route('cart.add', $item->id) }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="tombol tombol-kecil"><i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah</button>
                    </form>
                @endif
            </div>
        </div>
    </article>
</div>
