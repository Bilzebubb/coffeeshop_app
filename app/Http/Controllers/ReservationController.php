<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function create()
    {
        return view('reservation');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'telepon' => 'required|string|max:20',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam' => 'required|date_format:H:i|after_or_equal:07:00|before_or_equal:21:00',
            'jumlah_orang' => 'required|integer|min:1|max:20',
            'catatan' => 'nullable|string|max:500',
        ]);

        Reservation::create($data);

        return redirect()->route('reservation')
            ->with('success', 'Reservasi untuk '.$data['jumlah_orang'].' orang tercatat. Kami akan menghubungi '.$data['telepon'].' untuk konfirmasi.');
    }
}
