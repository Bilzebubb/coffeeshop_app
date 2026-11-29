<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        Contact::create($request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'pesan' => 'required|string|max:2000',
        ]));

        return redirect()->route('contact')->with('success', 'Pesan terkirim. Terima kasih, kami akan membalas lewat email.');
    }
}
