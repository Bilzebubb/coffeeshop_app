<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    public const DELIVERY_FEE = 15000;

    public const STATUSES = ['pending', 'processing', 'completed', 'cancelled'];

    public const STATUS_LABELS = [
        'pending' => 'Menunggu',
        'processing' => 'Diproses',
        'completed' => 'Selesai',
        'cancelled' => 'Batal',
    ];

    public const TYPE_LABELS = [
        'dine_in' => 'Makan di tempat',
        'online' => 'Diantar',
    ];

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

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
