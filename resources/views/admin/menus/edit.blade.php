@extends('layouts.admin')

@section('title', 'Ubah Menu')

@section('content')
<div style="max-width: 900px;">
    <a href="{{ route('admin.menus.index') }}" class="fw-bold d-inline-block mb-2"><i class="bi bi-arrow-left" aria-hidden="true"></i> Daftar menu</a>
    <h1 class="judul mb-4">Ubah Menu</h1>

    @include('admin.menus._form', ['action' => route('admin.menus.update', $menu), 'method' => 'PUT'])
</div>
@endsection
