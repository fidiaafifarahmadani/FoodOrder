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
       Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->foreignId('pelanggan_id')->constrained('customers')->cascadeOnDelete();
    $table->string('nomor_pesanan')->unique();
    $table->dateTime('tanggal_pesanan');
    $table->decimal('total_harga', 12, 2)->default(0);
    $table->text('catatan')->nullable();
    $table->enum('status', ['menunggu', 'diproses', 'selesai', 'dibatalkan'])->default('menunggu');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
