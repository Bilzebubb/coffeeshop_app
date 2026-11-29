<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items.menu')
            ->latest()
            ->get();

        return view('order.index', compact('orders'));
    }

    public function form()
    {
        // Tamu boleh melihat keranjang; setelah login dikembalikan ke sini.
        if (Auth::guest()) {
            session(['url.intended' => route('order.form')]);
        }

        return view('order.form', ['deliveryFee' => Order::DELIVERY_FEE]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_type' => 'required|in:dine_in,online',
            'table_number' => 'required_if:order_type,dine_in|nullable|string|max:10',
            'delivery_address' => 'required_if:order_type,online|nullable|string|max:500',
            'notes' => 'nullable|string|max:500',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Keranjang belanja kosong!');
        }

        // Harga diambil ulang dari database, bukan dari session, agar selalu harga terbaru.
        $menus = Menu::whereIn('id', array_keys($cart))->get()->keyBy('id');
        if ($menus->count() !== count($cart)) {
            return back()->with('error', 'Ada menu di keranjang yang sudah tidak tersedia. Silakan cek kembali.');
        }

        $isOnline = $validated['order_type'] === 'online';
        $subtotal = collect($cart)->map(fn ($item, $id) => $menus[$id]->price * $item['quantity'])->sum();

        $order = DB::transaction(function () use ($validated, $cart, $menus, $isOnline, $subtotal) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-'.date('Ymd').'-'.strtoupper(Str::random(6)),
                'order_type' => $validated['order_type'],
                'table_number' => $isOnline ? null : $validated['table_number'],
                'delivery_address' => $isOnline ? $validated['delivery_address'] : null,
                'total_price' => $subtotal + ($isOnline ? Order::DELIVERY_FEE : 0),
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($cart as $id => $item) {
                $order->items()->create([
                    'menu_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $menus[$id]->price,
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('order.history')
            ->with('success', 'Pesanan berhasil dibuat! Nomor struk: '.$order->order_number);
    }
}
