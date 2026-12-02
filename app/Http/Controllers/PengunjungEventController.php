<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class PengunjungEventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with('kategori')
            ->where('status', 'published')
            ->whereDate('tanggal_event', '>=', now()->toDateString());

        if ($request->filled('search')) {
            $query->where('nama_event', 'like', '%' . $request->search . '%');
        }

        $events = $query->orderBy('tanggal_event')
            ->paginate(9)
            ->withQueryString();

        return view('event.index', compact('events'));
    }

    public function detail($id)
    {
        $event = Event::with([
            'kategori',
            'images',
            'jenisTiket',
        ])
            ->where('status', 'published')
            ->findOrFail($id);

        return view('event.detail', compact('event'));
    }
}