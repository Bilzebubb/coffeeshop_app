<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Menu;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung Total Pendapatan (Hanya dari pesanan yang 'completed')
        $totalRevenue = Order::where('status', 'completed')->sum('total_price');
        
        // Menghitung jumlah pesanan
        $totalOrders = Order::count();
        
        // Menghitung pesanan yang butuh tindakan (pending/processing)
        $activeOrders = Order::whereIn('status', ['pending', 'processing'])->count();
        
        // Menghitung total menu yang tersedia
        $totalMenus = Menu::count();

        // Mengambil 5 pesanan terbaru untuk ditampilkan di tabel ringkasan
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalRevenue', 
            'totalOrders', 
            'activeOrders', 
            'totalMenus', 
            'recentOrders'
        ));
    }
}