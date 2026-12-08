<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Kategori;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use App\Models\Tiket;
use Illuminate\Http\Request;

class AdminTransaksiController extends Controller
{
    /**
     * Menampilkan daftar acara pada halaman utama Transaksi.
     */
    public function index(Request $request)
    {
        $events = Event::query()
            ->with('kategori')
            ->withCount('pemesanan')
            ->withSum('pemesanan', 'total_harga')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(
                    'nama_event',
                    'like',
                    '%' . $request->search . '%'
                );
            })
            ->when($request->filled('status'), function ($query) use ($request) {
    $tanggalHariIni = now('Asia/Jakarta')->toDateString();

    switch ($request->status) {
        case 'draft':
            $query->where('status', 'draft');
            break;

        case 'aktif':
            $query->where('status', 'published')
                ->whereDate('tanggal_event', '>=', $tanggalHariIni);
            break;

        case 'berlangsung':
            $query->where('status', 'published')
                ->whereDate('tanggal_event', '<', $tanggalHariIni);
            break;

        case 'dibatalkan':
            $query->where('status', 'cancelled');
            break;
    }
})
            ->when($request->filled('kategori_id'), function ($query) use ($request) {
                $query->where('kategori_id', $request->kategori_id);
            })
            ->when(
                $request->sort === 'terlama',
                fn ($query) => $query->orderBy('created_at', 'asc'),
                fn ($query) => $query->latest()
            )
            ->paginate(10)
            ->withQueryString();

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.transaksi.index', compact(
            'events',
            'kategoris'
        ));
    }

    /**
     * Menampilkan detail transaksi berdasarkan acara.
     */
    public function show(Request $request, $eventId)
    {
        $event = Event::with('kategori')->findOrFail($eventId);

        // Tab yang sedang dibuka
        $tab = $request->query('tab', 'ringkasan');

        $daftarTab = [
            'ringkasan',
            'pemesanan',
            'pembayaran',
            'tiket',
            'refund',
        ];

        if (!in_array($tab, $daftarTab)) {
            $tab = 'ringkasan';
        }

        $search = $request->input('search');

        /*
         * RINGKASAN
         */

        $jumlahPemesanan = Pemesanan::where('event_id', $event->id)
            ->count();

        $pemesananDibayar = Pemesanan::where('event_id', $event->id)
            ->where('status', 'dibayar')
            ->count();

        $jumlahPembayaranBerhasil = Pembayaran::whereHas(
            'pemesanan',
            fn ($query) => $query->where('event_id', $event->id)
        )
            ->where('status_pembayaran', 'success')
            ->count();

        $totalPembayaranBerhasil = Pembayaran::whereHas(
            'pemesanan',
            fn ($query) => $query->where('event_id', $event->id)
        )
            ->where('status_pembayaran', 'success')
            ->sum('jumlah_pembayaran');

        $jumlahTiket = Tiket::whereHas(
            'detailPemesanan.pemesanan',
            fn ($query) => $query->where('event_id', $event->id)
        )->count();

        $jumlahRefundBerhasil = Pembayaran::whereHas(
            'pemesanan',
            fn ($query) => $query->where('event_id', $event->id)
        )
            ->where('status_refund', 'success')
            ->count();

        $totalRefundBerhasil = Pembayaran::whereHas(
            'pemesanan',
            fn ($query) => $query->where('event_id', $event->id)
        )
            ->where('status_refund', 'success')
            ->sum('jumlah_refund');

        $pendapatanBersih = $totalPembayaranBerhasil - $totalRefundBerhasil;

        /*
         * DATA TAB PEMESANAN
         */

        $pemesanan = null;

        if ($tab === 'pemesanan') {
            $pemesanan = Pemesanan::with([
                'user',
                'pembayaran',
                'detailPemesanan.tiket',
            ])
                ->where('event_id', $event->id)
                ->when($search, function ($query) use ($search) {
                    $query->where(function ($subQuery) use ($search) {
                        $subQuery->where('kode_pemesanan', 'like', "%{$search}%")
                            ->orWhere('nama_peserta', 'like', "%{$search}%");
                    });
                })
                ->when($request->filled('status'), function ($query) use ($request) {
                    $query->where('status', $request->status);
                })
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }

        /*
         * DATA TAB PEMBAYARAN
         */

        $pembayaran = null;

        if ($tab === 'pembayaran') {
            $pembayaran = Pembayaran::with('pemesanan.user')
                ->whereHas('pemesanan', function ($query) use ($event) {
                    $query->where('event_id', $event->id);
                })
                ->when($search, function ($query) use ($search) {
                    $query->where(function ($subQuery) use ($search) {
                        $subQuery->where('order_id_midtrans', 'like', "%{$search}%")
                            ->orWhereHas('pemesanan', function ($bookingQuery) use ($search) {
                                $bookingQuery->where('nama_peserta', 'like', "%{$search}%");
                            });
                    });
                })
                ->when($request->filled('status'), function ($query) use ($request) {
                    $query->where('status_pembayaran', $request->status);
                })
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }

        /*
         * DATA TAB TIKET
         */

        $tikets = null;

        if ($tab === 'tiket') {
            $tikets = Tiket::with([
                'detailPemesanan.pemesanan.user',
            ])
                ->whereHas(
                    'detailPemesanan.pemesanan',
                    fn ($query) => $query->where('event_id', $event->id)
                )
                ->when($search, function ($query) use ($search) {
                    $query->where(function ($subQuery) use ($search) {
                        $subQuery->where('kode_tiket', 'like', "%{$search}%")
                            ->orWhere('nama_pemegang', 'like', "%{$search}%");
                    });
                })
                ->when($request->filled('status'), function ($query) use ($request) {
                    $query->where('status', $request->status);
                })
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }

        /*
         * DATA TAB REFUND
         */

        $refund = null;

        if ($tab === 'refund') {
            $refund = Pembayaran::with('pemesanan.user')
                ->whereHas('pemesanan', function ($query) use ($event) {
                    $query->where('event_id', $event->id);
                })
                ->whereNotNull('status_refund')
                ->when($search, function ($query) use ($search) {
                    $query->where(function ($subQuery) use ($search) {
                        $subQuery->where('refund_id_midtrans', 'like', "%{$search}%")
                            ->orWhere('order_id_midtrans', 'like', "%{$search}%")
                            ->orWhereHas('pemesanan', function ($bookingQuery) use ($search) {
                                $bookingQuery->where('nama_peserta', 'like', "%{$search}%");
                            });
                    });
                })
                ->when($request->filled('status'), function ($query) use ($request) {
                    $query->where('status_refund', $request->status);
                })
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }

        return view('admin.transaksi.event', compact(
            'event',
            'tab',
            'jumlahPemesanan',
            'pemesananDibayar',
            'jumlahPembayaranBerhasil',
            'totalPembayaranBerhasil',
            'jumlahTiket',
            'jumlahRefundBerhasil',
            'totalRefundBerhasil',
            'pendapatanBersih',
            'pemesanan',
            'pembayaran',
            'tikets',
            'refund'
        ));
    }
}
