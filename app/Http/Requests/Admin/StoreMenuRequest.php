<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreMenuRequest extends FormRequest
{
    // Ubah jadi true agar Admin diizinkan menambah data
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            // Validasi gambar: harus file gambar, maksimal 2MB
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', 
            'calories' => 'nullable|integer',
            'preparation_time' => 'nullable|integer',
        ];
    }
}