<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Kategori;
use App\Models\Pemesanan;
use App\Models\Tiket;
use Illuminate\Http\Request;

class PesertaDashboardController extends Controller
{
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

        $search = trim($request->query('search', ''));
        $kategoriId = $request->query('kategori_id', '');

        $queryEvent = Event::with('kategori')
            ->where('status', 'published')
            ->whereDate(
                'tanggal_event',
                '>=',
                now('Asia/Jakarta')->toDateString()
            );

        if ($search !== '') {
            $queryEvent->where('nama_event', 'like', '%' . $search . '%');
        }

        if ($kategoriId !== '') {
            $queryEvent->where('kategori_id', $kategoriId);
        }

        $daftarEvent = $queryEvent
            ->orderBy('tanggal_event', 'asc')
            ->limit(6)
            ->get();

        $daftarKategori = Kategori::orderBy('nama_kategori')->get();

        return view('peserta.dashboard', compact(
            'totalTiket',
            'pemesananPending',
            'totalPemesanan',
            'daftarEvent',
            'daftarKategori',
            'search',
            'kategoriId'
        ));
    }
}