<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Event;
use App\Models\JenisTiket;
use App\Models\Pemesanan;
use App\Models\DetailPemesanan;
use App\Models\Pembayaran;
use App\Models\Tiket;
use App\Models\Notifikasi;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
use RuntimeException;

class EventSpaceSimulationSeeder extends Seeder
{
    private const JUMLAH_PESERTA_SIMULASI = 250;
    private const JUMLAH_TRANSAKSI_HISTORIS = 490;
    private const JUMLAH_PENDING = 5;

    private const EVENT_SUMMER_DANCE = 'Summer Dance Festival';
    private const EVENT_BUSINESS_TALK = 'Business Talk Series';

    private array $fileQrYangDibuat = [];

    public function run(): void
    {
        $this->pastikanDataSiap();

        try {
            DB::transaction(function () {
                $this->buatPeserta();
                $this->buatTransaksiHistoris();
                $this->buatTransaksiPending();
                $this->verifikasiHasilSeeder();
            });
        } catch (\Throwable $exception) {
            if (!empty($this->fileQrYangDibuat)) {
                Storage::disk('public')->delete(
                    $this->fileQrYangDibuat
                );
            }

            throw $exception;
        }

        $this->command->info(
            'Seeder simulasi EventSpace berhasil dibuat.'
        );
    }

    /**
     * Memastikan database memiliki data dasar yang sesuai
     * dan belum pernah menerima transaksi simulasi.
     */
    private function pastikanDataSiap(): void
    {
        if (User::count() !== 4) {
            throw new RuntimeException(
                'Jumlah akun awal harus tepat 4. Seeder dibatalkan.'
            );
        }

        if (DB::table('kategori')->count() !== 6) {
            throw new RuntimeException(
                'Jumlah kategori harus tepat 6.'
            );
        }

        if (Event::count() !== 36) {
            throw new RuntimeException(
                'Jumlah acara harus tepat 36.'
            );
        }

        if (JenisTiket::count() !== 72) {
            throw new RuntimeException(
                'Jumlah jenis tiket harus tepat 72.'
            );
        }

        foreach ([
            'pemesanan',
            'pembayaran',
            'detail_pemesanan',
            'tiket',
        ] as $tabel) {
            if (DB::table($tabel)->exists()) {
                throw new RuntimeException(
                    "Tabel {$tabel} sudah berisi data. Seeder dibatalkan."
                );
            }
        }

        $eventSummer = Event::where(
            'nama_event',
            self::EVENT_SUMMER_DANCE
        )->first();

        $eventBusiness = Event::where(
            'nama_event',
            self::EVENT_BUSINESS_TALK
        )->first();

        if (
            !$eventSummer ||
            $eventSummer->status !== 'cancelled' ||
            !$eventBusiness ||
            $eventBusiness->status !== 'cancelled'
        ) {
            throw new RuntimeException(
                'Data kedua acara cancelled tidak sesuai rancangan.'
            );
        }
    }

    /**
     * Membuat 250 akun peserta simulasi.
     */
    private function buatPeserta(): void
    {
        $namaDepan = [
            'Andini', 'Rizky', 'Citra', 'Fajar', 'Nabila',
            'Dimas', 'Salsa', 'Reza', 'Tiara', 'Bagas',
            'Putri', 'Ardi', 'Nadia', 'Rafi', 'Maya',
            'Ilham', 'Dewi', 'Farhan', 'Aulia', 'Yoga',
            'Intan', 'Aditya', 'Siti', 'Bima', 'Anisa',
            'Rangga', 'Laras', 'Dian', 'Galih', 'Vina',
            'Raka', 'Melati', 'Fikri', 'Nanda', 'Ayu',
        ];

        $namaBelakang = [
            'Putri', 'Ramadhan', 'Maharani', 'Nugraha', 'Safitri',
            'Pratama', 'Amelia', 'Firmansyah', 'Anindya', 'Saputra',
            'Permata', 'Kurniawan', 'Anggraini', 'Maulana', 'Lestari',
            'Akbar', 'Rahma', 'Prasetyo', 'Wijaya', 'Hidayat',
            'Puspita', 'Setiawan', 'Permadi', 'Wulandari', 'Santoso',
            'Utami', 'Maulida', 'Pangestu', 'Sari', 'Kusuma',
        ];

        $nomorTeleponTerpakai = [];

        for (
            $i = 1;
            $i <= self::JUMLAH_PESERTA_SIMULASI;
            $i++
        ) {
            $nama = $namaDepan[array_rand($namaDepan)]
                . ' '
                . $namaBelakang[array_rand($namaBelakang)];

            $nomorEmail = $i;

            do {
                $email = Str::slug($nama, '.') . '.'
                    . str_pad(
                        $nomorEmail,
                        3,
                        '0',
                        STR_PAD_LEFT
                    )
                    . '@gmail.com';

                $nomorEmail++;
            } while (User::where('email', $email)->exists());

            do {
                $telepon = '08' . random_int(
                    1000000000,
                    9999999999
                );
            } while (
                isset($nomorTeleponTerpakai[$telepon]) ||
                User::where('phone', $telepon)->exists()
            );

            $nomorTeleponTerpakai[$telepon] = true;

            User::create([
                'name' => $nama,
                'email' => $email,
                'password' => 'Peserta123!',
                'phone' => $telepon,
                'role' => 'peserta',
                'is_active' => true,
            ]);
        }
    }

    /**
     * Membuat 490 transaksi historis.
     */
    private function buatTransaksiHistoris(): void
    {
        $rencanaBulanan = [
            [
                'bulan' => '2025-12',
                'jumlah' => 38,
                'event' => [
                    'Soundwave Music Festival',
                    'Year End Creative Market',
                ],
            ],
            [
                'bulan' => '2026-01',
                'jumlah' => 42,
                'event' => [
                    'Digital Business Summit',
                    'New Year Career Expo',
                ],
            ],
            [
                'bulan' => '2026-02',
                'jumlah' => 35,
                'event' => [
                    'Creative Skills Workshop',
                    "Valentine's Art Festival",
                ],
            ],
            [
                'bulan' => '2026-03',
                'jumlah' => 40,
                'event' => [
                    'Jakarta Fun Run',
                    'Youth Leadership Seminar',
                ],
            ],
            [
                'bulan' => '2026-04',
                'jumlah' => 46,
                'event' => [
                    'Tech Innovation Expo',
                    'Digital Creator Meetup',
                ],
            ],
            [
                'bulan' => '2026-05',
                'jumlah' => 37,
                'event' => [
                    'Culinary Festival',
                    'Startup Networking Day',
                ],
            ],
            [
                'bulan' => '2026-06',
                'jumlah' => 43,
                'event' => [
                    'Education Fair',
                    'Photography Workshop',
                ],
            ],
            [
                'bulan' => '2026-07',
                'jumlah' => 39,
                'event' => [
                    'Summer Music Fest',
                    'Business Growth Conference',
                ],
            ],
            [
                'bulan' => '2026-08',
                'jumlah' => 36,
                'event' => [
                    'Independence Art Festival',
                    'National Tech Meetup',
                ],
            ],
            [
                'bulan' => '2026-09',
                'jumlah' => 45,
                'event' => [
                    'Digital Marketing Forum',
                    'Campus Career Expo',
                ],
            ],
            [
                'bulan' => '2026-10',
                'jumlah' => 48,
                'event' => [
                    'Creative Design Week',
                    'Startup Innovation Expo',
                ],
            ],
            [
                'bulan' => '2026-11',
                'jumlah' => 41,
                'event' => [
                    'Indonesia Music Showcase',
                    'Entrepreneur Festival',
                ],
            ],
        ];

        $statusTambahan = array_merge(
            array_fill(0, 303, 'dibayar'),
            array_fill(0, 73, 'dibatalkan'),
            array_fill(0, 49, 'kedaluwarsa')
        );

        shuffle($statusTambahan);

        $peserta = User::where('role', 'peserta')
            ->where('is_active', true)
            ->get();

        if ($peserta->count() < 2) {
            throw new RuntimeException(
                'Peserta aktif tidak mencukupi.'
            );
        }

        $nomorStatus = 0;

        foreach ($rencanaBulanan as $rencana) {
            $bulan = $rencana['bulan'];
            $jumlah = $rencana['jumlah'];
            $namaEvent = $rencana['event'];

            $this->command->info(
                "Membuat transaksi bulan {$bulan}..."
            );

            for ($i = 1; $i <= $jumlah; $i++) {
                if ($bulan === '2026-08' && $i <= 30) {
                    $event = Event::where(
                        'nama_event',
                        self::EVENT_SUMMER_DANCE
                    )->firstOrFail();

                    $status = 'dibayar';
                } elseif ($bulan === '2026-09' && $i <= 35) {
                    $event = Event::where(
                        'nama_event',
                        self::EVENT_BUSINESS_TALK
                    )->firstOrFail();

                    $status = 'dibayar';
                } else {
                    $event = Event::whereIn(
                        'nama_event',
                        $namaEvent
                    )->get()->random();

                    $status = $statusTambahan[$nomorStatus];
                    $nomorStatus++;
                }

                $this->buatSatuTransaksi(
                    $event,
                    $peserta,
                    $bulan,
                    $i,
                    $status
                );
            }
        }

        if (
            $nomorStatus !==
            self::JUMLAH_TRANSAKSI_HISTORIS - 65
        ) {
            throw new RuntimeException(
                'Jumlah pembagian status transaksi tidak sesuai.'
            );
        }
    }

    /**
     * Membuat satu transaksi historis beserta detail,
     * pembayaran, tiket, dan notifikasinya.
     */
    private function buatSatuTransaksi(
        Event $event,
        $peserta,
        string $bulan,
        int $nomorBulan,
        string $status
    ): void {
        $tanggalEvent = Carbon::parse(
            $event->tanggal_event,
            'Asia/Jakarta'
        );

        $tanggalPemesanan = Carbon::create(
            (int) substr($bulan, 0, 4),
            (int) substr($bulan, 5, 2),
            random_int(1, $tanggalEvent->day - 1),
            random_int(8, 20),
            random_int(0, 59),
            random_int(0, 59),
            'Asia/Jakarta'
        );

        $pemesan = $peserta->random();
        $jumlahTiket = random_int(1, 2);

        $jenisTiket = $this->pilihJenisTiket(
            $event,
            $jumlahTiket,
            $status === 'dibayar'
        );

        $totalHarga = (float) $jenisTiket->harga
            * $jumlahTiket;

        $pemegang = $peserta->random($jumlahTiket)
            ->pluck('name')
            ->values()
            ->all();

        $waktuKedaluwarsa = $tanggalPemesanan->copy()
            ->addMinutes(15);

        $waktuPembayaran = $status === 'dibayar'
            ? $tanggalPemesanan->copy()->addMinutes(
                random_int(3, 12)
            )
            : null;

        $kodeBulan = str_replace('-', '', $bulan);

        $kode = 'PSN-SIM-EVS-'
            . $kodeBulan
            . '-'
            . str_pad($nomorBulan, 4, '0', STR_PAD_LEFT);

        $orderId = 'SIM-EVS-'
            . $kodeBulan
            . '-'
            . str_pad($nomorBulan, 4, '0', STR_PAD_LEFT);

        $pemesanan = Pemesanan::create([
            'user_id' => $pemesan->id,
            'event_id' => $event->id,
            'kode_pemesanan' => $kode,
            'nama_peserta' => $pemesan->name,
            'nama_event' => $event->nama_event,
            'tanggal_event' => $event->tanggal_event,
            'waktu_mulai' => $event->waktu_mulai,
            'waktu_selesai' => $event->waktu_selesai,
            'lokasi_event' => $event->lokasi,
            'total_harga' => $totalHarga,
            'status' => $status,
            'waktu_kedaluwarsa' => $waktuKedaluwarsa,
        ]);

        $this->aturWaktu($pemesanan, $tanggalPemesanan);

        $detail = DetailPemesanan::create([
            'pemesanan_id' => $pemesanan->id,
            'jenis_tiket_id' => $jenisTiket->id,
            'nama_tiket' => $jenisTiket->nama_tiket,
            'harga_tiket' => $jenisTiket->harga,
            'jumlah' => $jumlahTiket,
            'subtotal' => $totalHarga,
            'nama_pemegang_tiket' => $pemegang,
        ]);

        $this->aturWaktu($detail, $tanggalPemesanan);

        $statusPembayaran = match ($status) {
            'dibayar' => 'success',
            'dibatalkan' => 'failed',
            'kedaluwarsa' => 'expired',
            default => throw new RuntimeException(
                'Status transaksi tidak dikenal.'
            ),
        };

        $statusTransaksi = match ($status) {
            'dibayar' => 'settlement',
            'dibatalkan' => random_int(0, 1) === 0
                ? 'cancel'
                : 'deny',
            'kedaluwarsa' => 'expire',
            default => throw new RuntimeException(
                'Status transaksi tidak dikenal.'
            ),
        };

        $pembayaran = Pembayaran::create([
            'pemesanan_id' => $pemesanan->id,
            'order_id_midtrans' => $orderId,
            'transaction_id_midtrans' => null,
            'metode_pembayaran' => 'qris',
            'jumlah_pembayaran' => $totalHarga,
            'status_pembayaran' => $statusPembayaran,
            'status_transaksi_midtrans' => $statusTransaksi,
            'qr_code_url' => null,
            'snap_token' => null,
            'payment_url' => null,
            'waktu_pembayaran' => $waktuPembayaran,
            'refund_id_midtrans' => null,
            'jumlah_refund' => 0,
            'status_refund' => null,
            'waktu_refund' => null,
            'respons_midtrans' => [
                'simulation' => true,
                'transaction_status' => $statusTransaksi,
                'fraud_status' => $status === 'dibayar'
                    ? 'accept'
                    : null,
            ],
        ]);

        $this->aturWaktu(
            $pembayaran,
            $waktuPembayaran ?? $tanggalPemesanan
        );

        if ($status === 'dibayar') {
            $this->kurangiKuota(
                $jenisTiket,
                $jumlahTiket
            );

            $this->terbitkanTiket(
                $detail,
                $pemegang,
                $waktuPembayaran
            );

            $notifikasi = Notifikasi::create([
                'user_id' => $pemesan->id,
                'judul' => 'Pembayaran Berhasil',
                'pesan' => 'Pembayaran Anda berhasil. E-ticket sudah diterbitkan.',
                'tipe' => 'pembayaran_berhasil',
                'tautan' => '/peserta/tiket',
            ]);

            $this->aturWaktu(
                $notifikasi,
                $waktuPembayaran
            );
        }
    }

    /**
     * Memilih jenis tiket yang sesuai dengan kebutuhan kuota.
     */
    private function pilihJenisTiket(
        Event $event,
        int $jumlahTiket,
        bool $butuhKuota
    ): JenisTiket {
        $query = JenisTiket::where(
            'event_id',
            $event->id
        );

        if ($butuhKuota) {
            $query->where(
                'kuota_tersedia',
                '>=',
                $jumlahTiket
            );
        }

        $jenisTiket = $query->get();

        if ($jenisTiket->isEmpty()) {
            throw new RuntimeException(
                "Kuota tiket tidak mencukupi untuk acara {$event->nama_event}."
            );
        }

        return $jenisTiket->random();
    }

    /**
     * Mengurangi kuota dengan pemeriksaan agar tidak minus.
     */
    private function kurangiKuota(
        JenisTiket $jenisTiket,
        int $jumlah
    ): void {
        $berhasil = JenisTiket::where(
            'id',
            $jenisTiket->id
        )
            ->where('kuota_tersedia', '>=', $jumlah)
            ->decrement('kuota_tersedia', $jumlah);

        if ($berhasil !== 1) {
            throw new RuntimeException(
                "Gagal mengurangi kuota tiket ID {$jenisTiket->id}."
            );
        }
    }

    /**
     * Membuat lima transaksi pending pada acara mendatang.
     */
    private function buatTransaksiPending(): void
    {
        $peserta = User::where('role', 'peserta')
            ->where('is_active', true)
            ->get();

        $daftarEventMendatang = [
            'Winter Music Night',
            'Digital Marketing Conference',
            'Creative Design Workshop',
            'Startup Innovation Day',
            'Jakarta Sports Festival',
            'Art & Culture Exhibition',
        ];

        $waktuPesan = Carbon::now(
            config('app.timezone')
        );

        for (
            $i = 1;
            $i <= self::JUMLAH_PENDING;
            $i++
        ) {
            $event = Event::whereIn(
                'nama_event',
                $daftarEventMendatang
            )->get()->random();

            $pemesan = $peserta->random();
            $jumlahTiket = random_int(1, 2);

            $jenisTiket = $this->pilihJenisTiket(
                $event,
                $jumlahTiket,
                true
            );

            $totalHarga = (float) $jenisTiket->harga
                * $jumlahTiket;

            $pemegang = $peserta->random($jumlahTiket)
                ->pluck('name')
                ->values()
                ->all();

            $waktuKedaluwarsa = $waktuPesan->copy()
                ->addMinutes(15);

            $kode = 'PSN-SIM-EVS-PENDING-'
                . str_pad($i, 3, '0', STR_PAD_LEFT);

            $orderId = 'SIM-EVS-PENDING-'
                . str_pad($i, 3, '0', STR_PAD_LEFT);

            $pemesanan = Pemesanan::create([
                'user_id' => $pemesan->id,
                'event_id' => $event->id,
                'kode_pemesanan' => $kode,
                'nama_peserta' => $pemesan->name,
                'nama_event' => $event->nama_event,
                'tanggal_event' => $event->tanggal_event,
                'waktu_mulai' => $event->waktu_mulai,
                'waktu_selesai' => $event->waktu_selesai,
                'lokasi_event' => $event->lokasi,
                'total_harga' => $totalHarga,
                'status' => 'pending',
                'waktu_kedaluwarsa' => $waktuKedaluwarsa,
            ]);

            $this->aturWaktu($pemesanan, $waktuPesan);

            $detail = DetailPemesanan::create([
                'pemesanan_id' => $pemesanan->id,
                'jenis_tiket_id' => $jenisTiket->id,
                'nama_tiket' => $jenisTiket->nama_tiket,
                'harga_tiket' => $jenisTiket->harga,
                'jumlah' => $jumlahTiket,
                'subtotal' => $totalHarga,
                'nama_pemegang_tiket' => $pemegang,
            ]);

            $this->aturWaktu($detail, $waktuPesan);

            $pembayaran = Pembayaran::create([
                'pemesanan_id' => $pemesanan->id,
                'order_id_midtrans' => $orderId,
                'transaction_id_midtrans' => null,
                'metode_pembayaran' => 'qris',
                'jumlah_pembayaran' => $totalHarga,
                'status_pembayaran' => 'pending',
                'status_transaksi_midtrans' => 'pending',
                'qr_code_url' => null,
                'snap_token' => null,
                'payment_url' => null,
                'waktu_pembayaran' => null,
                'refund_id_midtrans' => null,
                'jumlah_refund' => 0,
                'status_refund' => null,
                'waktu_refund' => null,
                'respons_midtrans' => [
                    'simulation' => true,
                    'transaction_status' => 'pending',
                ],
            ]);

            $this->aturWaktu($pembayaran, $waktuPesan);

            $this->kurangiKuota(
                $jenisTiket,
                $jumlahTiket
            );
        }
    }

    /**
     * Menerbitkan e-ticket beserta QR Code SVG.
     */
    private function terbitkanTiket(
        DetailPemesanan $detail,
        array $namaPemegang,
        Carbon $waktuTerbit
    ): void {
        foreach ($namaPemegang as $nama) {
            $kodeTiket = 'EVT-SIM-'
                . Str::upper(Str::random(20));

            $qrCode = new QrCode(
                data: $kodeTiket,
                encoding: new Encoding('UTF-8'),
                errorCorrectionLevel: ErrorCorrectionLevel::High,
                size: 300,
                margin: 10
            );

            $writer = new SvgWriter();
            $hasilQr = $writer->write($qrCode);

            $pathQr = 'qrcode-tiket/'
                . $kodeTiket
                . '.svg';

            $this->fileQrYangDibuat[] = $pathQr;

            $berhasilSimpan = Storage::disk('public')->put(
                $pathQr,
                $hasilQr->getString()
            );

            if (!$berhasilSimpan) {
                throw new RuntimeException(
                    "Gagal menyimpan file QR Code: {$pathQr}"
                );
            }

            $tiket = Tiket::create([
                'detail_pemesanan_id' => $detail->id,
                'kode_tiket' => $kodeTiket,
                'nama_pemegang' => trim($nama),
                'qr_code_path' => $pathQr,
                'status' => 'aktif',
                'waktu_diterbitkan' => $waktuTerbit,
            ]);

            $this->aturWaktu(
                $tiket,
                $waktuTerbit
            );
        }
    }

    /**
     * Memastikan hasil akhir sesuai rancangan.
     */
    private function verifikasiHasilSeeder(): void
    {
        $jumlahPengguna = User::count();
        $jumlahPesanan = Pemesanan::count();

        $dibayar = Pemesanan::where(
            'status',
            'dibayar'
        )->count();

        $dibatalkan = Pemesanan::where(
            'status',
            'dibatalkan'
        )->count();

        $kedaluwarsa = Pemesanan::where(
            'status',
            'kedaluwarsa'
        )->count();

        $pending = Pemesanan::where(
            'status',
            'pending'
        )->count();

        $jumlahPembayaran = Pembayaran::count();
        $jumlahDetail = DetailPemesanan::count();

        $pembayaranSuccess = Pembayaran::where(
            'status_pembayaran',
            'success'
        )->count();

        $pembayaranFailed = Pembayaran::where(
            'status_pembayaran',
            'failed'
        )->count();

        $pembayaranExpired = Pembayaran::where(
            'status_pembayaran',
            'expired'
        )->count();

        $pembayaranPending = Pembayaran::where(
            'status_pembayaran',
            'pending'
        )->count();

        $summerDance = Pemesanan::whereHas(
            'event',
            function ($query) {
                $query->where(
                    'nama_event',
                    self::EVENT_SUMMER_DANCE
                );
            }
        )->where('status', 'dibayar')->count();

        $businessTalk = Pemesanan::whereHas(
            'event',
            function ($query) {
                $query->where(
                    'nama_event',
                    self::EVENT_BUSINESS_TALK
                );
            }
        )->where('status', 'dibayar')->count();

        $pembayaranSummerDance = Pembayaran::where(
            'status_pembayaran',
            'success'
        )->whereHas(
            'pemesanan.event',
            function ($query) {
                $query->where(
                    'nama_event',
                    self::EVENT_SUMMER_DANCE
                );
            }
        )->count();

        $pembayaranBusinessTalk = Pembayaran::where(
            'status_pembayaran',
            'success'
        )->whereHas(
            'pemesanan.event',
            function ($query) {
                $query->where(
                    'nama_event',
                    self::EVENT_BUSINESS_TALK
                );
            }
        )->count();

        $tiketDibayar = (int) DetailPemesanan::whereHas(
            'pemesanan',
            function ($query) {
                $query->where('status', 'dibayar');
            }
        )->sum('jumlah');

        $jumlahTiketTerbit = Tiket::count();

        $jumlahTiketAktif = Tiket::where(
            'status',
            'aktif'
        )->count();

$this->command->table(
    ['Pemeriksaan', 'Hasil aktual', 'Target'],
    [
        ['Jumlah pengguna', $jumlahPengguna, 254],
        ['Jumlah pemesanan', $jumlahPesanan, 495],
        ['Pemesanan dibayar', $dibayar, 368],
        ['Pemesanan dibatalkan', $dibatalkan, 73],
        ['Pemesanan kedaluwarsa', $kedaluwarsa, 49],
        ['Pemesanan pending', $pending, 5],
        ['Jumlah pembayaran', $jumlahPembayaran, 495],
        ['Jumlah detail', $jumlahDetail, 495],
        ['Pembayaran success', $pembayaranSuccess, 368],
        ['Pembayaran failed', $pembayaranFailed, 73],
        ['Pembayaran expired', $pembayaranExpired, 49],
        ['Pembayaran pending', $pembayaranPending, 5],
        ['Summer Dance', $summerDance, 30],
        ['Business Talk', $businessTalk, 35],
        ['Pembayaran Summer Dance', $pembayaranSummerDance, 30],
        ['Pembayaran Business Talk', $pembayaranBusinessTalk, 35],
        ['Tiket dari pemesanan dibayar', $tiketDibayar, 'Sama dengan tiket terbit'],
        ['Jumlah tiket terbit', $jumlahTiketTerbit, 'Sesuai jumlah tiket dibayar'],
        ['Jumlah tiket aktif', $jumlahTiketAktif, 'Sama dengan tiket terbit'],
    ]
);


        if (
            $jumlahPengguna !== 254 ||
            $jumlahPesanan !== 495 ||
            $dibayar !== 368 ||
            $dibatalkan !== 73 ||
            $kedaluwarsa !== 49 ||
            $pending !== 5 ||
            $jumlahPembayaran !== 495 ||
            $jumlahDetail !== 495 ||
            $pembayaranSuccess !== 368 ||
            $pembayaranFailed !== 73 ||
            $pembayaranExpired !== 49 ||
            $pembayaranPending !== 5 ||
            $summerDance !== 30 ||
            $businessTalk !== 35 ||
            $pembayaranSummerDance !== 30 ||
            $pembayaranBusinessTalk !== 35 ||
            $tiketDibayar !== $jumlahTiketTerbit ||
            $jumlahTiketAktif !== $jumlahTiketTerbit
        ) {
            throw new RuntimeException(
                'Verifikasi hasil simulasi gagal. Transaksi database dibatalkan.'
            );
        }

        $this->command->info(
            'Verifikasi berhasil: 254 akun, '
            . '495 pemesanan, 495 pembayaran, '
            . '495 detail, dan '
            . $jumlahTiketTerbit
            . ' e-ticket aktif.'
        );
    }

    /**
     * Mengatur waktu created_at dan updated_at.
     */
    private function aturWaktu(
        $model,
        Carbon $waktu
    ): void {
        $model->forceFill([
            'created_at' => $waktu,
            'updated_at' => $waktu,
        ])->save();
    }
}
