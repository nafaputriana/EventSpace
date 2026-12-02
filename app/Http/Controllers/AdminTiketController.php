<?php

namespace App\Http\Controllers;

use App\Models\Tiket;
use Illuminate\Http\Request;

class AdminTiketController extends Controller
{
    // Menampilkan seluruh tiket
    public function index(Request $request)
    {
        $tikets = Tiket::with([
            'detailPemesanan.pemesanan.user',
            'detailPemesanan.pemesanan.event',
        ])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_tiket', 'like', "%{$search}%")
                        ->orWhere('nama_pemegang', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.tiket.index', compact('tikets'));
    }
}
