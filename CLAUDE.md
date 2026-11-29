# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

Cafein Holic: a single coffee shop's ordering site (Laravel 12, Blade, Bootstrap 5). Customers order for dine-in (table number) or delivery, reserve tables, and send contact messages. Admins manage menus, orders, reservations, and messages. All UI text is Bahasa Indonesia. Product facts live in `PRODUCT.md`.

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

- **Routes** (`routes/web.php`): public pages; cart and checkout view (guests allowed); `order.store` and order history behind `auth`; `/admin/*` behind `auth` plus `isAdmin` (alias registered in `bootstrap/app.php`). Old English URLs (`/home`, `/about`, `/contact`, `/reservation`) redirect to the current ones.
- **Auth**: laravel/ui `Auth::routes()` (reset, confirm, and verify disabled), with `Auth\LoginController` and `Auth\RegisterController` using its traits. Login redirects admins to the dashboard and customers to the menu. Guests who open `/order/form` get `url.intended` set, so they return to the cart after login or registration.
- **Cart** lives only in the session (`session('cart')` = `[menu_id => [name, quantity, price, image]]`). `OrderController::store` re-reads prices from the DB, never trusts the session price, and writes the `orders` and `order_items` rows in one `DB::transaction`.
- **Shared constants**: `Order::DELIVERY_FEE`, `Order::STATUSES`, `Order::STATUS_LABELS`, `Order::TYPE_LABELS`, and `Menu::CATEGORIES` (`coffee` → Kopi, `tea` → Teh) feed validation and views. Use these instead of hardcoding values. Shop address, phone, and hours come from `config/cafe.php`.
- **Menu images** are either external URLs (seeder) or paths on the `public` disk (admin upload). Always render through the `$menu->image_url` accessor. When deleting images, skip URLs.
- **Users table** started with `username` only; a later migration added `email` (unique, nullable) and made `username` nullable. Reservations and contacts tables use Indonesian column names (`nama`, `tanggal`, `jam`, `jumlah_orang`, `catatan`, `telepon`, `pesan`).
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
