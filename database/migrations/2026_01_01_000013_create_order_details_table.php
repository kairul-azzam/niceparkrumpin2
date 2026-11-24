<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel order_details untuk menyimpan detail tiket dalam satu pesanan.
     * Satu pesanan bisa berisi beberapa jenis tiket.
     */
    public function up(): void
    {
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();

            // FK ke orders — detail ini milik pesanan mana
            $table->foreignId('order_id')
                  ->constrained('orders')
                  ->cascadeOnDelete();

            // FK ke tickets — tiket jenis apa yang dipesan
            $table->foreignId('ticket_id')
                  ->constrained('tickets')
                  ->restrictOnDelete(); // Mencegah hapus tiket jika masih ada di pesanan

            $table->unsignedInteger('quantity');       // Jumlah tiket yang dipesan
            $table->decimal('price', 12, 2);           // Harga saat pemesanan (snapshot, karena harga bisa berubah)

            $table->timestamps();
        });
    }

    /**
     * Hapus tabel jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
