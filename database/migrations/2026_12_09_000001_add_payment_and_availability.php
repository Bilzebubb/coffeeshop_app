<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Bayar pakai QRIS statis (kasir menandai lunas) dan tombol menu "Habis".
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('paid_at')->nullable()->after('points_earned');
        });

        Schema::table('menus', function (Blueprint $table) {
            $table->boolean('is_available')->default(true)->after('member_price');
        });
    }

    public function down(): void
    {
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn('paid_at'));
        Schema::table('menus', fn (Blueprint $table) => $table->dropColumn('is_available'));
    }
};
