<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Tiket;
use Illuminate\Http\Request;

class AdminTiketController extends Controller
{
    // Menampilkan daftar acara beserta jumlah e-ticket
    public function index(Request $request)
    {
        $events = Event::query()
            ->select('event.*')
            ->selectSub(function ($query) {
                $query->from('tiket')
                    ->join('detail_pemesanan', 'tiket.detail_pemesanan_id', '=', 'detail_pemesanan.id')
                    ->join('pemesanan', 'detail_pemesanan.pemesanan_id', '=', 'pemesanan.id')
                    ->selectRaw('COUNT(tiket.id)')
                    ->whereColumn('pemesanan.event_id', 'event.id');
            }, 'jumlah_tiket')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('nama_event', 'like', '%' . $request->search . '%');
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.tiket.index', compact('events'));
    }

    // Menampilkan tiket berdasarkan acara
    public function byEvent(Request $request, $eventId)
    {
        $event = Event::findOrFail($eventId);

        $tikets = Tiket::with([
            'detailPemesanan.pemesanan.user',
            'detailPemesanan.pemesanan.event',
        ])
            ->whereHas('detailPemesanan.pemesanan', function ($query) use ($eventId) {
                $query->where('event_id', $eventId);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('kode_tiket', 'like', '%' . $search . '%')
                        ->orWhere('nama_pemegang', 'like', '%' . $search . '%');
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.tiket.event', compact('event', 'tikets'));
    }
}
