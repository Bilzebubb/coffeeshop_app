<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoffeeShopTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_public_pages_render(): void
    {
        foreach (['/', '/menu', '/reservasi', '/kontak', '/order/form', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
        foreach (['/home', '/about', '/contact', '/reservation'] as $old) {
            $this->get($old)->assertRedirect();
        }

        $this->get('/')->assertSee('Menu Andalan')->assertSee('Caramel Latte');
        $this->get('/menu')->assertSee('Artisan Cold Brew')->assertSee('Earl Grey Tea');
    }

    public function test_register_and_login_with_email(): void
    {
        $this->post('/register', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'phone' => '0812345',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'terms' => 'on',
        ])->assertRedirect('/menu');

        $this->assertAuthenticated();
        $this->post('/logout');

        $this->post('/login', ['email' => 'budi@example.com', 'password' => 'rahasia123'])
            ->assertRedirect(route('menu.index'));
        $this->post('/logout');

        $this->post('/login', ['email' => 'admin@cafeinholic.test', 'password' => 'admin123'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_area_is_only_for_admins(): void
    {
        $customer = User::where('is_admin', false)->first();
        $admin = User::where('is_admin', true)->first();

        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->actingAs($customer)->get('/admin/dashboard')->assertForbidden();

        foreach (['/admin/dashboard', '/admin/menus', '/admin/menus/create', '/admin/orders', '/admin/reservations', '/admin/contacts'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_checkout_uses_database_prices_and_clears_cart(): void
    {
        $customer = User::where('is_admin', false)->first();
        $menu = Menu::first();

        $this->actingAs($customer)->post(route('cart.add', $menu->id));
        $this->post(route('cart.add', $menu->id));
        $this->post(route('cart.add', $menu->id));
        $this->post(route('cart.decrease', $menu->id));
        $this->assertSame(2, session("cart.{$menu->id}.quantity"));
        $this->get('/order/form')->assertOk()->assertSee($menu->name);

        $menu->update(['price' => 10000]); // harga berubah setelah masuk keranjang

        $this->post('/order/store', ['order_type' => 'online', 'delivery_address' => 'Jl. Kopi 1'])
            ->assertRedirect(route('order.history'));

        $order = Order::with('items')->sole();
        $this->assertSame(2 * 10000 + Order::DELIVERY_FEE, $order->total_price);
        $this->assertSame(10000, $order->items->first()->price);
        $this->assertNull($order->table_number);
        $this->assertEmpty(session('cart'));

        $this->get('/orders')->assertOk()->assertSee($order->order_number);

        $this->post('/order/store', ['order_type' => 'dine_in', 'table_number' => '5'])
            ->assertSessionHas('error');
    }

    public function test_admin_can_manage_menus(): void
    {
        $admin = User::where('is_admin', true)->first();
        $this->actingAs($admin);

        $this->post('/admin/menus', ['name' => 'Kopi Susu', 'category' => 'coffee', 'price' => 20000, 'is_new' => '1'])
            ->assertRedirect(route('admin.menus.index'));
        $menu = Menu::where('name', 'Kopi Susu')->sole();
        $this->assertTrue($menu->is_new);

        $this->get(route('admin.menus.edit', $menu))->assertOk()->assertSee('Kopi Susu');

        $this->put(route('admin.menus.update', $menu), ['name' => 'Kopi Susu Aren', 'category' => 'coffee', 'price' => 22000])
            ->assertRedirect(route('admin.menus.index'));
        $this->assertSame(22000, $menu->fresh()->price);
        $this->assertFalse($menu->fresh()->is_new);

        $this->delete(route('admin.menus.destroy', $menu))->assertRedirect(route('admin.menus.index'));
        $this->assertModelMissing($menu);
    }

    public function test_reservation_and_contact_are_saved(): void
    {
        $this->post('/reservasi', [
            'nama' => 'Sari', 'email' => 'sari@example.com', 'telepon' => '0812',
            'tanggal' => now()->addDay()->toDateString(), 'jam' => '19:00', 'jumlah_orang' => 4,
        ])->assertRedirect(route('reservation'))->assertSessionHas('success');

        $this->post('/reservasi', [
            'nama' => 'Sari', 'email' => 'sari@example.com', 'telepon' => '0812',
            'tanggal' => now()->subDay()->toDateString(), 'jam' => '23:00', 'jumlah_orang' => 4,
        ])->assertSessionHasErrors(['tanggal', 'jam']);
        $this->assertSame('Tanggal reservasi tidak boleh sebelum hari ini.', session('errors')->first('tanggal'));

        $this->post('/kontak', ['nama' => 'Sari', 'email' => 'sari@example.com', 'pesan' => 'Halo'])
            ->assertRedirect(route('contact'));

        $admin = User::where('is_admin', true)->first();
        $this->actingAs($admin)->get('/admin/reservations')->assertSee('Sari');
        $this->get('/admin/contacts')->assertSee('Halo');
    }
}
