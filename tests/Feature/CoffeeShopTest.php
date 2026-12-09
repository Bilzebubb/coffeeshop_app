<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoffeeShopTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_public_pages_render(): void
    {
        foreach (['/', '/menu', '/kontak', '/order/form', '/pesanan', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
        foreach (['/home', '/about', '/contact', '/orders'] as $old) {
            $this->get($old)->assertRedirect();
        }
        $this->get('/reservasi')->assertNotFound();

        $this->get('/')->assertSee('Menu Andalan')->assertSee('Cara pesan');
        $this->get('/menu')->assertSee('Artisan Cold Brew')->assertSee('Member Rp 50.000');
    }

    public function test_register_gives_signup_points_and_login_uses_email(): void
    {
        $this->post('/register', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'phone' => '0812345',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'terms' => 'on',
        ])->assertRedirect('/menu');

        $this->assertSame(config('cafe.points.signup_bonus'), User::where('email', 'budi@example.com')->value('points'));
        $this->post('/logout');

        $this->post('/login', ['email' => 'budi@example.com', 'password' => 'rahasia123'])
            ->assertRedirect(route('menu.index'));
        $this->post('/logout');

        $this->post('/login', ['email' => 'admin@cafeinholic.test', 'password' => 'admin123'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_guest_orders_from_table_qr_without_login(): void
    {
        $menu = Menu::where('name', 'Artisan Cold Brew')->sole();

        $this->get('/meja/99')->assertNotFound();
        $this->get('/meja/5')->assertRedirect(route('menu.index'));
        $this->assertSame(5, session('meja'));
        $this->get('/menu')->assertSee('Kamu di Meja 5');

        $this->post(route('cart.add', $menu->id));
        $this->post(route('cart.add', $menu->id));
        $this->post(route('cart.add', $menu->id));
        $this->post(route('cart.decrease', $menu->id));
        $this->assertSame(2, session("keranjang.{$menu->id}"));
        $this->get('/order/form')->assertOk()->assertSee($menu->name)->assertSee('value="5"', false);

        $menu->update(['price' => 40000]); // harga berubah setelah masuk keranjang

        // Tamu tidak dapat harga member maupun promo.
        $response = $this->post('/order/store', ['table_number' => 5, 'promo' => 'NGOPIPAGI']);
        $order = Order::with('items')->sole();
        $response->assertRedirect(route('order.show', $order));

        $this->assertNull($order->user_id);
        $this->assertSame(80000, $order->total_price);
        $this->assertSame(0, $order->discount);
        $this->assertEmpty(session('keranjang'));

        $this->get(route('order.show', $order))->assertOk()->assertSee($order->order_number)->assertSee('http-equiv="refresh"', false);
        $this->get('/pesanan')->assertSee($order->order_number);

        $this->post('/order/store', ['table_number' => 5])->assertSessionHas('error');
        $this->post(route('cart.add', $menu->id));
        $this->post('/order/store', ['table_number' => 99])->assertSessionHasErrors('table_number');
    }

    public function test_member_gets_member_price_promo_and_points(): void
    {
        $member = User::where('is_admin', false)->first();
        $member->forceFill(['points' => 30])->save();
        $menu = Menu::where('name', 'Artisan Cold Brew')->sole(); // harga 55.000, member 50.000

        $this->actingAs($member)->post(route('cart.add', $menu->id));
        $this->post(route('cart.add', $menu->id));

        $this->get('/order/form?promo=SALAH')->assertSee('Kode promo tidak berlaku.');
        $this->post('/order/store', ['table_number' => 3, 'promo' => 'SALAH'])->assertSessionHasErrors('promo');

        $this->post('/order/store', ['table_number' => 3, 'promo' => 'ngopipagi', 'poin' => 1]);

        // 2 × 50.000 = 100.000; promo 10% = 10.000; 30 poin = 3.000.
        $order = Order::sole();
        $this->assertSame(87000, $order->total_price);
        $this->assertSame(13000, $order->discount);
        $this->assertSame('NGOPIPAGI', $order->promo_code);
        $this->assertSame(30, $order->points_used);
        $this->assertSame(0, $member->fresh()->points);

        $order->setStatus('completed');
        $this->assertSame(8, $order->points_earned);
        $this->assertSame(8, $member->fresh()->points);

        // Batal setelah selesai: poin hasil ditarik, poin terpakai dikembalikan.
        $order->setStatus('cancelled');
        $this->assertSame(30, $member->fresh()->points);
    }

    public function test_cancelled_order_is_final(): void
    {
        $admin = User::where('is_admin', true)->first();
        $member = User::where('is_admin', false)->first();
        $member->forceFill(['points' => 10])->save();
        $order = Order::create([
            'user_id' => $member->id, 'order_number' => 'ORD-TEST', 'order_type' => 'dine_in', 'table_number' => 1,
            'total_price' => 20000, 'points_used' => 10, 'status' => 'pending',
        ]);
        $member->forceFill(['points' => 0])->save();

        $this->actingAs($admin)->patch(route('admin.orders.update_status', $order), ['status' => 'cancelled']);
        $this->assertSame(10, $member->fresh()->points);

        $this->patch(route('admin.orders.update_status', $order), ['status' => 'completed'])->assertSessionHas('error');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(10, $member->fresh()->points);
    }

    public function test_qris_payment_is_marked_paid_by_admin(): void
    {
        $admin = User::where('is_admin', true)->first();
        $menu = Menu::first();

        $this->post(route('cart.add', $menu->id));
        $this->post('/order/store', ['table_number' => 2]);
        $order = Order::sole();

        $this->get(route('order.show', $order))->assertSee('Bayar pakai QRIS')->assertSee('Belum bayar');

        $this->actingAs($admin)->patch(route('admin.orders.paid', $order))->assertSessionHas('success');
        $this->assertNotNull($order->fresh()->paid_at);
        $this->get(route('order.show', $order))->assertDontSee('Bayar pakai QRIS')->assertSee('Lunas');

        $order->setStatus('cancelled');
        $other = Order::create(['order_number' => 'ORD-BATAL', 'order_type' => 'dine_in', 'table_number' => 1, 'total_price' => 1000, 'status' => 'cancelled']);
        $this->patch(route('admin.orders.paid', $other))->assertSessionHas('error');
        $this->assertNull($other->fresh()->paid_at);
    }

    public function test_sold_out_menu_cannot_be_ordered(): void
    {
        $admin = User::where('is_admin', true)->first();
        $menu = Menu::where('name', 'Americano')->sole();
        $other = Menu::where('name', 'Cappuccino')->sole();

        $this->post(route('cart.add', $menu->id));
        $this->post(route('cart.add', $other->id));

        $this->actingAs($admin)->patch(route('admin.menus.available', $menu));
        $this->assertFalse($menu->fresh()->is_available);
        auth()->logout();

        $this->get('/menu')->assertSee('Habis');
        $this->post(route('cart.add', $menu->id))->assertSessionHas('error');

        // Keranjang lama yang berisi menu habis tidak bisa langsung dikirim...
        $this->post('/order/store', ['table_number' => 1])->assertSessionHasErrors('keranjang');
        // ...tapi membuka keranjang membuang menu habis, lalu pesanan bisa dikirim.
        $this->get('/order/form')->assertDontSee('Americano');
        $this->assertSame([$other->id => 1], session('keranjang'));
        $this->post('/order/store', ['table_number' => 1]);
        $this->assertSame($other->id, Order::sole()->items()->sole()->menu_id);
    }

    public function test_admin_area_is_only_for_admins(): void
    {
        $customer = User::where('is_admin', false)->first();
        $admin = User::where('is_admin', true)->first();

        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->actingAs($customer)->get('/admin/dashboard')->assertForbidden();

        foreach (['/admin/dashboard', '/admin/menus', '/admin/menus/create', '/admin/orders', '/admin/promos', '/admin/qr-meja', '/admin/contacts'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
        $this->get('/admin/qr-meja')->assertSee(route('table.scan', config('cafe.tables')));
    }

    public function test_admin_can_manage_menus_and_promos(): void
    {
        $admin = User::where('is_admin', true)->first();
        $this->actingAs($admin);

        $this->post('/admin/menus', ['name' => 'Kopi Susu', 'category' => 'coffee', 'price' => 20000, 'member_price' => 18000, 'is_new' => '1'])
            ->assertRedirect(route('admin.menus.index'));
        $menu = Menu::where('name', 'Kopi Susu')->sole();
        $this->assertTrue($menu->is_new);
        $this->assertSame(18000, $menu->member_price);

        $this->put(route('admin.menus.update', $menu), ['name' => 'Kopi Susu', 'category' => 'coffee', 'price' => 20000, 'member_price' => 25000])
            ->assertSessionHasErrors('member_price');

        $this->put(route('admin.menus.update', $menu), ['name' => 'Kopi Susu Aren', 'category' => 'coffee', 'price' => 22000, 'member_price' => ''])
            ->assertRedirect(route('admin.menus.index'));
        $this->assertNull($menu->fresh()->member_price);

        $this->delete(route('admin.menus.destroy', $menu))->assertRedirect(route('admin.menus.index'));
        $this->assertModelMissing($menu);

        $this->post('/admin/promos', ['code' => 'hemat20', 'percent' => 20])->assertRedirect();
        $promo = Promo::where('code', 'HEMAT20')->sole();
        $this->patch(route('admin.promos.update', $promo));
        $this->assertFalse($promo->fresh()->is_active);
        $this->assertNull(Promo::findActive('hemat20'));
        $this->delete(route('admin.promos.destroy', $promo));
        $this->assertModelMissing($promo);
    }

    public function test_contact_message_is_saved(): void
    {
        $this->post('/kontak', ['nama' => 'Sari', 'email' => 'sari@example.com', 'pesan' => 'Halo'])
            ->assertRedirect(route('contact'));

        $admin = User::where('is_admin', true)->first();
        $this->actingAs($admin)->get('/admin/contacts')->assertSee('Halo');
    }
}
