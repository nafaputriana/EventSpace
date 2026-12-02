<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();

            // Relasi pengguna dan event
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('event_id')
                ->constrained('event')
                ->restrictOnDelete();

            // Informasi pemesanan
            $table->string('kode_pemesanan', 50)->unique();
            $table->string('nama_peserta', 150);

            // Snapshot informasi event saat pemesanan
            $table->string('nama_event', 150);
            $table->date('tanggal_event');
            $table->time('waktu_mulai');
            $table->time('waktu_selesai');
            $table->string('lokasi_event', 255);

            // Total dan status pemesanan
            $table->decimal('total_harga', 12, 2);
            $table->string('status', 20)->default('pending');
            $table->dateTime('waktu_kedaluwarsa');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};
