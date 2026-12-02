<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class AdminPembayaranController extends Controller
{
    // Menampilkan daftar seluruh pembayaran
    public function index(Request $request)
    {
        $pembayaran = Pembayaran::with([
            'pemesanan.user',
            'pemesanan.event',
        ])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('order_id_midtrans', 'like', "%{$search}%")
                        ->orWhere('transaction_id_midtrans', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status_pembayaran', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pembayaran.index', compact('pembayaran'));
    }

    // Menampilkan detail pembayaran
    public function show($id)
    {
        $pembayaran = Pembayaran::with([
            'pemesanan.user',
            'pemesanan.event',
            'pemesanan.detailPemesanan',
        ])->findOrFail($id);

        return view('admin.pembayaran.show', compact('pembayaran'));
    }
}
