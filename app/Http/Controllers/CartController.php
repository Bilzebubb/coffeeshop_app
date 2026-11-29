<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class CartController extends Controller
{
    public function add($id)
    {
        $menu = Menu::findOrFail($id);
        $cart = session('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'name' => $menu->name,
                'quantity' => 1,
                'price' => $menu->price,
                'image' => $menu->image,
            ];
        }

        session(['cart' => $cart]);

        return back()->withFragment('menu-'.$id)->with('success', $menu->name.' masuk keranjang.');
    }

    public function decrease($id)
    {
        $cart = session('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']--;
            if ($cart[$id]['quantity'] < 1) {
                unset($cart[$id]);
            }
            session(['cart' => $cart]);
        }

        return back()->withFragment('menu-'.$id);
    }

    public function remove($id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Menu dihapus dari keranjang.');
    }
}
