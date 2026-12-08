<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\JenisTiket;
use App\Models\Tiket;
use App\Models\Notifikasi;
use App\Services\RefundService;
use Carbon\Carbon;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Transaction;
use Throwable;

class PembayaranController extends Controller
{
    public function __construct(
        private RefundService $refundService
    ) {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$clientKey = config('services.midtrans.client_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = (bool) config('services.midtrans.is_sanitized');
        Config::$is3ds = true;
    }


/**
 * Memeriksa keaslian notifikasi Midtrans.
 */
private function verifikasiSignature(array $data): bool
{
    $signatureKey = config('services.midtrans.signature_key');

    if (
        empty($signatureKey) ||
        empty($data['order_id']) ||
        empty($data['status_code']) ||
        !isset($data['gross_amount']) ||
        empty($data['signature_key'])
    ) {
        return false;
    }

    $signature = hash(
        'sha512',
        $data['order_id'] .
        $data['status_code'] .
        $data['gross_amount'] .
        $signatureKey
    );

    return hash_equals($signature, $data['signature_key']);
}


    /**
     * Mengubah settlement_time GMT+7 menjadi UTC.
     */
    private function waktuSettlement(array $data): Carbon
    {
        $settlementTime = $data['settlement_time'] ?? null;

        if (empty($settlementTime)) {
            $status = Transaction::status($data['order_id']);
            $statusData = $this->responseToArray($status);
            $settlementTime = $statusData['settlement_time'] ?? null;
        }

        if (empty($settlementTime)) {
            throw new \RuntimeException(
                'Waktu settlement tidak tersedia dari Midtrans.'
            );
        }

        return Carbon::createFromFormat(
            'Y-m-d H:i:s',
            $settlementTime,
            'Asia/Jakarta'
        )->utc();
    }

    /**
     * Mengubah respons SDK Midtrans menjadi array.
     */
    private function responseToArray($response): array
    {
        return json_decode(json_encode($response), true) ?? [];
    }

    /**
     * Mengembalikan kuota tiket setelah pemesanan dibatalkan.
     */
    private function kembalikanKuota(Pemesanan $pemesanan): void
    {
        $details = $pemesanan->detailPemesanan()
            ->orderBy('jenis_tiket_id')
            ->get();

        foreach ($details as $detail) {
            $jenisTiket = JenisTiket::whereKey($detail->jenis_tiket_id)
                ->lockForUpdate()
                ->first();

            if (!$jenisTiket) {
                throw new \RuntimeException(
                    'Jenis tiket tidak ditemukan saat pengembalian kuota.'
                );
            }

            $kuotaBaru = min(
                $jenisTiket->kuota,
                $jenisTiket->kuota_tersedia + $detail->jumlah
            );

            $jenisTiket->update([
                'kuota_tersedia' => $kuotaBaru,
            ]);
        }
    }

    /**
     * Mengambil kembali kuota untuk settlement sebelum tenggat.
     */
    private function ambilKembaliKuota(Pemesanan $pemesanan): bool
    {
        $details = $pemesanan->detailPemesanan()
            ->orderBy('jenis_tiket_id')
            ->get();

        $jenisTiketList = [];

        foreach ($details as $detail) {
            $jenisTiket = JenisTiket::whereKey($detail->jenis_tiket_id)
                ->lockForUpdate()
                ->first();

            if (
                !$jenisTiket ||
                $jenisTiket->kuota_tersedia < $detail->jumlah
            ) {
                return false;
            }

            $jenisTiketList[] = [
                'jenis_tiket' => $jenisTiket,
                'jumlah' => $detail->jumlah,
            ];
        }

        foreach ($jenisTiketList as $item) {
            $item['jenis_tiket']->decrement(
                'kuota_tersedia',
                $item['jumlah']
            );
        }

        return true;
    }

    /**
     * Membuat QR Code SVG untuk satu tiket.
     */
    private function buatQrCode(string $kodeTiket): string
    {
        $qrCode = new QrCode(
            data: $kodeTiket,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10
        );

        $writer = new SvgWriter();
        $result = $writer->write($qrCode);

        $path = 'qrcode-tiket/' . $kodeTiket . '.svg';

        Storage::disk('public')->put(
            $path,
            $result->getString()
        );

        return $path;
    }

    /**
     * Menerbitkan satu e-ticket untuk setiap unit tiket.
     */
    private function terbitkanTiket(Pemesanan $pemesanan): void
    {
        $details = $pemesanan->detailPemesanan;

        foreach ($details as $detail) {
            $namaPemegang = $detail->nama_pemegang_tiket;

            if (
                !is_array($namaPemegang) ||
                count($namaPemegang) !== (int) $detail->jumlah
            ) {
                throw new \RuntimeException(
                    'Data nama pemegang tiket tidak sesuai dengan jumlah tiket.'
                );
            }

            foreach ($namaPemegang as $nama) {
                $kodeTiket = 'EVT-' . Str::upper(Str::random(20));
                $qrPath = $this->buatQrCode($kodeTiket);

                Tiket::create([
                    'detail_pemesanan_id' => $detail->id,
                    'kode_tiket' => $kodeTiket,
                    'nama_pemegang' => trim($nama),
                    'qr_code_path' => $qrPath,
                    'status' => 'aktif',
                    'waktu_diterbitkan' => now(),
                ]);
            }
        }
    }

    /**
     * Membuat notifikasi pembayaran.
     */
    private function buatNotifikasi(
        Pemesanan $pemesanan,
        string $judul,
        string $pesan,
        string $tipe
    ): void {
        Notifikasi::create([
            'user_id' => $pemesanan->user_id,
            'judul' => $judul,
            'pesan' => $pesan,
            'tipe' => $tipe,
            'tautan' => '/peserta/tiket',
        ]);
    }

    /**
     * Memproses notifikasi pembayaran dari Midtrans.
     */
    public function handleNotification(Request $request)
    {
        $data = $request->all();


        if (!$this->verifikasiSignature($data)) {
            Log::warning('Signature notifikasi Midtrans tidak valid.');

            return response()->json([
                'message' => 'Invalid signature.',
            ], 403);
        }

        if (
            empty($data['order_id']) ||
            empty($data['transaction_status'])
        ) {
            return response()->json([
                'message' => 'Incomplete notification data.',
            ], 422);
        }

        try {
            $orderId = $data['order_id'];
            $transactionStatus = $data['transaction_status'];

            $pembayaranAwal = Pembayaran::where(
                'order_id_midtrans',
                $orderId
            )->first();

            if (!$pembayaranAwal) {
                Log::warning('Pembayaran tidak ditemukan.', [
                    'order_id' => $orderId,
                ]);

                return response()->json([
                    'message' => 'Payment not found.',
                ], 404);
            }

            /*
             * Data simulasi tidak diproses melalui webhook Midtrans.
             */
            if ($this->refundService->isSimulasi($pembayaranAwal)) {
                Log::warning(
                    'Webhook Midtrans diabaikan untuk pembayaran simulasi.',
                    ['order_id' => $orderId]
                );

                return response()->json([
                    'message' => 'Simulation payment ignored.',
                ], 200);
            }

            $settlementAt = null;

            if ($transactionStatus === 'settlement') {
                $settlementAt = $this->waktuSettlement($data);
            }

            /*
             * Untuk notifikasi refund, ambil data terbaru dari Status API.
             */
            $refundsMidtrans = [];

            if (in_array(
                $transactionStatus,
                ['refund', 'partial_refund'],
                true
            )) {
                $statusRefund = Transaction::status($orderId);
                $statusRefundData = $this->responseToArray($statusRefund);
                $refundsMidtrans = $statusRefundData['refunds'] ?? [];

                if (!is_array($refundsMidtrans)) {
                    throw new \RuntimeException(
                        'Format daftar refund dari Midtrans tidak valid.'
                    );
                }
            }

            $hasil = DB::transaction(function () use (
                $data,
                $orderId,
                $transactionStatus,
                $pembayaranAwal,
                $settlementAt,
                $refundsMidtrans
            ) {
                $pemesanan = Pemesanan::whereKey(
                    $pembayaranAwal->pemesanan_id
                )->lockForUpdate()->firstOrFail();

                $pembayaran = Pembayaran::whereKey(
                    $pembayaranAwal->id
                )->lockForUpdate()->firstOrFail();

                /*
                 * Validasi nominal transaksi.
                 */
                if (
                    !isset($data['gross_amount']) ||
                    !is_numeric($data['gross_amount']) ||
                    (float) $data['gross_amount'] <= 0
                ) {
                    throw new \RuntimeException(
                        'Nominal pembayaran dari Midtrans tidak valid.'
                    );
                }

                $nominalMidtrans = (int) round(
                    (float) $data['gross_amount'] * 100
                );

                $nominalDatabase = (int) round(
                    (float) $pembayaran->jumlah_pembayaran * 100
                );

                if ($nominalMidtrans !== $nominalDatabase) {
                    throw new \RuntimeException(
                        'Nominal pembayaran Midtrans tidak sesuai.'
                    );
                }

                /*
                 * Simpan informasi notifikasi Midtrans.
                 */
                $pembayaran->update([
                    'transaction_id_midtrans' =>
                        $data['transaction_id']
                        ?? $pembayaran->transaction_id_midtrans,
                    'status_transaksi_midtrans' => $transactionStatus,
                    'respons_midtrans' => $data,
                ]);

                /*
                 * Proses notifikasi refund.
                 */
                if (in_array(
                    $transactionStatus,
                    ['refund', 'partial_refund'],
                    true
                )) {
                    $refundDitemukan = $this->refundService
                        ->perbaruiStatusRefund(
                            $pembayaran,
                            $refundsMidtrans
                        );

                    if (!$refundDitemukan) {
                        Log::warning(
                            'Notifikasi refund diterima, tetapi refund_key EventSpace belum ditemukan.',
                            [
                                'order_id' => $orderId,
                                'pembayaran_id' => $pembayaran->id,
                            ]
                        );
                    }

                    return [
                        'action' => 'done',
                    ];
                }

                /*
                 * Cegah notifikasi berulang menerbitkan tiket lagi.
                 */
                if (
                    $pembayaran->status_pembayaran === 'success' &&
                    $pemesanan->status === 'dibayar'
                ) {
                    return [
                        'action' => 'done',
                    ];
                }

                /*
                 * Transaksi masih menunggu pembayaran.
                 */
                if ($transactionStatus === 'pending') {
                    return [
                        'action' => 'done',
                    ];
                }

                /*
                 * Transaksi ditolak, dibatalkan, atau kedaluwarsa.
                 */
                if (in_array(
                    $transactionStatus,
                    ['deny', 'cancel', 'expire'],
                    true
                )) {
                    if (
                        $pemesanan->status !== 'pending' ||
                        $pembayaran->status_pembayaran !== 'pending'
                    ) {
                        Log::info(
                            'Notifikasi deny/cancel/expire diabaikan karena status sudah berubah.',
                            [
                                'order_id' => $orderId,
                                'transaction_status' => $transactionStatus,
                                'status_pemesanan' => $pemesanan->status,
                                'status_pembayaran' => $pembayaran->status_pembayaran,
                            ]
                        );

                        return [
                            'action' => 'done',
                        ];
                    }

                    $this->kembalikanKuota($pemesanan);

                    $pemesanan->update([
                        'status' => $transactionStatus === 'expire'
                            ? 'kedaluwarsa'
                            : 'dibatalkan',
                    ]);

                    $pembayaran->update([
                        'status_pembayaran' => $transactionStatus === 'expire'
                            ? 'expired'
                            : 'failed',
                    ]);

                    return [
                        'action' => 'done',
                    ];
                }

                /*
                 * EventSpace memproses pembayaran settlement.
                 */
                if ($transactionStatus !== 'settlement') {
                    return [
                        'action' => 'done',
                    ];
                }

                /*
                 * Jangan menerbitkan tiket jika refund sudah berhasil.
                 */
                if ($pembayaran->status_refund === 'success') {
                    if (in_array(
                        $pemesanan->status,
                        ['pending', 'kedaluwarsa'],
                        true
                    )) {
                        $pemesanan->update([
                            'status' => 'terlambat',
                        ]);
                    }

                    Log::warning(
                        'Settlement diabaikan karena refund sudah berhasil.',
                        [
                            'order_id' => $orderId,
                            'pembayaran_id' => $pembayaran->id,
                        ]
                    );

                    return [
                        'action' => 'done',
                    ];
                }

                if ((string) ($data['status_code'] ?? '') !== '200') {
                    throw new \RuntimeException(
                        'Status code settlement tidak valid.'
                    );
                }

                /*
                 * Jika fraud_status tersedia, hanya ACCEPT yang dilanjutkan.
                 */
                if (
                    isset($data['fraud_status']) &&
                    strtolower((string) $data['fraud_status']) !== 'accept'
                ) {
                    Log::warning(
                        'Settlement belum memenuhi pemeriksaan fraud.',
                        [
                            'order_id' => $orderId,
                            'fraud_status' => $data['fraud_status'],
                        ]
                    );

                    return [
                        'action' => 'done',
                    ];
                }

                $batasWaktu = Carbon::parse(
                    $pemesanan->waktu_kedaluwarsa,
                    'UTC'
                );

                $settlementSebelumTenggat = $settlementAt
                    ->lessThanOrEqualTo($batasWaktu);

                /*
                 * Pembayaran terlambat atau pemesanan sudah dibatalkan.
                 * Tiket tidak diterbitkan dan refund diajukan.
                 */
                if (
                    !$settlementSebelumTenggat ||
                    in_array(
                        $pemesanan->status,
                        ['dibatalkan', 'terlambat'],
                        true
                    )
                ) {
                    if ($pemesanan->status === 'pending') {
                        $this->kembalikanKuota($pemesanan);
                    }

                    $pemesanan->update([
                        'status' => 'terlambat',
                    ]);

                    $pembayaran->update([
                        'status_pembayaran' => 'late',
                        'waktu_pembayaran' => $settlementAt,
                    ]);

                    $perluRefund = $pembayaran->status_refund !== 'success';

                    if ($perluRefund) {
                        $pembayaran->update([
                            'status_refund' => 'processing',
                        ]);
                    }

                    return [
                        'action' => $perluRefund ? 'refund' : 'done',
                        'pembayaran_id' => $pembayaran->id,
                    ];
                }

                /*
                 * Settlement terjadi sebelum tenggat, tetapi scheduler
                 * sudah mengembalikan kuota. Ambil kuota kembali.
                 */
                if ($pemesanan->status === 'kedaluwarsa') {
                    $berhasil = $this->ambilKembaliKuota($pemesanan);

                    if (!$berhasil) {
                        $pemesanan->update([
                            'status' => 'terlambat',
                        ]);

                        $pembayaran->update([
                            'status_pembayaran' => 'late',
                            'waktu_pembayaran' => $settlementAt,
                            'status_refund' => 'processing',
                        ]);

                        return [
                            'action' => 'refund',
                            'pembayaran_id' => $pembayaran->id,
                        ];
                    }
                } elseif ($pemesanan->status !== 'pending') {
                    $pemesanan->update([
                        'status' => 'terlambat',
                    ]);

                    $pembayaran->update([
                        'status_pembayaran' => 'late',
                        'status_refund' => 'processing',
                        'waktu_pembayaran' => $settlementAt,
                    ]);

                    return [
                        'action' => 'refund',
                        'pembayaran_id' => $pembayaran->id,
                    ];
                }

                /*
                 * Periksa jumlah tiket yang sudah diterbitkan.
                 */
                $pemesanan->load('detailPemesanan');

                $jumlahSeharusnya = $pemesanan->detailPemesanan
                    ->sum('jumlah');

                $jumlahSudahTerbit = Tiket::whereHas(
                    'detailPemesanan',
                    function ($query) use ($pemesanan) {
                        $query->where(
                            'pemesanan_id',
                            $pemesanan->id
                        );
                    }
                )->count();

                if ($jumlahSudahTerbit > 0) {
                    if ($jumlahSudahTerbit !== $jumlahSeharusnya) {
                        throw new \RuntimeException(
                            'Jumlah e-ticket yang sudah terbit tidak sesuai.'
                        );
                    }
                } else {
                    $this->terbitkanTiket($pemesanan);
                }

                /*
                 * Tandai pemesanan berhasil.
                 */
                $pemesanan->update([
                    'status' => 'dibayar',
                ]);

                $pembayaran->update([
                    'status_pembayaran' => 'success',
                    'waktu_pembayaran' => $settlementAt,
                ]);

                $this->buatNotifikasi(
                    $pemesanan,
                    'Pembayaran Berhasil',
                    'Pembayaran Anda berhasil. E-ticket sudah diterbitkan.',
                    'pembayaran_berhasil'
                );

                return [
                    'action' => 'done',
                ];
            });

            /*
             * Refund dijalankan di luar transaksi database.
             */
            if ($hasil['action'] === 'refund') {
                $pembayaran = Pembayaran::findOrFail(
                    $hasil['pembayaran_id']
                );

                $this->refundService->ajukanRefund(
                    $pembayaran,
                    'Pembayaran terlambat atau pemesanan tidak dapat dipenuhi.'
                );
            }

            Log::info('Notifikasi Midtrans selesai diproses.', [
                'order_id' => $orderId,
                'transaction_status' => $transactionStatus,
            ]);

            return response()->json([
                'message' => 'Notification processed.',
            ], 200);

        } catch (Throwable $e) {
            Log::error('Pemrosesan webhook Midtrans gagal.', [
                'order_id' => $data['order_id'] ?? null,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Notification processing failed.',
            ], 500);
        }
    }
}
