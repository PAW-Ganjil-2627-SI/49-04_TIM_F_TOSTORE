<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('alamat_pengiriman_id')->nullable()->constrained('alamat_pengirimans')->nullOnDelete();

            $table->string('nomor_pesanan')->unique();
            $table->string('nama_penerima');
            $table->string('telepon_penerima');
            $table->text('alamat_lengkap');

            $table->string('metode_pembayaran');
            $table->string('status_pembayaran')->default('menunggu_pembayaran');
            $table->string('status_pesanan')->default('menunggu_pembayaran');

            $table->decimal('subtotal', 12, 2);
            $table->decimal('ongkir', 12, 2);
            $table->decimal('total', 12, 2);

            $table->string('nama_ekspedisi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
