<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Illuminate\Http\Request;

class RiwayatPemesananController extends Controller
{
    /**
     * Menampilkan riwayat pemesanan milik peserta yang login.
     */
    public function index(Request $request)
    {
        $pemesanans = Pemesanan::with([
            'detailPemesanan',
            'pembayaran',
        ])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('peserta.pemesanan.riwayat', compact('pemesanans'));
    }
}
