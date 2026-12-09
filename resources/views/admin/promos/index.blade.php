@extends('layouts.admin')

@section('title', 'Promo')

@section('content')
<h1 class="judul mb-2">Kode Promo</h1>
<p class="teks-lembut mb-4">Hanya member yang bisa memakai kode promo. Potongan dihitung dari subtotal.</p>

<form action="{{ route('admin.promos.store') }}" method="POST" class="panel panel-tepi di-kertas mb-4" style="max-width: 860px;">
    @csrf
    <div class="row g-3 align-items-end">
        <div class="col-sm-5">
            <label for="code" class="label">Kode *</label>
            <input type="text" id="code" name="code" value="{{ old('code') }}" maxlength="30" required
                   class="isian text-uppercase @error('code') is-invalid @enderror" placeholder="Contoh: NGOPIPAGI">
            @error('code') <div class="pesan-salah">{{ $message }}</div> @enderror
        </div>
        <div class="col-sm-4">
            <label for="percent" class="label">Potongan (%) *</label>
            <input type="number" id="percent" name="percent" value="{{ old('percent', 10) }}" min="1" max="100" required
                   class="isian @error('percent') is-invalid @enderror">
            @error('percent') <div class="pesan-salah">{{ $message }}</div> @enderror
        </div>
        <div class="col-sm-3">
            <button type="submit" class="tombol tombol-toska w-100"><i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah</button>
        </div>
    </div>
</form>

<div class="panel panel-tepi di-kertas p-0 overflow-hidden" style="max-width: 860px;">
    <div class="table-responsive">
        <table class="tabel">
            <thead>
                <tr><th>Kode</th><th class="kanan">Potongan</th><th>Status</th><th class="kanan">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($promos as $promo)
                    <tr>
                        <td class="fw-bold angka">{{ $promo->code }}</td>
                        <td class="kanan angka">{{ $promo->percent }}%</td>
                        <td>
                            <span class="status {{ $promo->is_active ? 'status-completed' : 'status-cancelled' }}">{{ $promo->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </td>
                        <td class="kanan">
                            <div class="d-inline-flex gap-2">
                                <form action="{{ route('admin.promos.update', $promo) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="tombol tombol-kecil tombol-garis">{{ $promo->is_active ? 'Matikan' : 'Aktifkan' }}</button>
                                </form>
                                <form action="{{ route('admin.promos.destroy', $promo) }}" method="POST" class="m-0" onsubmit="return confirm('Hapus kode {{ $promo->code }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="tombol tombol-kecil tombol-merah tombol-ikon" aria-label="Hapus {{ $promo->code }}"><i class="bi bi-trash" aria-hidden="true"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-5 teks-lembut">Belum ada kode promo.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
