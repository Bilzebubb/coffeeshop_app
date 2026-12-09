<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/menu';

    public function __construct()
    {
        $this->middleware('guest');
    }

    // Kembali ke halaman sebelumnya (misalnya keranjang) setelah daftar.
    protected function registered($request, $user)
    {
        return redirect()->intended($this->redirectPath())
            ->with('success', 'Selamat datang! Kamu dapat '.$user->points.' poin hadiah.');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ]);
    }

    protected function create(array $data)
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => $data['password'], // di-hash otomatis oleh cast 'hashed' di model User
        ]);

        // points sengaja tidak fillable, supaya tidak bisa diisi dari input.
        $user->forceFill(['points' => config('cafe.points.signup_bonus')])->save();

        return $user;
    }
}
