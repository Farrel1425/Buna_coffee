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
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->integer('total');
            $table->enum('status', ['menunggu', 'dikonfirmasi', 'selesai'])->default('menunggu');
            $table->enum('metode', ['antar', 'ambil']);
            $table->text('alamat_pengiriman')->nullable();
            $table->enum('pembayaran', ['transfer']);
            $table->string('bukti_transfer')->nullable();
            $table->timestamp('tanggal_pesan')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
