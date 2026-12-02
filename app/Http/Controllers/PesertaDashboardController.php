<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Tiket;
use Illuminate\Http\Request;


class PesertaDashboardController extends Controller
{
    /**
     * Menampilkan dashboard dan statistik peserta.
     */
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $totalTiket = Tiket::whereHas(
            'detailPemesanan.pemesanan',
            function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->where('status', 'dibayar');
            }
        )->count();

        $pemesananPending = Pemesanan::where('user_id', $userId)
            ->where('status', 'pending')
            ->count();

        $totalPemesanan = Pemesanan::where('user_id', $userId)
            ->count();

        return view('peserta.dashboard', compact(
            'totalTiket',
            'pemesananPending',
            'totalPemesanan'
        ));
    }
}
