<?php

namespace App\Http\Controllers;

use App\Models\Tiket;
use Illuminate\Http\Request;

class TiketController extends Controller
{
    /**
     * Menampilkan daftar e-ticket milik peserta yang login.
     */
    public function index(Request $request)
    {
        $tikets = Tiket::with([
            'detailPemesanan.pemesanan',
        ])
            ->whereHas('detailPemesanan.pemesanan', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id)
                    ->where('status', 'dibayar');
            })
            ->latest()
            ->paginate(10);

        return view('peserta.tiket.index', compact('tikets'));
    }
}
