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
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('alamat');
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->decimal('biaya_per_malam', 15, 2)->nullable();
            $table->float('rating')->default(0);
            $table->integer('jumlah_ulasan')->default(0);
            $table->string('kelas_hotel')->nullable();
            $table->string('nomor_telepon')->nullable();
            $table->string('gambar')->nullable();
            $table->string('google_maps_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};


/**
 *
 * Schema::create('fasilitas_kamar', function (Blueprint $table) {
    $table->id();
    $table->foreignId('kamar_hotel_id')->constrained('kamar_hotels')->onDelete('cascade');
    $table->foreignId('fasilitas_id')->constrained('master_fasilitas')->onDelete('cascade');
    $table->timestamps();
});

Schema::create('rute_transportasi', function (Blueprint $table) {
    $table->id();
    $table->string('asal');
    $table->string('tujuan');
    $table->foreignId('master_transportasi_id')->constrained('master_transportasi')->onDelete('cascade');
    $table->float('biaya');
    $table->float('waktu'); // dalam menit
    $table->float('jarak'); // dalam km
    $table->timestamps();
});
**/
