<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel tickets untuk menyimpan tiket umum yang dijual.
     */
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('name');               // Nama tiket, misal: "Tiket Dewasa"
            $table->text('description');           // Deskripsi tiket
            $table->decimal('price', 12, 2);       // Harga tiket (desimal 2 angka di belakang koma)
            $table->unsignedInteger('stock');      // Stok tiket yang tersedia
            $table->string('image')->nullable();   // Path/nama file gambar tiket
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
