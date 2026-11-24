<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel school_applications untuk pengajuan paket kunjungan sekolah.
     * Harus disetujui admin dulu sebelum bisa dibayar.
     */
    public function up(): void
    {
        Schema::create('school_applications', function (Blueprint $table) {
            $table->id();

            // FK ke users — siapa yang mengajukan
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // FK ke school_packages — paket apa yang dipilih
            $table->foreignId('school_package_id')
                  ->constrained('school_packages')
                  ->restrictOnDelete();

            $table->string('school_name');           // Nama sekolah pengaju
            $table->string('responsible_person');    // Nama penanggung jawab / guru pendamping
            $table->date('visit_date');              // Tanggal kunjungan yang diinginkan
            $table->unsignedInteger('participant_count'); // Jumlah peserta

            // Status pengajuan sesuai alur bisnis
            $table->enum('status', ['pending', 'approved', 'rejected', 'paid'])
                  ->default('pending');

            // Alasan penolakan — wajib diisi admin jika status = rejected
            $table->text('rejection_reason')->nullable();

            $table->timestamps();

            // Index untuk query berdasarkan user dan status
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Hapus tabel jika migration di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_applications');
    }
};
