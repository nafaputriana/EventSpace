<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();

            // Relasi ke pemesanan
            $table->foreignId('pemesanan_id')
                ->constrained('pemesanan')
                ->restrictOnDelete();

            // Identitas transaksi Midtrans
            $table->string('order_id_midtrans', 100)->unique();
            $table->string('transaction_id_midtrans', 100)->nullable();

            // Informasi pembayaran
            $table->string('metode_pembayaran', 30)->default('qris');
            $table->decimal('jumlah_pembayaran', 12, 2);
            $table->string('status_pembayaran', 30)->default('pending');
            $table->string('status_transaksi_midtrans', 50)->nullable();

            // Informasi QRIS
            $table->text('qr_code_url')->nullable();
            $table->dateTime('waktu_pembayaran')->nullable();

            // Informasi refund
            $table->string('refund_id_midtrans', 100)->nullable();
            $table->decimal('jumlah_refund', 12, 2)->default(0);
            $table->string('status_refund', 30)->nullable();
            $table->dateTime('waktu_refund')->nullable();

            // Respons terakhir dari Midtrans untuk pencatatan
            $table->json('respons_midtrans')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
