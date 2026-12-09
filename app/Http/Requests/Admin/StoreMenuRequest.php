<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreMenuRequest extends FormRequest
{
    // Akses admin sudah dicek oleh middleware isAdmin di route.
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'category' => 'required|in:coffee,tea',
            'price' => 'required|integer|min:0',
            'member_price' => 'nullable|integer|min:0|lt:price',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'calories' => 'nullable|integer|min:0',
            'preparation_time' => 'nullable|integer|min:0',
            'is_featured' => 'boolean',
            'is_popular' => 'boolean',
            'is_new' => 'boolean',
        ];
    }

    // Checkbox yang tidak dicentang tidak terkirim, jadi isi false.
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_featured' => $this->boolean('is_featured'),
            'is_popular' => $this->boolean('is_popular'),
            'is_new' => $this->boolean('is_new'),
        ]);
    }
}
