<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'menu_id',
        'quantity',
        'price',
    ];

    // Relasi: Item ini milik order yang mana
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi: Item ini merujuk ke menu yang mana
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
