<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Kategori;
use App\Models\EventImage;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use App\Models\Tiket;
use App\Services\RefundService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class EventController extends Controller
{

// Menampilkan daftar acara dengan filter
public function index(Request $request)
{
    $query = Event::with('kategori');

    if ($request->filled('search')) {
        $query->where(
            'nama_event',
            'like',
            '%' . $request->search . '%'
        );
    }

    // Filter status acara berdasarkan status dan tanggal
    $tanggalHariIni = now('Asia/Jakarta')->toDateString();

    switch ($request->get('status')) {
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

    if ($request->filled('kategori_id')) {
        $query->where('kategori_id', $request->kategori_id);
    }

    switch ($request->get('sort')) {
        case 'tanggal_asc':
            $query->orderBy('tanggal_event', 'asc');
            break;

        case 'tanggal_desc':
            $query->orderBy('tanggal_event', 'desc');
            break;

        case 'nama_asc':
            $query->orderBy('nama_event', 'asc');
            break;

        case 'nama_desc':
            $query->orderBy('nama_event', 'desc');
            break;

        default:
            $query->latest();
            break;
    }

    $events = $query->paginate(10)->withQueryString();
    $kategoris = Kategori::orderBy('nama_kategori')->get();

    return view(
        'admin.event.index',
        compact('events', 'kategoris')
    );
}

// Mempublikasikan acara
public function publish($id)
{
    try {
        DB::transaction(function () use ($id) {
            $event = Event::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($event->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'event' => 'Acara yang sudah dibatalkan tidak dapat dipublikasikan.',
                ]);
            }

            if ($event->status !== 'draft') {
                throw ValidationException::withMessages([
                    'event' => 'Hanya acara berstatus Draft yang dapat dipublikasikan.',
                ]);
            }

            $tanggalEvent = substr(
                (string) $event->tanggal_event,
                0,
                10
            );

            if ($tanggalEvent < now('Asia/Jakarta')->toDateString()) {
                throw ValidationException::withMessages([
                    'event' => 'Acara dengan tanggal yang sudah lewat tidak dapat dipublikasikan.',
                ]);
            }

            $event->update([
                'status' => 'published',
            ]);
        });

        return redirect()
            ->route('admin.event.index')
            ->with('success', 'Acara berhasil dipublikasikan.');

    } catch (ValidationException $e) {
        throw $e;
    }
}

    // Menampilkan formulir tambah acara
    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.event.create', compact('kategoris'));
    }

    // Menampilkan formulir edit acara
    public function edit($id)
    {
        $event = Event::with('images')->findOrFail($id);
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view(
            'admin.event.edit',
            compact('event', 'kategoris')
        );
    }

    // Menyimpan acara baru beserta jenis tiket
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_event' => ['required', 'string', 'max:150'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'deskripsi' => ['required', 'string'],
            'tanggal_event' => ['required', 'date'],
            'waktu_mulai' => ['required'],
            'waktu_selesai' => ['required', 'after:waktu_mulai'],
            'lokasi' => ['required', 'string', 'max:255'],
            'penyelenggara' => ['required', 'string', 'max:150'],
            'syarat_ketentuan' => ['nullable', 'string'],

            'poster' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'galeri' => ['nullable', 'array'],
            'galeri.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'jenis_tiket' => ['required', 'array', 'min:1'],
            'jenis_tiket.*.nama_tiket' => [
                'required',
                'string',
                'max:100',
            ],
            'jenis_tiket.*.harga' => [
                'required',
                'numeric',
                'min:0',
            ],
            'jenis_tiket.*.kuota' => [
                'required',
                'integer',
                'min:1',
            ],
            'jenis_tiket.*.waktu_mulai_jual' => [
                'required',
                'date',
            ],
            'jenis_tiket.*.waktu_akhir_jual' => [
                'required',
                'date',
            ],
            'jenis_tiket.*.maksimal_pembelian' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        // Memastikan waktu akhir penjualan setelah waktu mulai
        foreach ($validated['jenis_tiket'] as $index => $tiket) {
            if (
                strtotime($tiket['waktu_akhir_jual']) <=
                strtotime($tiket['waktu_mulai_jual'])
            ) {
                throw ValidationException::withMessages([
                    "jenis_tiket.$index.waktu_akhir_jual" =>
                        'Waktu akhir penjualan harus setelah waktu mulai penjualan.',
                ]);
            }
        }

        $uploadedFiles = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                &$uploadedFiles
            ) {
                // Simpan poster
                $posterPath = $request->file('poster')
                    ->store('poster-event', 'public');

                $uploadedFiles[] = $posterPath;

                // Simpan informasi acara
                $event = Event::create([
                    'kategori_id' => $validated['kategori_id'],
                    'user_id' => $request->user()->id,
                    'nama_event' => $validated['nama_event'],
                    'deskripsi' => $validated['deskripsi'],
                    'poster' => $posterPath,
                    'tanggal_event' => $validated['tanggal_event'],
                    'waktu_mulai' => $validated['waktu_mulai'],
                    'waktu_selesai' => $validated['waktu_selesai'],
                    'lokasi' => $validated['lokasi'],
                    'penyelenggara' => $validated['penyelenggara'],
                    'syarat_ketentuan' =>
                        $validated['syarat_ketentuan'] ?? null,
                    'status' => 'draft',
                ]);

                // Simpan foto galeri
                if ($request->hasFile('galeri')) {
                    foreach ($request->file('galeri') as $gambar) {
                        $path = $gambar->store(
                            'galeri-event',
                            'public'
                        );

                        $uploadedFiles[] = $path;

                        $event->images()->create([
                            'image_path' => $path,
                        ]);
                    }
                }

                // Simpan jenis tiket
                foreach ($validated['jenis_tiket'] as $tiket) {
                    $event->jenisTiket()->create([
                        'nama_tiket' => $tiket['nama_tiket'],
                        'harga' => $tiket['harga'],
                        'kuota' => $tiket['kuota'],
                        'kuota_tersedia' => $tiket['kuota'],
                        'waktu_mulai_jual' =>
                            $tiket['waktu_mulai_jual'],
                        'waktu_akhir_jual' =>
                            $tiket['waktu_akhir_jual'],
                        'maksimal_pembelian' =>
                            $tiket['maksimal_pembelian'],
                    ]);
                }
            });
        } catch (Throwable $e) {
            foreach ($uploadedFiles as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.event.index')
            ->with(
                'success',
                'Acara dan jenis tiket berhasil ditambahkan sebagai Draft.'
            );
    }

    // Memperbarui data acara
    public function update(Request $request, $id)
    {
        $event = Event::with('images')->findOrFail($id);

        $validated = $request->validate([
            'nama_event' => ['required', 'string', 'max:150'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'deskripsi' => ['required', 'string'],
            'tanggal_event' => ['required', 'date'],
            'waktu_mulai' => ['required'],
            'waktu_selesai' => ['required', 'after:waktu_mulai'],
            'lokasi' => ['required', 'string', 'max:255'],
            'penyelenggara' => ['required', 'string', 'max:150'],
            'syarat_ketentuan' => ['nullable', 'string'],

            'poster' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'galeri' => ['nullable', 'array'],
            'galeri.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $posterLama = $event->poster;
        $uploadedFiles = [];

        try {
            DB::transaction(function () use (
                $request,
                $event,
                &$validated,
                &$uploadedFiles
            ) {
                // Ganti poster jika ada file baru
                if ($request->hasFile('poster')) {
                    $posterBaru = $request->file('poster')
                        ->store('poster-event', 'public');

                    $uploadedFiles[] = $posterBaru;
                    $validated['poster'] = $posterBaru;
                }

                $event->update($validated);

                // Tambahkan foto galeri baru
                if ($request->hasFile('galeri')) {
                    foreach ($request->file('galeri') as $gambar) {
                        $path = $gambar->store(
                            'galeri-event',
                            'public'
                        );

                        $uploadedFiles[] = $path;

                        $event->images()->create([
                            'image_path' => $path,
                        ]);
                    }
                }
            });
        } catch (Throwable $e) {
            foreach ($uploadedFiles as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        // Hapus poster lama setelah perubahan berhasil
        if ($request->hasFile('poster') && $posterLama) {
            Storage::disk('public')->delete($posterLama);
        }

        return redirect()
            ->route('admin.event.index')
            ->with('success', 'Data acara berhasil diperbarui.');
    }

    // Membatalkan acara dan memproses refund pembayaran berhasil
    public function cancel($id, RefundService $refundService)
    {
        try {
            $hasil = DB::transaction(function () use ($id) {
                $event = Event::whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($event->status === 'cancelled') {
                    throw ValidationException::withMessages([
                        'event' => 'Acara sudah dibatalkan sebelumnya.',
                    ]);
                }

                // Acara published yang tanggalnya sudah lewat tidak dapat dibatalkan
                $tanggalEvent = substr(
                    (string) $event->tanggal_event,
                    0,
                    10
                );

                if (
                    $event->status === 'published' &&
                    $tanggalEvent < now('Asia/Jakarta')->toDateString()
                ) {
                    throw ValidationException::withMessages([
                        'event' =>
                            'Acara yang sudah diselenggarakan tidak dapat dibatalkan.',
                    ]);
                }

                // Kunci seluruh pemesanan milik acara
                $pemesananList = Pemesanan::where('event_id', $event->id)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                $pemesananIds = $pemesananList->pluck('id');

                // Ambil pembayaran berhasil untuk diproses refund
                $pembayaranIds = Pembayaran::whereIn(
                    'pemesanan_id',
                    $pemesananIds
                )
                    ->where('status_pembayaran', 'success')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->pluck('id')
                    ->all();

                /*
                 * Kembalikan kuota hanya untuk pemesanan pending.
                 * Pemesanan kedaluwarsa sudah mengembalikan kuota
                 * melalui perintah bookings:expire.
                 */
                foreach ($pemesananList as $pemesanan) {
                    if ($pemesanan->status !== 'pending') {
                        continue;
                    }

                    $details = $pemesanan->detailPemesanan()
                        ->orderBy('jenis_tiket_id')
                        ->get();

                    foreach ($details as $detail) {
                        $jenisTiket = $detail->jenisTiket()
                            ->lockForUpdate()
                            ->first();

                        if (!$jenisTiket) {
                            continue;
                        }

                        $kuotaBaru = min(
                            $jenisTiket->kuota,
                            $jenisTiket->kuota_tersedia + $detail->jumlah
                        );

                        $jenisTiket->update([
                            'kuota_tersedia' => $kuotaBaru,
                        ]);
                    }

                    $pemesanan->update([
                        'status' => 'dibatalkan',
                    ]);
                }

                // Batalkan seluruh tiket yang sudah diterbitkan
                if ($pemesananIds->isNotEmpty()) {
                    Tiket::whereHas(
                        'detailPemesanan',
                        function ($query) use ($pemesananIds) {
                            $query->whereIn(
                                'pemesanan_id',
                                $pemesananIds
                            );
                        }
                    )->where('status', 'aktif')
                        ->update([
                            'status' => 'dibatalkan',
                        ]);
                }

                // Ubah status acara menjadi cancelled
                $event->update([
                    'status' => 'cancelled',
                ]);

                return [
                    'nama_event' => $event->nama_event,
                    'pembayaran_ids' => $pembayaranIds,
                ];
            });

            // Proses refund di luar transaksi database
            $berhasilDiajukan = 0;
            $gagalDiajukan = 0;

            foreach ($hasil['pembayaran_ids'] as $pembayaranId) {
                try {
                    $pembayaran = Pembayaran::findOrFail(
                        $pembayaranId
                    );

                    $refundService->ajukanRefund(
                        $pembayaran,
                        'Acara dibatalkan oleh admin EventSpace.'
                    );

                    $berhasilDiajukan++;
                } catch (Throwable $e) {
                    $gagalDiajukan++;

                    Log::error(
                        'Refund pembatalan acara gagal diajukan.',
                        [
                            'event_id' => $id,
                            'pembayaran_id' => $pembayaranId,
                            'error' => $e->getMessage(),
                        ]
                    );
                }
            }

            if ($gagalDiajukan > 0) {
                return redirect()
                    ->route('admin.event.index')
                    ->with(
                        'warning',
                        "Acara berhasil dibatalkan. {$berhasilDiajukan} refund berhasil diproses dan {$gagalDiajukan} mengalami kendala."
                    );
            }

            return redirect()
                ->route('admin.event.index')
                ->with(
                    'success',
                    "Acara {$hasil['nama_event']} berhasil dibatalkan. {$berhasilDiajukan} refund telah diproses."
                );

        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('Pembatalan acara gagal.', [
                'event_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.event.index')
                ->with(
                    'error',
                    'Pembatalan acara gagal diproses. Silakan periksa log aplikasi.'
                );
        }
    }

    // Menghapus acara
    public function destroy($id)
    {
        $event = Event::with('images')->findOrFail($id);

        // Acara yang sudah memiliki pemesanan tidak boleh dihapus
        if ($event->pemesanan()->exists()) {
            return redirect()
                ->route('admin.event.index')
                ->with(
                    'error',
                    'Acara tidak dapat dihapus karena sudah memiliki pemesanan.'
                );
        }

        // Kumpulkan file poster dan galeri
        $filePaths = collect([$event->poster])
            ->merge($event->images->pluck('image_path'))
            ->filter()
            ->unique()
            ->values()
            ->all();

        // Hapus data terkait sebelum menghapus acara
        DB::transaction(function () use ($event) {
            $event->jenisTiket()->delete();
            $event->images()->delete();
            $event->delete();
        });

        // Hapus file hanya setelah transaksi berhasil
        foreach ($filePaths as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->route('admin.event.index')
            ->with('success', 'Acara berhasil dihapus.');
    }

    // Menghapus satu foto galeri acara
    public function destroyImage($imageId)
    {
        $image = EventImage::findOrFail($imageId);

        $eventId = $image->event_id;
        $imagePath = $image->image_path;

        DB::transaction(function () use ($image) {
            $image->delete();
        });

        Storage::disk('public')->delete($imagePath);

        return redirect()
            ->route('admin.event.edit', $eventId)
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
