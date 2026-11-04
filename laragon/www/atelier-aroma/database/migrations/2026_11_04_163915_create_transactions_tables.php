<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tabel Header Transaksi (Menyimpan Total, Uang Tunai, Kembalian, & Timestamp Real-Time)
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice')->unique();
            $table->decimal('total_price', 15, 2);
            $table->decimal('cash', 15, 2);
            $table->decimal('change', 15, 2);
            $table->timestamps(); // Menyimpan tanggal, jam, menit, detik saat transaksi terjadi
        });

        // 2. Tabel Detail Transaksi (Menyimpan rincian barang yang dibeli per invoice)
        Schema::create('transaction_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->string('product_id');
            $table->string('product_name');
            $table->decimal('price', 15, 2);
            $table->integer('qty');
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_details');
        Schema::dropIfExists('transactions');
    }
};