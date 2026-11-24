<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel payments untuk mencatat transaksi pembayaran.
     *
     * ATURAN PENTING: tepat satu dari order_id atau school_application_id yang terisi,
     * satunya harus NULL. Ini karena satu payment hanya untuk satu jenis transaksi.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Nullable karena payment bisa untuk order ATAU school_application, tidak keduanya
            $table->foreignId('order_id')
                  ->nullable()
                  ->constrained('orders')
                  ->nullOnDelete();

            $table->foreignId('school_application_id')
                  ->nullable()
                  ->constrained('school_applications')
                  ->nullOnDelete();

            $table->string('transaction_id')->unique()->nullable(); // ID transaksi dari Midtrans
            $table->string('payment_method')->nullable();           // Metode bayar: bank_transfer, gopay, dll
            $table->decimal('amount', 12, 2);                       // Jumlah yang harus dibayar
            $table->enum('payment_status', ['pending', 'success', 'failed', 'expired'])
                  ->default('pending');

            // Waktu pembayaran berhasil — hanya diisi setelah server verifikasi dari Midtrans
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            // Index untuk mempercepat pencarian berdasarkan status pembayaran
            $table->index('payment_status');
        });
    }

    /**
     * Hapus tabel jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
