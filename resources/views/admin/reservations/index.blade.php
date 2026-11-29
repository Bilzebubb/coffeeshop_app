@extends('layouts.admin')

@section('title', 'Reservasi')

@section('content')
<h1 class="judul mb-4">Reservasi</h1>

<div class="panel panel-tepi di-kertas p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="tabel">
            <thead>
                <tr><th>Tanggal & jam</th><th>Nama</th><th class="kanan">Orang</th><th>Kontak</th><th>Catatan</th></tr>
            </thead>
            <tbody>
                @forelse ($reservations as $r)
                    @php $lewat = $r->tanggal->lt(today()); @endphp
                    <tr @if ($lewat) style="opacity: .6;" @endif>
                        <td class="angka">
                            <div class="fw-bold">{{ $r->tanggal->translatedFormat('D, d M Y') }}</div>
                            <div>{{ substr($r->jam, 0, 5) }}</div>
                            @if ($r->tanggal->isToday())<span class="status status-pending mt-1">Hari ini</span>@endif
                        </td>
                        <td class="fw-bold">{{ $r->nama }}</td>
                        <td class="kanan angka fw-bold">{{ $r->jumlah_orang }}</td>
                        <td class="small">
                            @if ($r->telepon)<a href="tel:{{ $r->telepon }}">{{ $r->telepon }}</a><br>@endif
                            <a href="mailto:{{ $r->email }}">{{ $r->email }}</a>
                        </td>
                        <td class="small">{{ $r->catatan ?: '–' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-5 teks-lembut">Belum ada reservasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
