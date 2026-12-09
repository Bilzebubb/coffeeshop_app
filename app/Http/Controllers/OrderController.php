<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Support\Checkout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    // QR di tiap meja mengarah ke sini: nomor meja diingat, lalu pelanggan memilih menu.
    public function table(int $nomor)
    {
        abort_unless($nomor >= 1 && $nomor <= config('cafe.tables'), 404);
        session(['meja' => $nomor]);

        return redirect()->route('menu.index')->with('success', "Kamu di meja {$nomor}. Silakan pilih menu.");
    }

    public function form(Request $request)
    {
        // Tamu yang memilih masuk/daftar dari sini dikembalikan ke keranjang.
        if (Auth::guest()) {
            session(['url.intended' => route('order.form')]);
        }

        $checkout = new Checkout(session('keranjang', []), $request->user(), $request->query('promo'), $request->boolean('poin'));

        // Menu yang dihapus atau habis dibuang dari keranjang, agar pesanan tetap bisa dikirim.
        if ($checkout->missing) {
            session(['keranjang' => $checkout->lines->mapWithKeys(fn ($l) => [$l->menu->id => $l->qty])->all()]);
            session()->now('error', 'Ada menu yang sedang habis, sudah dikeluarkan dari keranjang.');
        }

        return view('order.form', compact('checkout'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_number' => 'required|integer|between:1,'.config('cafe.tables'),
            'notes' => 'nullable|string|max:500',
            'promo' => 'nullable|string|max:30',
            'poin' => 'boolean',
        ]);

        $cart = session('keranjang', []);
        if (empty($cart)) {
            return redirect()->route('menu.index')->with('error', 'Keranjangmu masih kosong.');
        }

        $order = DB::transaction(function () use ($request, $validated, $cart) {
            // Kunci baris member agar poin tidak terpakai dua kali oleh dua pesanan bersamaan.
            $user = $request->user() ? User::lockForUpdate()->find($request->user()->id) : null;
            $checkout = new Checkout($cart, $user, $validated['promo'] ?? null, $request->boolean('poin'));

            if ($checkout->missing) {
                throw ValidationException::withMessages(['keranjang' => 'Ada menu di keranjang yang sedang habis. Cek lagi keranjangmu.']);
            }
            if ($checkout->promoInvalid) {
                throw ValidationException::withMessages(['promo' => 'Kode promo tidak berlaku.']);
            }

            $order = Order::create([
                'user_id' => $user?->id,
                'order_number' => 'ORD-'.date('Ymd').'-'.strtoupper(Str::random(6)),
                'order_type' => 'dine_in',
                'table_number' => $validated['table_number'],
                'total_price' => $checkout->total,
                'promo_code' => $checkout->promo?->code,
                'discount' => $checkout->promoDiscount + $checkout->pointsDiscount,
                'points_used' => $checkout->pointsUsed,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($checkout->lines as $line) {
                $order->items()->create(['menu_id' => $line->menu->id, 'quantity' => $line->qty, 'price' => $line->price]);
            }

            $user?->decrement('points', $checkout->pointsUsed);

            return $order;
        });

        session()->forget('keranjang');
        if (! $order->user_id) {
            session()->push('pesanan_tamu', $order->id);
        }

        return redirect()->route('order.show', $order)->with('success', 'Pesanan terkirim ke dapur.');
    }

    // shortcut: siapa pun yang tahu nomor struk (acak 6 karakter) bisa melihat statusnya; cukup untuk demo, tambah token bila perlu privasi lebih.
    public function show(Order $order)
    {
        return view('order.show', ['order' => $order->load('items.menu')]);
    }

    public function index(Request $request)
    {
        $orders = Order::with('items.menu')
            ->when($request->user(),
                fn ($q, $user) => $q->where('user_id', $user->id),
                fn ($q) => $q->whereIn('id', session('pesanan_tamu', [])))
            ->latest()
            ->get();

        return view('order.index', compact('orders'));
    }
}
