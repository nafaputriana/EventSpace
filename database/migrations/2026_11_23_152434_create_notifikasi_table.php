<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();

            // Relasi ke peserta
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Informasi notifikasi
            $table->string('judul', 150);
            $table->text('pesan');
            $table->string('tipe', 50);
            $table->string('tautan')->nullable();

            // Status dibaca atau belum
            $table->dateTime('waktu_dibaca')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};
