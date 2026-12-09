<?php

namespace App\Http\Controllers;

use App\Models\Menu;

// Keranjang di session('keranjang') = [menu_id => jumlah]. Harga dihitung ulang oleh App\Support\Checkout.
class CartController extends Controller
{
    public function add($id)
    {
        $menu = Menu::findOrFail($id);
        if (! $menu->is_available) {
            return back()->with('error', $menu->name.' sedang habis.');
        }
        $cart = session('keranjang', []);
        $cart[$menu->id] = ($cart[$menu->id] ?? 0) + 1;
        session(['keranjang' => $cart]);

        return back()->withFragment('menu-'.$menu->id)->with('success', $menu->name.' masuk keranjang.');
    }

    public function decrease($id)
    {
        $cart = session('keranjang', []);

        if (isset($cart[$id])) {
            $cart[$id]--;
            if ($cart[$id] < 1) {
                unset($cart[$id]);
            }
            session(['keranjang' => $cart]);
        }

        return back()->withFragment('menu-'.$id);
    }
}
