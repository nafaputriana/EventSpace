<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';

    protected $fillable = [
        'user_id',
        'event_id',
        'kode_pemesanan',
        'nama_peserta',
        'nama_event',
        'tanggal_event',
        'waktu_mulai',
        'waktu_selesai',
        'lokasi_event',
        'total_harga',
        'status',
        'waktu_kedaluwarsa',
    ];

    protected $casts = [
        'tanggal_event' => 'date',
        'waktu_kedaluwarsa' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function detailPemesanan()
    {
        return $this->hasMany(DetailPemesanan::class, 'pemesanan_id');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'pemesanan_id');
    }
}
