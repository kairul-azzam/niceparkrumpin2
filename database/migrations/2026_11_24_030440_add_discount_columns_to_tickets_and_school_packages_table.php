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
        // Tambahkan kolom harga coret / sebelum diskon pada tabel tickets
        Schema::table('tickets', function (Blueprint $table) {
            $table->decimal('original_price', 12, 2)
                  ->nullable()
                  ->after('price')
                  ->comment('Harga sebelum diskon (harga coret). Jika null atau <= price, dianggap tidak ada diskon.');
        });

        // Tambahkan kolom harga coret / sebelum diskon pada tabel school_packages
        Schema::table('school_packages', function (Blueprint $table) {
            $table->decimal('original_price_per_person', 12, 2)
                  ->nullable()
                  ->after('price_per_person')
                  ->comment('Harga per peserta sebelum diskon (harga coret).');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn('original_price');
        });

        Schema::table('school_packages', function (Blueprint $table) {
            $table->dropColumn('original_price_per_person');
        });
    }
};
