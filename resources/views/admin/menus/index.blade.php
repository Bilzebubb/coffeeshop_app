@extends('layouts.admin')

@section('title', 'Menu')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="judul mb-0">Menu</h1>
    <a href="{{ route('admin.menus.create') }}" class="tombol"><i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah Menu</a>
</div>

<div class="panel panel-tepi di-kertas p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="tabel">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th>Kategori</th>
                    <th class="kanan">Harga</th>
                    <th>Label</th>
                    <th class="kanan">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($menus as $menu)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if ($menu->image_url)
                                    <img src="{{ $menu->image_url }}" alt="" style="width: 56px; height: 56px; object-fit: cover; border-radius: 50%; border: 2px solid var(--tinta);">
                                @else
                                    <span class="d-grid di-toska rounded-circle" style="width: 56px; height: 56px; place-items: center;" aria-hidden="true"><i class="bi bi-cup-hot"></i></span>
                                @endif
                                <div>
                                    <div class="fw-bold">{{ $menu->name }}</div>
                                    <div class="small teks-lembut">{{ Str::limit($menu->description, 60) ?: '–' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ App\Models\Menu::CATEGORIES[$menu->category] ?? $menu->category }}</td>
                        <td class="kanan">
                            <div class="harga fw-bold">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                            @if ($menu->member_price !== null)
                                <div class="small" style="color: var(--toska-tua);">Member Rp {{ number_format($menu->member_price, 0, ',', '.') }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                @if ($menu->is_featured)<span class="label-menu">Andalan</span>@endif
                                @if ($menu->is_popular)<span class="label-menu label-populer">Favorit</span>@endif
                                @if ($menu->is_new)<span class="label-menu label-baru">Baru</span>@endif
                                @unless ($menu->is_available)<span class="status status-cancelled">Habis</span>@endunless
                            </div>
                        </td>
                        <td class="kanan">
                            <div class="d-inline-flex gap-2">
                                <form action="{{ route('admin.menus.available', $menu) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="tombol tombol-kecil {{ $menu->is_available ? 'tombol-garis' : 'tombol-toska' }}">{{ $menu->is_available ? 'Habis' : 'Tersedia' }}</button>
                                </form>
                                <a href="{{ route('admin.menus.edit', $menu) }}" class="tombol tombol-kecil tombol-garis">Ubah</a>
                                <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" class="m-0" onsubmit="return confirm('Hapus {{ addslashes($menu->name) }} dari menu?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="tombol tombol-kecil tombol-merah">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-5 teks-lembut">Belum ada menu. Tambahkan menu pertama.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
