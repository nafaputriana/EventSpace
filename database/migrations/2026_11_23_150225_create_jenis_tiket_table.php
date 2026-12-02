<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_tiket', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')
                ->constrained('event')
                ->restrictOnDelete();

            $table->string('nama_tiket', 100);
            $table->decimal('harga', 12, 2);
            $table->unsignedInteger('kuota');
            $table->unsignedInteger('kuota_tersedia');
            $table->dateTime('waktu_mulai_jual');
            $table->dateTime('waktu_akhir_jual');
            $table->unsignedInteger('maksimal_pembelian');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_tiket');
    }
};
