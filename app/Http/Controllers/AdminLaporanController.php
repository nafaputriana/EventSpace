<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminLaporanController extends Controller
{
    // Menampilkan laporan transaksi
    public function index(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
'status' => ['nullable', 'in:pending,dibayar,kedaluwarsa,dibatalkan,terlambat'],        ]);

        $query = Pemesanan::with([
            'user',
            'event',
            'pembayaran',
        ]);

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('created_at', '<=', $request->tanggal_selesai);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $laporan = (clone $query)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalTransaksi = (clone $query)->count();

        $totalPendapatan = (clone $query)
            ->where('status', 'dibayar')
            ->sum('total_harga');

        return view('admin.laporan.index', compact(
            'laporan',
            'totalTransaksi',
            'totalPendapatan'
        ));
    }

    // Mengunduh laporan dalam format CSV
    public function export(Request $request): StreamedResponse
    {
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
            'status' => ['nullable', 'in:pending,dibayar,kadaluarsa,dibatalkan'],
        ]);

        $query = Pemesanan::with(['user', 'event', 'pembayaran']);

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('created_at', '<=', $request->tanggal_selesai);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $namaFile = 'laporan-transaksi-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $file = fopen('php://output', 'w');

            // BOM agar karakter Indonesia terbaca dengan baik di Excel
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'Kode Pemesanan',
                'Nama Peserta',
                'Email',
                'Nama Acara',
                'Tanggal Pemesanan',
                'Total Harga',
                'Status Pemesanan',
                'Status Pembayaran',
                'Metode Pembayaran',
            ], ';');

            $query->latest()->chunk(200, function ($pemesanans) use ($file) {
                foreach ($pemesanans as $pemesanan) {
                    $pembayaran = $pemesanan->pembayaran->first();

                    fputcsv($file, [
                        $pemesanan->kode_pemesanan,
                        $pemesanan->nama_peserta,
                        $pemesanan->user->email ?? '-',
                        $pemesanan->nama_event,
                        $pemesanan->created_at?->format('d-m-Y H:i'),
                        $pemesanan->total_harga,
                        $pemesanan->status,
                        $pembayaran->status_pembayaran ?? '-',
                        $pembayaran->metode_pembayaran ?? '-',
                    ], ';');
                }
            });

            fclose($file);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
