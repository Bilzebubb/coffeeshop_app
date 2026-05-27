<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'order_type', // 'dine_in' atau 'online'
        'table_number',
        'delivery_address',
        'total_price',
        'status',
        'notes',
    ];

    // Relasi: Satu order dimiliki oleh satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Satu order punya banyak item pesanan (kopi, roti, dll)
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}