<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('biaya_wisatas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wisata_id')->constrained('wisatas')->onDelete('cascade'); // Foreign key ke tabel 'wisata'
            $table->foreignId('lokasi_umum_id')->nullable()->constrained('lokasi_umums')->onDelete('set null'); // Foreign key ke tabel 'lokasi_umum', bisa NULL
            // $table->foreignId('transportasi_id')->nullable()->constrained('transportasis')->onDelete('set null'); // Foreign key ke tabel 'transportasi', bisa NULL
            // $table->string('relasi_type'); // Kolom untuk menyimpan model 'lokasi_umum' atau 'transportasi'
            $table->decimal('biaya', 10, 2)->nullable(); // Kolom untuk biaya dengan 10 digit total dan 2 digit di belakang koma
            $table->string('keterangan')->nullable(); // Kolom keterangan, bisa NULL
            $table->integer('urutan'); // Kolom untuk urutan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('biaya_wisatas');
    }
};
