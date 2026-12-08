<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Kategori;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class AdminPemesananController extends Controller
{
    /**
     * Menampilkan daftar acara pada menu Data Pemesanan.
     */
    public function index(Request $request)
    {
        $events = Event::query()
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
                $query->where('status', $request->status);
            })
            ->when($request->filled('kategori_id'), function ($query) use ($request) {
                $query->where('kategori_id', $request->kategori_id);
            })
            ->when($request->sort === 'terlama', function ($query) {
                $query->orderBy('created_at', 'asc');
            }, function ($query) {
                $query->latest();
            })
            ->paginate(10)
            ->withQueryString();

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.pemesanan.index', compact(
            'events',
            'kategoris'
        ));
    }

    /**
     * Menampilkan data pemesanan berdasarkan acara.
     */
    public function byEvent(Request $request, $eventId)
    {
        $event = Event::findOrFail($eventId);

        $pemesanan = Pemesanan::with([
            'user',
            'event',
            'pembayaran',
        ])
            ->where('event_id', $event->id)
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where(
                        'kode_pemesanan',
                        'like',
                        '%' . $search . '%'
                    )->orWhere(
                        'nama_peserta',
                        'like',
                        '%' . $search . '%'
                    );
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pemesanan.event', compact(
            'event',
            'pemesanan'
        ));
    }

    /**
     * Menampilkan detail satu pemesanan.
     */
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
