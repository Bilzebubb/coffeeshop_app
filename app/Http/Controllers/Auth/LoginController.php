<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    // Admin langsung ke dashboard, pelanggan ke halaman menu.
    protected function redirectTo(): string
    {
        return Auth::user()->is_admin ? route('admin.dashboard') : route('menu.index');
    }
}
