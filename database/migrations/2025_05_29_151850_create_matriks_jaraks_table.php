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
        Schema::create('matriks_jaraks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('asal_id')->constrained('wisatas')->onDelete('cascade');
            $table->foreignId('tujuan_id')->constrained('wisatas')->onDelete('cascade');
            // $table->foreignId('transportasi_id')->constrained('transportasis');
            // $table->decimal('biaya', 15);
            $table->float('waktu'); // menit
            $table->float('jarak'); // kilometer
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matriks_jaraks');
    }
};
