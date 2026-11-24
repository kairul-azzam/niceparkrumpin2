<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel e_tickets untuk menyimpan e-tiket yang sudah terbit.
     *
     * ATURAN PENTING: tepat satu dari order_id atau school_application_id yang terisi,
     * satunya harus NULL. E-ticket hanya diterbitkan setelah pembayaran terverifikasi server.
     */
    public function up(): void
    {
        Schema::create('e_tickets', function (Blueprint $table) {
            $table->id();

            // Nullable karena e_ticket bisa untuk order ATAU school_application
            $table->foreignId('order_id')
                  ->nullable()
                  ->constrained('orders')
                  ->nullOnDelete();

            $table->foreignId('school_application_id')
                  ->nullable()
                  ->constrained('school_applications')
                  ->nullOnDelete();

            // Kode tiket unik — ini yang dicetak dan ditunjukkan saat masuk taman
            $table->string('ticket_code')->unique();

            $table->timestamp('issued_at');   // Waktu e-ticket diterbitkan

            // Status e-ticket
            $table->enum('status', ['active', 'used', 'cancelled'])->default('active');

            $table->timestamps();

            // Index untuk mempercepat pencarian berdasarkan ticket_code
            $table->index('ticket_code');
        });
    }

    /**
     * Hapus tabel jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('e_tickets');
    }
};
