<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMenuRequest;
use App\Models\Menu;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::latest()->get();

        return view('admin.menus.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.menus.create', ['menu' => new Menu]);
    }

    public function store(StoreMenuRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        Menu::create($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menus.edit', compact('menu'));
    }

    public function update(StoreMenuRequest $request, Menu $menu)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $this->deleteImage($menu);
            $data['image'] = $request->file('image')->store('menus', 'public');
        } else {
            unset($data['image']);
        }

        $menu->update($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil diperbarui!');
    }

    public function toggleAvailable(Menu $menu)
    {
        $menu->update(['is_available' => ! $menu->is_available]);

        return back()->with('success', $menu->name.($menu->is_available ? ' tersedia lagi.' : ' ditandai habis.'));
    }

    public function destroy(Menu $menu)
    {
        $this->deleteImage($menu);
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil dihapus!');
    }

    // Gambar seeder berupa URL eksternal, jadi hanya file upload yang dihapus dari storage.
    private function deleteImage(Menu $menu): void
    {
        if ($menu->image && ! str_starts_with($menu->image, 'http')) {
            Storage::disk('public')->delete($menu->image);
        }
    }
}
