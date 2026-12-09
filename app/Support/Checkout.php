<?php

namespace App\Support;

use App\Models\Menu;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Satu-satunya tempat menghitung harga keranjang: dipakai halaman checkout (pratinjau)
 * dan saat pesanan disimpan, jadi angka yang dilihat pelanggan = angka yang tersimpan.
 * Harga selalu dibaca dari database, bukan dari session.
 */
class Checkout
{
    public Collection $lines;

    public int $subtotal = 0;

    public ?Promo $promo = null;

    public bool $promoInvalid = false;

    public int $promoDiscount = 0;

    public int $pointsUsed = 0;

    public int $pointsDiscount = 0;

    public int $total = 0;

    /** Ada menu di keranjang yang sudah dihapus admin atau sedang habis. */
    public bool $missing = false;

    /** @param array<int,int> $cart menu_id => jumlah */
    public function __construct(array $cart, public ?User $user = null, ?string $promoCode = null, bool $usePoints = false)
    {
        $menus = Menu::where('is_available', true)->whereIn('id', array_keys($cart))->get()->keyBy('id');
        $this->missing = $menus->count() !== count($cart);

        $this->lines = $menus->map(function (Menu $menu) use ($cart) {
            $price = $menu->priceFor($this->user);

            return (object) ['menu' => $menu, 'qty' => $cart[$menu->id], 'price' => $price, 'total' => $price * $cart[$menu->id]];
        })->values();
        $this->subtotal = $this->lines->sum('total');

        // Promo dan poin hanya untuk member.
        if ($user && filled($promoCode)) {
            $this->promo = Promo::findActive($promoCode);
            $this->promoInvalid = ! $this->promo;
            $this->promoDiscount = $this->promo ? intdiv($this->subtotal * $this->promo->percent, 100) : 0;
        }

        if ($user && $usePoints) {
            $value = config('cafe.points.value');
            $this->pointsUsed = min($user->points, intdiv($this->subtotal - $this->promoDiscount, $value));
            $this->pointsDiscount = $this->pointsUsed * $value;
        }

        $this->total = $this->subtotal - $this->promoDiscount - $this->pointsDiscount;
    }

    public static function pointsFor(int $total): int
    {
        return intdiv($total, config('cafe.points.earn_per'));
    }
}
