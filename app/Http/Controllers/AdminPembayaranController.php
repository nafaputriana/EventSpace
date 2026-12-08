<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class AdminPembayaranController extends Controller
{
    /**
     * Menampilkan daftar acara pada menu Data Pembayaran.
     */
    public function index(Request $request)
    {
        $events = Event::query()
            ->withCount([
                'pemesanan as jumlah_transaksi' => function ($query) {
                    $query->has('pembayaran');
                },
            ])
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(
                    'nama_event',
                    'like',
                    '%' . $request->search . '%'
                );
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pembayaran.index', compact('events'));
    }

    /**
     * Menampilkan pembayaran berdasarkan acara.
     */
    public function byEvent(Request $request, $eventId)
    {
        $event = Event::findOrFail($eventId);

        $pembayaran = Pembayaran::with([
            'pemesanan.user',
            'pemesanan.event',
        ])
            ->whereHas('pemesanan', function ($query) use ($eventId) {
                $query->where('event_id', $eventId);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where(
                        'order_id_midtrans',
                        'like',
                        '%' . $search . '%'
                    )->orWhere(
                        'transaction_id_midtrans',
                        'like',
                        '%' . $search . '%'
                    );
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status_pembayaran', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pembayaran.event', compact(
            'event',
            'pembayaran'
        ));
    }

    /**
     * Menampilkan detail pembayaran.
     */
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
