<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index()
    {
        // Ambil pesanan terbaru di atas, beserta data pelanggan (user) dan detail menunya (items)
        $orders = Order::with(['user', 'items.menu'])->latest()->get();

        return view('admin.orders.index', compact('orders'));
    }

    // Fungsi untuk mengubah status pesanan (Misal: dari Pending ke Processing)
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('success', 'Status pesanan '.$order->order_number.' berhasil diperbarui!');
    }
}
