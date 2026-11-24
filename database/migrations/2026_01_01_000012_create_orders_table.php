<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel orders untuk menyimpan pesanan tiket umum pelanggan.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // FK ke tabel users — siapa yang memesan
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->date('visit_date');              // Tanggal kunjungan yang dipilih pelanggan
            $table->decimal('total_price', 12, 2);   // Total harga (dihitung di server, bukan dari browser)

            // Status pesanan sesuai alur bisnis
            $table->enum('status', ['pending', 'paid', 'cancelled', 'expired'])
                  ->default('pending');

            $table->timestamps();

            // Index untuk mempercepat query berdasarkan user dan status
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Hapus tabel jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
