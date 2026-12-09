<?php

namespace App\Models;

use App\Support\Checkout;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    use HasFactory;

    public const STATUSES = ['pending', 'processing', 'completed', 'cancelled'];

    public const STATUS_LABELS = [
        'pending' => 'Menunggu',
        'processing' => 'Diproses',
        'completed' => 'Selesai',
        'cancelled' => 'Batal',
    ];

    protected $fillable = [
        'user_id',
        'order_number',
        'order_type', // selalu 'dine_in'; 'online' hanya ada di data lama
        'table_number',
        'delivery_address',
        'total_price',
        'promo_code',
        'discount',
        'points_used',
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

    protected $casts = ['paid_at' => 'datetime'];

    public function getRouteKeyName(): string
    {
        return 'order_number';
    }

    public function isActive(): bool
    {
        return in_array($this->status, ['pending', 'processing']);
    }

    /**
     * Ubah status sambil menjaga poin member tetap benar:
     * masuk Selesai = poin bertambah, keluar dari Selesai = poin itu ditarik,
     * Batal = poin yang dipakai dikembalikan. Batal bersifat final (dicek di controller).
     */
    public function setStatus(string $status): void
    {
        DB::transaction(function () use ($status) {
            $user = $this->user_id ? User::lockForUpdate()->find($this->user_id) : null;

            if ($user && $this->status !== 'completed' && $status === 'completed') {
                $this->points_earned = Checkout::pointsFor($this->total_price);
                $user->increment('points', $this->points_earned);
            } elseif ($user && $this->status === 'completed' && $status !== 'completed') {
                $user->decrement('points', min($this->points_earned, $user->points));
                $this->points_earned = 0;
            }

            if ($user && $status === 'cancelled') {
                $user->increment('points', $this->points_used);
            }

            $this->status = $status;
            $this->save();
        });
    }
}
