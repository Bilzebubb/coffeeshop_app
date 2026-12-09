<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class MenuController extends Controller
{
    public function home()
    {
        $featured = Menu::where('is_available', true)->orderByDesc('is_featured')->orderByDesc('is_popular')->orderByDesc('rating')->take(4)->get();

        return view('home', compact('featured'));
    }

    public function index()
    {
        $menus = Menu::orderBy('name')->get()->groupBy('category');

        return view('menu.index', compact('menus'));
    }
}
