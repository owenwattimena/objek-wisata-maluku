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
        Schema::create('rekomendasi_logs', function (Blueprint $table) {
            $table->id();
            $table->decimal('budget', 10, 2); // Menyimpan input budget
            $table->decimal('total_biaya', 10, 2);
            $table->double('total_jarak');
            $table->json('hasil_rute'); // Menyimpan hasil rute objek wisata (list objek/id)
            $table->double('waktu_proses'); // Dalam detik, atau milidetik
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekomendasi_logs');
    }
};
