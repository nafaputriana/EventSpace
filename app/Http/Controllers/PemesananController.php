<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\JenisTiket;
use App\Models\Pemesanan;
use App\Models\DetailPemesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Midtrans\Config;
use Midtrans\Snap;
use Throwable;

class PemesananController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$clientKey = config('services.midtrans.client_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = (bool) config('services.midtrans.is_sanitized');
        Config::$is3ds = true;
    }

    /**
     * Menampilkan halaman checkout peserta.
     */
    public function create($eventId)
    {
        $event = Event::with('kategori')
            ->where('status', 'published')
            ->whereDate('tanggal_event', '>=', now()->toDateString())
            ->findOrFail($eventId);

        $jenisTiket = $event->jenisTiket()
            ->where('kuota_tersedia', '>', 0)
            ->where('waktu_mulai_jual', '<=', now())
            ->where('waktu_akhir_jual', '>=', now())
            ->orderBy('harga')
            ->get();

        return view('peserta.pemesanan.create', compact(
            'event',
            'jenisTiket'
        ));
    }

    /**
     * Menyimpan pemesanan, menahan kuota,
     * kemudian membuat transaksi Midtrans di luar transaksi database.
     */
    public function store(Request $request, $eventId)
    {
        $validated = $request->validate([
            'jumlah_tiket' => [
                'required',
                'array',
            ],
            'jumlah_tiket.*' => [
                'required',
                'integer',
                'min:0',
            ],
            'nama_pemegang' => [
                'nullable',
                'array',
            ],
            'nama_pemegang.*' => [
                'nullable',
                'array',
            ],
            'nama_pemegang.*.*' => [
                'required',
                'string',
                'max:150',
            ],
        ]);

        $jumlahTiket = collect($validated['jumlah_tiket'])
            ->filter(fn ($jumlah) => (int) $jumlah > 0);

        if ($jumlahTiket->isEmpty()) {
            throw ValidationException::withMessages([
                'jumlah_tiket' => 'Pilih minimal satu tiket.',
            ]);
        }

        // Periksa nama setiap pemegang tiket.
        foreach ($jumlahTiket as $ticketId => $jumlah) {
            $namaPemegang = $validated['nama_pemegang'][$ticketId] ?? [];

            if (
                !is_array($namaPemegang) ||
                count($namaPemegang) !== (int) $jumlah
            ) {
                throw ValidationException::withMessages([
                    'nama_pemegang' => 'Jumlah nama pemegang harus sesuai dengan jumlah tiket yang dipilih.',
                ]);
            }

            foreach ($namaPemegang as $nama) {
                if (!is_string($nama) || trim($nama) === '') {
                    throw ValidationException::withMessages([
                        'nama_pemegang' => 'Nama setiap pemegang tiket wajib diisi.',
                    ]);
                }
            }
        }

        // Pastikan konfigurasi Midtrans tersedia.
        if (
            empty(config('services.midtrans.server_key')) ||
            empty(config('services.midtrans.client_key'))
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'pembayaran' => 'Konfigurasi pembayaran belum lengkap.',
                ]);
        }

        $user = $request->user();

        try {
            /*
             * TAHAP 1
             * Simpan pemesanan, detail, pembayaran, dan tahan kuota.
             * Belum ada komunikasi dengan Midtrans pada tahap ini.
             */
            $dataPemesanan = DB::transaction(function () use (
                $user,
                $eventId,
                $jumlahTiket,
                $validated
            ) {
                $waktuMulaiPembayaran = now();
                $waktuKedaluwarsa = $waktuMulaiPembayaran->copy()->addMinutes(15);

                // Kunci event agar statusnya tidak berubah selama pemesanan.
                $event = Event::where('status', 'published')
                    ->whereDate('tanggal_event', '>=', $waktuMulaiPembayaran->toDateString())
                    ->lockForUpdate()
                    ->findOrFail($eventId);

                $ticketIds = $jumlahTiket->keys()
                    ->map(fn ($id) => (int) $id)
                    ->sort()
                    ->values();

                // Kunci semua jenis tiket yang dipilih.
                $jenisTiket = JenisTiket::where('event_id', $event->id)
                    ->whereIn('id', $ticketIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                if ($jenisTiket->count() !== $ticketIds->count()) {
                    throw ValidationException::withMessages([
                        'jumlah_tiket' => 'Terdapat jenis tiket yang tidak valid.',
                    ]);
                }

                $totalHarga = 0;
                $itemDetails = [];

                // Periksa periode penjualan, kuota, dan batas pembelian.
                foreach ($jumlahTiket as $ticketId => $jumlah) {
                    $ticket = $jenisTiket->get((int) $ticketId);
                    $jumlah = (int) $jumlah;

                    if (
                        $waktuMulaiPembayaran->lt($ticket->waktu_mulai_jual) ||
                        $waktuMulaiPembayaran->gt($ticket->waktu_akhir_jual)
                    ) {
                        throw ValidationException::withMessages([
                            'jumlah_tiket' => 'Periode penjualan salah satu tiket sudah berakhir atau belum dimulai.',
                        ]);
                    }

                    if ($jumlah > $ticket->maksimal_pembelian) {
                        throw ValidationException::withMessages([
                            'jumlah_tiket' => 'Jumlah tiket melebihi batas maksimal pembelian.',
                        ]);
                    }

                    if ($jumlah > $ticket->kuota_tersedia) {
                        throw ValidationException::withMessages([
                            'jumlah_tiket' => 'Kuota salah satu jenis tiket tidak mencukupi.',
                        ]);
                    }

                    $harga = (int) round((float) $ticket->harga);
                    $subtotal = $harga * $jumlah;

                    $totalHarga += $subtotal;

                    $itemDetails[] = [
                        'id' => (string) $ticket->id,
                        'price' => $harga,
                        'quantity' => $jumlah,
                        'name' => Str::limit($ticket->nama_tiket, 50, ''),
                    ];
                }

                if ($totalHarga <= 0) {
                    throw ValidationException::withMessages([
                        'jumlah_tiket' => 'Total pembayaran tidak valid.',
                    ]);
                }

                $kodePemesanan = 'EVS-' .
                    $waktuMulaiPembayaran->format('YmdHis') . '-' .
                    Str::upper(Str::random(5));

                $orderIdMidtrans = 'EVS-' . Str::upper(Str::random(20));

                // Buat pemesanan dengan batas pembayaran 15 menit.
                $pemesanan = Pemesanan::create([
                    'user_id' => $user->id,
                    'event_id' => $event->id,
                    'kode_pemesanan' => $kodePemesanan,
                    'nama_peserta' => $user->name,
                    'nama_event' => $event->nama_event,
                    'tanggal_event' => $event->tanggal_event,
                    'waktu_mulai' => $event->waktu_mulai,
                    'waktu_selesai' => $event->waktu_selesai,
                    'lokasi_event' => $event->lokasi,
                    'total_harga' => $totalHarga,
                    'status' => 'pending',
                    'waktu_kedaluwarsa' => $waktuKedaluwarsa,
                ]);

                // Simpan detail pemesanan dan tahan kuota.
                foreach ($jumlahTiket as $ticketId => $jumlah) {
                    $ticket = $jenisTiket->get((int) $ticketId);
                    $jumlah = (int) $jumlah;
                    $harga = (int) round((float) $ticket->harga);

                    $namaPemegang = array_map(
                        fn ($nama) => trim($nama),
                        $validated['nama_pemegang'][$ticketId]
                    );

                    DetailPemesanan::create([
                        'pemesanan_id' => $pemesanan->id,
                        'jenis_tiket_id' => $ticket->id,
                        'nama_tiket' => $ticket->nama_tiket,
                        'nama_pemegang_tiket' => $namaPemegang,
                        'harga_tiket' => $harga,
                        'jumlah' => $jumlah,
                        'subtotal' => $harga * $jumlah,
                    ]);

                    $ticket->decrement('kuota_tersedia', $jumlah);
                }

                $pembayaran = Pembayaran::create([
                    'pemesanan_id' => $pemesanan->id,
                    'order_id_midtrans' => $orderIdMidtrans,
                    'metode_pembayaran' => 'qris',
                    'jumlah_pembayaran' => $totalHarga,
                    'status_pembayaran' => 'pending',
                    'status_transaksi_midtrans' => 'pending',
                ]);

                return [
                    'pemesanan_id' => $pemesanan->id,
                    'pembayaran_id' => $pembayaran->id,
                    'order_id_midtrans' => $orderIdMidtrans,
                    'total_harga' => $totalHarga,
                    'item_details' => $itemDetails,
                    'waktu_mulai' => $waktuMulaiPembayaran,
                    'waktu_kedaluwarsa' => $waktuKedaluwarsa,
                    'customer_details' => [
                        'first_name' => $user->name,
                        'email' => $user->email,
                        'phone' => $user->phone ?? '',
                    ],
                ];
            });

            /*
             * TAHAP 2
             * Buat transaksi Midtrans setelah transaksi database selesai.
             */
            $params = [
                'transaction_details' => [
                    'order_id' => $dataPemesanan['order_id_midtrans'],
                    'gross_amount' => $dataPemesanan['total_harga'],
                ],
                'item_details' => $dataPemesanan['item_details'],
                'customer_details' => $dataPemesanan['customer_details'],
                'enabled_payments' => [
                    'other_qris',
                ],
                'expiry' => [
                    'start_time' => $dataPemesanan['waktu_mulai']->format('Y-m-d H:i:s O'),
                    'unit' => 'minute',
                    'duration' => 15,
                ],
            ];

            $snapTransaction = Snap::createTransaction($params);

            if (
                empty($snapTransaction->redirect_url) ||
                empty($snapTransaction->token)
            ) {
                throw new \RuntimeException(
                    'Midtrans tidak memberikan token atau URL pembayaran.'
                );
            }

            /*
             * Simpan token dan URL hanya jika pemesanan
             * masih menunggu pembayaran dan belum kedaluwarsa.
             */
            $berhasilMenyimpanUrl = DB::transaction(function () use (
                $dataPemesanan,
                $snapTransaction
            ) {
                $pemesanan = Pemesanan::whereKey($dataPemesanan['pemesanan_id'])
                    ->lockForUpdate()
                    ->first();

                $pembayaran = Pembayaran::whereKey($dataPemesanan['pembayaran_id'])
                    ->lockForUpdate()
                    ->first();

                if (
                    !$pemesanan ||
                    !$pembayaran ||
                    $pemesanan->status !== 'pending' ||
                    $pembayaran->status_pembayaran !== 'pending' ||
                    $pemesanan->waktu_kedaluwarsa <= now()
                ) {
                    return false;
                }

                $pembayaran->update([
                    'snap_token' => $snapTransaction->token,
                    'payment_url' => $snapTransaction->redirect_url,
                ]);

                return true;
            });

            if (!$berhasilMenyimpanUrl) {
                Log::warning('URL Midtrans diterima, tetapi pemesanan sudah tidak aktif.', [
                    'order_id' => $dataPemesanan['order_id_midtrans'],
                ]);

                return redirect()
                    ->route('peserta.tiket.index')
                    ->withErrors([
                        'pembayaran' => 'Batas waktu pemesanan telah berakhir. Silakan lakukan pemesanan kembali jika tiket masih tersedia.',
                    ]);
            }

            return redirect()->away($snapTransaction->redirect_url);

        } catch (ValidationException $e) {
            throw $e;

        } catch (Throwable $e) {
            Log::error('Gagal membuat pemesanan atau transaksi Midtrans.', [
                'event_id' => $eventId,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors([
                    'pembayaran' => 'Pembuatan pembayaran belum berhasil dipastikan. Jika pemesanan sudah tersimpan, kuota akan tetap ditahan maksimal 15 menit dan dikembalikan otomatis jika tidak dibayar. Silakan periksa status pemesanan sebelum mencoba kembali.',
                ]);
        }
    }

}
