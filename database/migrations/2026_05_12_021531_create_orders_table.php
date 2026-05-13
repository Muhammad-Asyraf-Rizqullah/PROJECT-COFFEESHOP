<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel transaksi / order utama
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_order')->unique(); // ORD-20240101-001
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // kasir yang input
            $table->string('nama_pelanggan')->nullable();
            $table->string('meja')->nullable();
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->decimal('bayar', 12, 2)->default(0);
            $table->decimal('kembalian', 12, 2)->default(0);
            $table->enum('status', ['pending', 'selesai', 'batal'])->default('pending');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // Tabel detail item per order
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('menu_id')->constrained()->onDelete('cascade');
            $table->string('nama_menu'); // snapshot nama saat order
            $table->decimal('harga_satuan', 10, 2);
            $table->integer('qty');
            $table->decimal('subtotal', 12, 2);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
