<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('image_position', 30)->default('50% 50%')->after('image');
        });

        Schema::table('school_packages', function (Blueprint $table) {
            $table->string('image_position', 30)->default('50% 50%')->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn('image_position');
        });

        Schema::table('school_packages', function (Blueprint $table) {
            $table->dropColumn('image_position');
        });
    }
};
