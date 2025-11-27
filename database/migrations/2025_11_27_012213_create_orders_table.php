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
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->decimal('total_price', 10, 2)->default(0);
    $table->string('pickup_address')->nullable();
    $table->string('delivery_address')->nullable();
    $table->enum('status', ['Menunggu Konfirmasi', 'Diproses', 'Siap Diambil/Dikirim', 'Selesai', 'Dibatalkan'])->default('Menunggu Konfirmasi');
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
