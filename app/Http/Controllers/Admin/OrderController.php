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
        $orders = Order::with(['user', 'items.menu'])->latest()->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
        ]);

        // Poin yang dipakai sudah dikembalikan saat batal, jadi status Batal tidak bisa dibuka lagi.
        if ($order->status === 'cancelled') {
            return back()->with('error', 'Pesanan '.$order->order_number.' sudah dibatalkan dan tidak bisa diubah.');
        }

        $order->setStatus($validated['status']);

        return back()->with('success', 'Status pesanan '.$order->order_number.' diperbarui.');
    }

    // QRIS statis tidak memberi kabar otomatis: kasir mengecek mutasi lalu menandai lunas.
    public function markPaid(Order $order)
    {
        if ($order->status === 'cancelled') {
            return back()->with('error', 'Pesanan '.$order->order_number.' sudah dibatalkan.');
        }

        $order->paid_at ??= now();
        $order->save();

        return back()->with('success', 'Pesanan '.$order->order_number.' lunas.');
    }
}
