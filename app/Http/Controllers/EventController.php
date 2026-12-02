<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Kategori;
use App\Models\EventImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    // Menampilkan daftar acara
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

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $events = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.event.index', compact('events'));
    }

  
    // Memperbarui data acara
    public function update(Request $request, $id)
    {
        $event = Event::with('images')->findOrFail($id);

        $validated = $request->validate([
            'nama_event' => 'required|string|max:150',
            'kategori_id' => 'required|exists:kategori,id',
            'deskripsi' => 'required|string',
            'tanggal_event' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required|after:waktu_mulai',
            'lokasi' => 'required|string|max:255',
            'penyelenggara' => 'required|string|max:150',
            'syarat_ketentuan' => 'nullable|string',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'galeri' => 'nullable|array',
            'galeri.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $posterLama = $event->poster;
        $posterBaru = null;

        if ($request->hasFile('poster')) {
            $posterBaru = $request->file('poster')
                ->store('poster-event', 'public');

            $validated['poster'] = $posterBaru;
        }

        try {
            DB::transaction(function () use ($request, $event, $validated) {
                $event->update($validated);

                if ($request->hasFile('galeri')) {
                    foreach ($request->file('galeri') as $gambar) {
                        $path = $gambar->store('galeri-event', 'public');

                        $event->images()->create([
                            'image_path' => $path,
                        ]);
                    }
                }
            });
        } catch (\Throwable $e) {
            if ($posterBaru) {
                Storage::disk('public')->delete($posterBaru);
            }

            throw $e;
        }

        if ($posterBaru && $posterLama) {
            Storage::disk('public')->delete($posterLama);
        }

        return redirect()
            ->route('admin.event.index')
            ->with('success', 'Data acara berhasil diperbarui.');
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

            return view('admin.event.edit', compact('event', 'kategoris'));
        }

   
    // Menyimpan acara baru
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
            'poster' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'galeri' => ['nullable', 'array'],
            'galeri.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $uploadedFiles = [];

        try {
            DB::transaction(function () use ($request, $validated, &$uploadedFiles) {
                $posterPath = $request->file('poster')
                    ->store('poster-event', 'public');

                $uploadedFiles[] = $posterPath;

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
                    'syarat_ketentuan' => $validated['syarat_ketentuan'] ?? null,
                    'status' => 'draft',
                ]);

                if ($request->hasFile('galeri')) {
                    foreach ($request->file('galeri') as $gambar) {
                        $path = $gambar->store('galeri-event', 'public');

                        $uploadedFiles[] = $path;

                        EventImage::create([
                            'event_id' => $event->id,
                            'image_path' => $path,
                        ]);
                    }
                }
            });
        } catch (\Throwable $e) {
            foreach ($uploadedFiles as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.event.index')
            ->with('success', 'Acara berhasil ditambahkan sebagai Draft.');
        }

    // Menghapus acara
    public function destroy($id)
    {
        $event = Event::with('images')->findOrFail($id);

        if ($event->pemesanan()->exists()) {
            return redirect()
                ->route('admin.event.index')
                ->with('error', 'Acara tidak dapat dihapus karena sudah memiliki pemesanan.');
        }

        $filePaths = collect([$event->poster])
            ->merge($event->images->pluck('image_path'))
            ->filter()
            ->unique();

        DB::transaction(function () use ($event) {
            $event->delete();
        });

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
