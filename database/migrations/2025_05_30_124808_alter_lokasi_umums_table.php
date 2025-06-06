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
        Schema::table('lokasi_umums', function (Blueprint $table) {
            // Menambahkan kolom 'gambar' untuk menyimpan gambar lokasi umum
            $table->string('relasi_type')->nullable()->after('relasi_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lokasi_umums', function (Blueprint $table) {
            // Menghapus kolom 'gambar' jika migrasi dibatalkan
            $table->dropColumn('relasi_type');
        });
    }
};
