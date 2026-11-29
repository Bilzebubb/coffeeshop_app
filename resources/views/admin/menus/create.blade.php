@extends('layouts.admin')

@section('title', 'Tambah Menu')

@section('content')
<div style="max-width: 900px;">
    <a href="{{ route('admin.menus.index') }}" class="fw-bold d-inline-block mb-2"><i class="bi bi-arrow-left" aria-hidden="true"></i> Daftar menu</a>
    <h1 class="judul mb-4">Tambah Menu</h1>

    @include('admin.menus._form', ['action' => route('admin.menus.store'), 'method' => 'POST'])
</div>
@endsection
