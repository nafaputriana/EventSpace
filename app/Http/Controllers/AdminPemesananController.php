<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Illuminate\Http\Request;

class AdminPemesananController extends Controller
{
    // Menampilkan seluruh data pemesanan
    public function index(Request $request)
    {
        $pemesanan = Pemesanan::with([
            'user',
            'event',
            'pembayaran',
        ])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_pemesanan', 'like', "%{$search}%")
                        ->orWhere('nama_peserta', 'like', "%{$search}%")
                        ->orWhere('nama_event', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pemesanan.index', compact('pemesanan'));
    }

    // Menampilkan detail pemesanan
    public function show($id)
    {
        $pemesanan = Pemesanan::with([
            'user',
            'event',
            'detailPemesanan',
            'pembayaran',
        ])->findOrFail($id);

        return view('admin.pemesanan.show', compact('pemesanan'));
    }
}
