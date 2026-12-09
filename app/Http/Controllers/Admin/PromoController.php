<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index()
    {
        return view('admin.promos.index', ['promos' => Promo::latest()->get()]);
    }

    public function store(Request $request)
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);
        $data = $request->validate([
            'code' => 'required|alpha_num|max:30|unique:promos,code',
            'percent' => 'required|integer|between:1,100',
        ]);

        Promo::create($data);

        return back()->with('success', 'Kode promo '.$data['code'].' dibuat.');
    }

    // Satu-satunya perubahan yang dibutuhkan: aktifkan / nonaktifkan.
    public function update(Promo $promo)
    {
        $promo->update(['is_active' => ! $promo->is_active]);

        return back()->with('success', 'Kode '.$promo->code.' '.($promo->is_active ? 'diaktifkan.' : 'dinonaktifkan.'));
    }

    public function destroy(Promo $promo)
    {
        $promo->delete();

        return back()->with('success', 'Kode '.$promo->code.' dihapus.');
    }
}
