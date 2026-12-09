# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

Cafein Holic: a single coffee shop's ordering site (Laravel 12, Blade, Bootstrap 5). Customers scan a table QR and order dine-in without logging in; logged-in members get loyalty points, member prices, and promo codes. Admins manage menus, orders, promos, table QR codes, and contact messages. All UI text is Bahasa Indonesia. Product facts live in `PRODUCT.md`.

## Commands

```bash
php artisan serve                      # dev server (Laragon also serves it)
php artisan migrate --seed             # schema + sample menus/users
php artisan test                       # all tests (in-memory SQLite, configured in phpunit.xml)
php artisan test --filter=checkout     # one test by name
vendor/bin/pint                        # PHP formatter (run on app routes database tests config lang)
php artisan storage:link               # needed for uploaded menu photos to display
```

Seeded logins (login uses **email**): `admin@cafeinholic.test` / `admin123`, `pelanggan1@cafeinholic.test` / `password123`.

There is no front-end build step in use. Layouts load Bootstrap and Bootstrap Icons from a CDN, plus `public/css/app.css` and the self-hosted Bungee font in `public/fonts/`. `vite.config.js`, `resources/sass`, `resources/css`, and `resources/js` are unused leftovers from the Laravel skeleton.

## Architecture

- **Routes** (`routes/web.php`): public pages; table QR `/meja/{nomor}` (stores `session('meja')`); cart, checkout, `order.store`, `/pesanan` history, and `order.show` (`/pesanan/{order_number}`) all open to guests; `/admin/*` behind `auth` plus `isAdmin` (alias registered in `bootstrap/app.php`). Old English URLs (`/home`, `/about`, `/contact`, `/orders`) redirect to the current ones.
- **Auth**: laravel/ui `Auth::routes()` (reset, confirm, and verify disabled), with `Auth\LoginController` and `Auth\RegisterController` using its traits. Login redirects admins to the dashboard and customers to the menu. Guests who open `/order/form` get `url.intended` set, so they return to the cart after login or registration.
- **Cart** lives only in the session (`session('keranjang')` = `[menu_id => qty]`). All price math (member price, promo %, points) is in `App\Support\Checkout`, used by both the checkout preview and `OrderController::store`, which recomputes from the DB inside one `DB::transaction` with the user row locked. Guest order ids are kept in `session('pesanan_tamu')`.
- **Points**: change only through `Order::setStatus()`. Entering `completed` awards `points_earned`, leaving it revokes them, `cancelled` refunds `points_used`, and a cancelled order can't change again. Payment is a static QRIS image (`config('cafe.qris_image')`); admin sets `orders.paid_at` via `admin.orders.paid`, independent of status. Menus with `is_available = false` are excluded by `Checkout` (pruned from the cart on the checkout page). Rates live in `config('cafe.points')`; `users.points` is not fillable (use `forceFill`).
- **Shared constants**: `Order::STATUSES`, `Order::STATUS_LABELS`, and `Menu::CATEGORIES` (`coffee` → Kopi, `tea` → Teh) feed validation and views. Use these instead of hardcoding values. Shop address, phone, hours, table count, and point rates come from `config/cafe.php`. Show menu prices via `@include('components.harga')`.
- **Menu images** are either external URLs (seeder) or paths on the `public` disk (admin upload). Always render through the `$menu->image_url` accessor. When deleting images, skip URLs.
- **Users table** started with `username` only; a later migration added `email` (unique, nullable) and made `username` nullable. The contacts table uses Indonesian column names (`nama`, `telepon`, `pesan`). Old orders may still have `order_type` `online` with a `delivery_address`; new ones are always `dine_in`.
- **Flash messages and validation errors** are shown by `components/toast.blade.php` for every page (it reads `session('success')`, `session('error')`, and `$errors`). Don't add per-page alert blocks. The toast sets message text with `textContent`.
- **Localization**: `config/app.php` defaults to locale `id` and timezone `Asia/Jakarta`. Indonesian validation and auth strings are in `lang/id/`. A local `.env` with `APP_LOCALE=en` overrides this.

## Visual system

The design direction "Cat Gerobak Kopi" (hand-painted Jakarta coffee cart) is recorded in `.impeccable/surfaces/`. Tokens and components are in `public/css/app.css`, with Indonesian class names:

- **Color fields**: `.di-toska`, `.di-kuning`, `.di-tinta`, `.di-kertas`.
- **Panels**: `.panel`, `.panel-list` (inner pinstripe), `.panel-tepi`.
- **Buttons**: `.tombol` with `-toska`, `-merah`, `-garis`, `-kecil`, `-besar`, and `-ikon` variants.
- **Form fields**: `.isian`, `.label`, `.pesan-salah`.
- **Headings**: `.plang` and `.plang-bayang` (Bungee lettering), `.judul`.
- **Order status**: `.status-{status}`, rendered via `@include('components.status', ['status' => ...])`.

Bootstrap is used only for grid, utilities, and collapse/dropdown JS. Build new UI from these classes rather than stock Bootstrap components. Keep the palette flat: no gradients or soft shadows.
