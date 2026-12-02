<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kategori_id')
                ->constrained('kategori')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('nama_event', 150);
            $table->longText('deskripsi');
            $table->string('poster')->nullable();
            $table->date('tanggal_event');
            $table->time('waktu_mulai');
            $table->time('waktu_selesai');
            $table->string('lokasi', 255);
            $table->string('penyelenggara', 150);
            $table->longText('syarat_ketentuan')->nullable();
            $table->string('status', 20)->default('draft');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event');
    }
};
