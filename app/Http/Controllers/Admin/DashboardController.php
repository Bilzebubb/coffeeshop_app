<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalRevenue' => Order::where('status', 'completed')->sum('total_price'),
            'totalOrders' => Order::count(),
            'activeOrders' => Order::whereIn('status', ['pending', 'processing'])->count(),
            'upcomingReservations' => Reservation::whereDate('tanggal', '>=', today())->count(),
            'recentOrders' => Order::with('user')->latest()->take(5)->get(),
        ]);
    }
}
