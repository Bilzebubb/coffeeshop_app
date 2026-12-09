<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Konsep baru: pesan di meja lewat QR (tamu boleh tanpa login),
// member dapat poin, harga member, dan kode promo. Reservasi dihapus.
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('reservations');

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('points')->default(0)->after('is_admin');
        });

        Schema::table('menus', function (Blueprint $table) {
            $table->integer('member_price')->nullable()->after('price');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change(); // null = pesanan tamu
            $table->string('promo_code')->nullable()->after('total_price');
            $table->integer('discount')->default(0)->after('promo_code');
            $table->unsignedInteger('points_used')->default(0)->after('discount');
            $table->unsignedInteger('points_earned')->default(0)->after('points_used');
        });

        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->unsignedTinyInteger('percent');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promos');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['promo_code', 'discount', 'points_used', 'points_earned']);
        });

        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn('member_price');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('points');
        });

        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email');
            $table->string('telepon', 20)->nullable();
            $table->date('tanggal');
            $table->time('jam');
            $table->integer('jumlah_orang');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }
};
