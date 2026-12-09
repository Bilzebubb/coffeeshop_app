<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    public const CATEGORIES = ['coffee' => 'Kopi', 'tea' => 'Teh'];

    protected $fillable = [
        'name',
        'description',
        'price',
        'member_price',
        'is_available',
        'category',
        'image',
        'is_featured',
        'is_popular',
        'is_new',
        'rating',
        'review_count',
        'calories',
        'preparation_time',
        'ingredients',
        'customizations',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_popular' => 'boolean',
        'is_new' => 'boolean',
        'price' => 'integer',
        'member_price' => 'integer',
        'is_available' => 'boolean',
        'rating' => 'decimal:1',
        'ingredients' => 'array',
        'customizations' => 'array',
    ];

    // Gambar bisa berupa URL (dari seeder) atau path upload di disk public.
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            ! $this->image => null,
            str_starts_with($this->image, 'http') => $this->image,
            default => asset('storage/'.$this->image),
        });
    }

    // Member yang login membayar harga member bila ada; tamu selalu harga normal.
    public function priceFor(?User $user): int
    {
        return $user && $this->member_price !== null ? $this->member_price : $this->price;
    }
}
