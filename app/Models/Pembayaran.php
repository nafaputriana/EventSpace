<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'pemesanan_id',
        'order_id_midtrans',
        'snap_token',
        'payment_url',
        'transaction_id_midtrans',
        'metode_pembayaran',
        'jumlah_pembayaran',
        'status_pembayaran',
        'status_transaksi_midtrans',
        'qr_code_url',
        'waktu_pembayaran',
        'refund_id_midtrans',
        'jumlah_refund',
        'status_refund',
        'waktu_refund',
        'respons_midtrans',
    ];

    protected $casts = [
        'jumlah_pembayaran' => 'decimal:2',
        'jumlah_refund' => 'decimal:2',
        'waktu_pembayaran' => 'datetime',
        'waktu_refund' => 'datetime',
        'respons_midtrans' => 'array',
    ];

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id');
    }
}