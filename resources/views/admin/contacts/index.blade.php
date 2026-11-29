@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
<h1 class="judul mb-4">Pesan Masuk</h1>

@forelse ($contacts as $c)
    <article class="panel panel-tepi di-kertas mb-3" style="max-width: 860px;">
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
            <div>
                <span class="fw-bold">{{ $c->nama }}</span>
                <a href="mailto:{{ $c->email }}" class="ms-2 small">{{ $c->email }}</a>
            </div>
            <span class="small teks-lembut angka">{{ $c->created_at->translatedFormat('d M Y, H.i') }}</span>
        </div>
        <p class="mb-0 lebar-baca" style="white-space: pre-line;">{{ $c->pesan }}</p>
    </article>
@empty
    <div class="panel panel-tepi di-kertas text-center py-5 teks-lembut" style="max-width: 860px;">Belum ada pesan.</div>
@endforelse
@endsection
