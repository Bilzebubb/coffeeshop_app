<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::orderByDesc('tanggal')->orderBy('jam')->get();

        return view('admin.reservations.index', compact('reservations'));
    }
}
