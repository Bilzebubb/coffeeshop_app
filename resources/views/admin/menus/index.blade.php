@extends('layouts.admin')

@section('title', 'Kelola Menu')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h2 class="mb-0">Daftar Menu</h2>
        <a href="{{ route('admin.menus.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Menu Baru
        </a>
    </div>

    @if (session('success'))
        <div class="aler alert-success alert-dismissible fade show" role="alert">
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
                            <th width="5%" class="text-center">No</th>
                            <th width="10%">Foto</th>
                            <th width="20%">Nama Menu</th>
                            <th width="15%">Kategori</th>
                            <th width="15%">Harga</th>
                            <th width="20%">Deskripsi Singkat</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($menus as $index => $menu)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>
                                @if ($menu->image)
                                    <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary text-white d-flex align-items-center justfy-content-center rounded" style="width: 60px; height: 60px;">
                                        <i class="bi bi-image text-muted fs-4"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="fw-bold">{{ $menu->name }}</td>
                            <td>
                                <span class="badge {{ $menu->category == 'coffee' ? 'bg-brown' : ($menu->category == 'tea' ? 'bg-success' : 'bg-warning text-dark') }}">
                                    {{ ucfirst($menu->category) }}
                                </span>
                            </td>
                            <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                            <td class="text-truncate" style="max-width: 150px">
                                {{ $menu->description ?? '-' }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.menus.edit', $menu->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Belum ada data menu. Silahkan tambah menu baru.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-brown {
        background-color: #5C3D2E !important;
    }
</style>
@endsection