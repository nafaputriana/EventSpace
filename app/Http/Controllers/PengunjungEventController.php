<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Kategori;
use Illuminate\Http\Request;

class PengunjungEventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with('kategori')
            ->where('status', 'published')
            ->whereDate(
                'tanggal_event',
                '>=',
                now('Asia/Jakarta')->toDateString()
            );

        // PENCARIAN NAMA ACARA
        $search = trim($request->query('search', ''));

        if ($search !== '') {
            $query->where('nama_event', 'like', '%' . $search . '%');
        }

        // FILTER KATEGORI
        $kategoriId = $request->query('kategori_id', '');

        if ($kategoriId !== '') {
            $query->where('kategori_id', $kategoriId);
        }

        // DAFTAR ACARA
        $events = $query->orderBy('tanggal_event')
            ->paginate(9)
            ->withQueryString();

        // DAFTAR KATEGORI UNTUK FILTER
        $daftarKategori = Kategori::orderBy('nama_kategori')->get();

        return view('event.index', compact(
            'events',
            'daftarKategori',
            'search',
            'kategoriId'
        ));
    }

    public function detail($id)
    {
        $event = Event::with([
            'kategori',
            'images',
            'jenisTiket',
        ])
            ->where('status', 'published')
            ->whereDate(
                'tanggal_event',
                '>=',
                now('Asia/Jakarta')->toDateString()
            )
            ->findOrFail($id);

        return view('event.detail', compact('event'));
    }
}
