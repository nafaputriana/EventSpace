<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPemesanan extends Model
{
    protected $table = 'detail_pemesanan';

    protected $fillable = [
        'pemesanan_id',
        'jenis_tiket_id',
        'nama_tiket',
        'nama_pemegang_tiket',
        'harga_tiket',
        'jumlah',
        'subtotal',
    ];

    protected $casts = [
        'nama_pemegang_tiket' => 'array',
    ];

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id');
    }

    public function jenisTiket()
    {
        return $this->belongsTo(JenisTiket::class, 'jenis_tiket_id');
    }

    public function tiket()
    {
        return $this->hasMany(Tiket::class, 'detail_pemesanan_id');
    }
}