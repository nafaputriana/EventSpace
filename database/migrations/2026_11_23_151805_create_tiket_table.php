<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tiket', function (Blueprint $table) {
            $table->id();

            // Relasi ke detail pemesanan
            $table->foreignId('detail_pemesanan_id')
                ->constrained('detail_pemesanan')
                ->restrictOnDelete();

            // Identitas tiket
            $table->string('kode_tiket', 100)->unique();
            $table->string('nama_pemegang', 150);

            // Lokasi file gambar QR Code
            $table->string('qr_code_path', 255)->nullable();

            // Status tiket
            $table->string('status', 20)->default('aktif');

            // Waktu tiket diterbitkan
            $table->dateTime('waktu_diterbitkan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tiket');
    }
};
