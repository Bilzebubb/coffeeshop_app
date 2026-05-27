<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers; // 1. PASTIKAN IMPORT INI ADA

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | Controller ini menangani otentikasi pengguna ke aplikasi dan
    | mengarahkan mereka ke halaman beranda. Driver/trait bawaan
    | digunakan untuk menyediakan fungsi ini tanpa perlu mengetik manual.
    |
    */

    use AuthenticatesUsers; // 2. PASTIKAN BARIS INI ADA DI DALAM CLASS

    /**
     * Tempat mengarahkan pengguna setelah login berhasil.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Membuat instance controller baru.
     *
     * @return void
     */
    public function __construct()
    {
        // Hanya pengunjung yang belum login yang bisa mengakses halaman ini
        $this->middleware('guest')->except('logout');
    }
}