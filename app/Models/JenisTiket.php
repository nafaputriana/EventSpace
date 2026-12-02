<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisTiket extends Model
{
    protected $table = 'jenis_tiket';

    protected $fillable = [
        'event_id',
        'nama_tiket',
        'harga',
        'kuota',
        'kuota_tersedia',
        'waktu_mulai_jual',
        'waktu_akhir_jual',
        'maksimal_pembelian',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function detailPemesanan()
    {
        return $this->hasMany(DetailPemesanan::class, 'jenis_tiket_id');
    }
}
