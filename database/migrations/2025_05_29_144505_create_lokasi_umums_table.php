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
        Schema::create('lokasi_umums', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('tipe', ['hotel', 'wisata', 'umum'])->default('umum');
            $table->unsignedBigInteger('relasi_id')->nullable(); // untuk referensi ke hotel/wisata
            $table->decimal('lat', 10, 7);
            $table->decimal('lng', 10, 7);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lokasi_umums');
    }
};
