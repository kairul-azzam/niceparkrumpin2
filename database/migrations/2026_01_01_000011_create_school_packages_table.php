<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel school_packages untuk menyimpan paket kunjungan sekolah.
     */
    public function up(): void
    {
        Schema::create('school_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');                        // Nama paket, misal: "Paket Edukasi Alam"
            $table->text('description');                   // Deskripsi paket
            $table->decimal('price_per_person', 12, 2);   // Harga per peserta
            $table->unsignedInteger('minimum_participants'); // Minimal peserta untuk bisa memesan
            $table->string('image')->nullable();           // Gambar paket
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_packages');
    }
};
