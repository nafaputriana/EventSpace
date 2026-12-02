<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    protected $table = 'tiket';

    protected $fillable = [
        'detail_pemesanan_id',
        'kode_tiket',
        'nama_pemegang',
        'qr_code_path',
        'status',
        'waktu_diterbitkan',
    ];

    protected $casts = [
        'waktu_diterbitkan' => 'datetime',
    ];

    public function detailPemesanan()
    {
        return $this->belongsTo(DetailPemesanan::class, 'detail_pemesanan_id');
    }
}
