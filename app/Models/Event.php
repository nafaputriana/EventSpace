<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'event';

    protected $fillable = [
        'kategori_id',
        'user_id',
        'nama_event',
        'deskripsi',
        'poster',
        'tanggal_event',
        'waktu_mulai',
        'waktu_selesai',
        'lokasi',
        'penyelenggara',
        'syarat_ketentuan',
        'status',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function images()
    {
        return $this->hasMany(EventImage::class, 'event_id');
    }

    public function jenisTiket()
    {
        return $this->hasMany(JenisTiket::class, 'event_id');
    }

    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'event_id');
    }
}
