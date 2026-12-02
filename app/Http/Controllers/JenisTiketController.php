<?php

namespace App\Http\Controllers;

use App\Models\JenisTiket;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JenisTiketController extends Controller
{
    public function index()
    {
        $jenisTiket = JenisTiket::with('event')
            ->latest()
            ->paginate(10);

        return view('admin.jenis-tiket.index', compact('jenisTiket'));
    }

    public function create()
    {
        $events = Event::orderBy('nama_event')->get();

        return view('admin.jenis-tiket.create', compact('events'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:event,id'],
            'nama_tiket' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'kuota' => ['required', 'integer', 'min:1'],
            'waktu_mulai_jual' => ['required', 'date'],
            'waktu_akhir_jual' => ['required', 'date', 'after:waktu_mulai_jual'],
            'maksimal_pembelian' => ['required', 'integer', 'min:1'],
        ]);

        $validated['kuota_tersedia'] = $validated['kuota'];

        JenisTiket::create($validated);

        return redirect()
            ->route('admin.jenis-tiket.index')
            ->with('success', 'Jenis tiket berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $jenisTiket = JenisTiket::findOrFail($id);
        $events = Event::orderBy('nama_event')->get();

        return view('admin.jenis-tiket.edit', compact(
            'jenisTiket',
            'events'
        ));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:event,id'],
            'nama_tiket' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'kuota' => ['required', 'integer', 'min:1'],
            'waktu_mulai_jual' => ['required', 'date'],
            'waktu_akhir_jual' => ['required', 'date', 'after:waktu_mulai_jual'],
            'maksimal_pembelian' => ['required', 'integer', 'min:1'],
        ]);

        $berhasil = DB::transaction(function () use ($id, $validated) {
            $jenisTiket = JenisTiket::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $jumlahTerjual = max(
                0,
                $jenisTiket->kuota - $jenisTiket->kuota_tersedia
            );

            if ($validated['kuota'] < $jumlahTerjual) {
                return false;
            }

            $validated['kuota_tersedia'] =
                $validated['kuota'] - $jumlahTerjual;

            $jenisTiket->update($validated);

            return true;
        });

        if (!$berhasil) {
            return back()
                ->withInput()
                ->withErrors([
                    'kuota' => 'Kuota awal tidak boleh lebih kecil daripada jumlah tiket yang sudah terjual.'
                ]);
        }

        return redirect()
            ->route('admin.jenis-tiket.index')
            ->with('success', 'Jenis tiket berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jenisTiket = JenisTiket::findOrFail($id);

        if ($jenisTiket->detailPemesanan()->exists()) {
            return redirect()
                ->route('admin.jenis-tiket.index')
                ->with('error', 'Jenis tiket tidak dapat dihapus karena sudah digunakan dalam pemesanan.');
        }

        $jenisTiket->delete();

        return redirect()
            ->route('admin.jenis-tiket.index')
            ->with('success', 'Jenis tiket berhasil dihapus.');
    }
}