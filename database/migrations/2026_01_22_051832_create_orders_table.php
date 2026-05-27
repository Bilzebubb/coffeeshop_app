<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Induk (Struk Pesanan)
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // Relasi ke user yang memesan
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
            
            // Kode unik struk (misal: ORD-001)
            $table->string('order_number')->unique(); 
            
            // INI INTI KONSEP KAMU: Pemisah antara Dine-in dan Online
            $table->enum('order_type', ['dine_in', 'online']); 
            
            // Kolom pendukung (meja untuk dine-in, alamat untuk online)
            $table->string('table_number')->nullable(); 
            $table->text('delivery_address')->nullable(); 
            
            // Total belanja & status
            $table->integer('total_price');
            // Status: pending (masuk) -> processing (dimasak) -> completed (selesai)
            $table->enum('status', ['pending', 'processing', 'completed', 'cancelled'])->default('pending');
            
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 2. Tabel Anak (Detail Keranjang/Menu yang dipesan)
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            // Relasi ke struk pesanan mana
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            // Relasi ke menu apa
            $table->foreignId('menu_id')->constrained('menus')->onDelete('cascade');
            
            $table->integer('quantity');
            // Kita wajib simpan harga saat ini, karena harga di tabel menu bisa berubah suatu saat
            $table->integer('price'); 
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Drop tabel anak dulu, baru tabel induk (karena ada foreign key)
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};