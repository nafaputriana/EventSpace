<?php

namespace App\Console\Commands;

use App\Models\Pembayaran;
use App\Services\RefundService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Midtrans\Transaction;
use RuntimeException;
use Throwable;

class ReconcilePendingRefunds extends Command
{
    protected $signature = 'refunds:reconcile';

    protected $description = 'Memeriksa dan mencoba kembali refund yang masih processing melalui Midtrans.';

    public function handle(RefundService $refundService): int
    {
        $diperiksa = 0;
        $berhasil = 0;
        $diajukanUlang = 0;
        $bermasalah = 0;
        $dilewatiSimulasi = 0;

        Pembayaran::where('status_refund', 'processing')
            ->whereNotNull('order_id_midtrans')
            ->orderBy('id')
            ->chunkById(100, function ($pembayaranList) use (
                $refundService,
                &$diperiksa,
                &$berhasil,
                &$diajukanUlang,
                &$bermasalah,
                &$dilewatiSimulasi
            ) {
                foreach ($pembayaranList as $pembayaran) {
                    $perluAjukanUlang = false;

                    try {
                        $pembayaran->refresh();

                        if ($pembayaran->status_refund !== 'processing') {
                            continue;
                        }

                        // Pembayaran simulasi tidak dikirim ke Midtrans.
                        if ($refundService->isSimulasi($pembayaran)) {
                            $dilewatiSimulasi++;
                            continue;
                        }

                        $diperiksa++;

                        $refundKey = 'EVSREF-' . substr(
                            hash(
                                'sha256',
                                $pembayaran->order_id_midtrans
                            ),
                            0,
                            24
                        );

                        $lockKey = 'eventspace:midtrans-refund:' . $refundKey;

                        /*
                         * Periksa status Midtrans menggunakan lock.
                         * Lock harus dilepaskan sebelum ajukanRefund()
                         * dipanggil karena service tersebut memakai lock
                         * dengan kunci yang sama.
                         */
                        Cache::lock($lockKey, 600)->block(
                            15,
                          function () use (
                            $pembayaran,
                            $refundService,
                            $refundKey,
                            &$perluAjukanUlang,
                            &$berhasil
                        ) {
                                $pembayaranTerkini = Pembayaran::find(
                                    $pembayaran->id
                                );

                                if (
                                    !$pembayaranTerkini ||
                                    $pembayaranTerkini->status_refund !== 'processing'
                                ) {
                                    return;
                                }

                                if ($refundService->isSimulasi($pembayaranTerkini)) {
                                    return;
                                }

                                $response = Transaction::status(
                                    $pembayaranTerkini->order_id_midtrans
                                );

                                if (is_array($response)) {
                                    $statusData = $response;
                                } elseif (is_object($response)) {
                                    $statusData = json_decode(
                                        json_encode($response),
                                        true
                                    ) ?? [];
                                } else {
                                    throw new RuntimeException(
                                        'Format respons Status API Midtrans tidak valid.'
                                    );
                                }

                                $refunds = $statusData['refunds'] ?? [];

                                if (!is_array($refunds)) {
                                    throw new RuntimeException(
                                        'Format daftar refund Midtrans tidak valid.'
                                    );
                                }

                                /*
                                 * Periksa apakah refund dengan refund_key
                                 * EventSpace sudah tercatat di Midtrans.
                                 */
                                $refundDitemukan = false;

                                foreach ($refunds as $refund) {
                                    if (
                                        is_array($refund) &&
                                        ($refund['refund_key'] ?? null) === $refundKey
                                    ) {
                                        $refundDitemukan = true;
                                        break;
                                    }
                                }

                                if (!$refundDitemukan) {
                                    $perluAjukanUlang = true;

                                    Log::warning(
                                        'Refund belum ditemukan di Status API Midtrans. Akan dicoba diajukan ulang.',
                                        [
                                            'pembayaran_id' => $pembayaranTerkini->id,
                                            'order_id' => $pembayaranTerkini->order_id_midtrans,
                                            'refund_key' => $refundKey,
                                        ]
                                    );

                                    return;
                                }

                                /*
                                 * Refund sudah ditemukan.
                                 * Gunakan satu fungsi yang sama untuk
                                 * memvalidasi nominal dan konfirmasi bank.
                                 */
                                $ditemukan = $refundService->perbaruiStatusRefund(
                                    $pembayaranTerkini,
                                    $refunds
                                );

                                if (!$ditemukan) {
                                    throw new RuntimeException(
                                        'Refund ditemukan tetapi gagal diproses.'
                                    );
                                }

                                $pembayaranTerkini->refresh();

                                if ($pembayaranTerkini->status_refund === 'success') {
                                    $berhasil++;

                                    Log::info(
                                        'Refund EventSpace telah dikonfirmasi Midtrans.',
                                        [
                                            'pembayaran_id' => $pembayaranTerkini->id,
                                            'order_id' => $pembayaranTerkini->order_id_midtrans,
                                            'refund_key' => $refundKey,
                                        ]
                                    );
                                } else {
                                    Log::info(
                                        'Refund masih menunggu konfirmasi Midtrans.',
                                        [
                                            'pembayaran_id' => $pembayaranTerkini->id,
                                            'order_id' => $pembayaranTerkini->order_id_midtrans,
                                            'refund_key' => $refundKey,
                                        ]
                                    );
                                }
                            }
                        );

                        /*
                         * Penting:
                         * Bagian ini berjalan setelah cache lock pemeriksaan
                         * dilepaskan. ajukanRefund() akan memperoleh lock
                         * yang sama dan memeriksa Status API sekali lagi.
                         */
                        if ($perluAjukanUlang) {
                            $pembayaran->refresh();

                            if (
                                $pembayaran->status_refund === 'processing' &&
                                !$refundService->isSimulasi($pembayaran)
                            ) {
                                $refundService->ajukanRefund(
                                    $pembayaran,
                                    'Pengajuan ulang refund melalui rekonsiliasi EventSpace.'
                                );

                                $diajukanUlang++;

                                Log::info(
                                    'Proses pengajuan ulang refund telah dijalankan.',
                                    [
                                        'pembayaran_id' => $pembayaran->id,
                                        'order_id' => $pembayaran->order_id_midtrans,
                                        'refund_key' => $refundKey,
                                    ]
                                );
                            }
                        }
                    } catch (Throwable $e) {
                        $bermasalah++;

                        /*
                         * Jangan mengubah status menjadi failed hanya
                         * karena gangguan koneksi atau API.
                         */
                        Log::error(
                            'Pemeriksaan ulang refund gagal.',
                            [
                                'pembayaran_id' => $pembayaran->id,
                                'order_id' => $pembayaran->order_id_midtrans,
                                'error' => $e->getMessage(),
                            ]
                        );

                        $this->warn(
                            'Gagal memeriksa refund untuk: '
                            . $pembayaran->order_id_midtrans
                        );
                    }
                }
            });

        $this->newLine();
        $this->info("Refund diperiksa: {$diperiksa}");
        $this->info("Refund terkonfirmasi: {$berhasil}");
        $this->info("Pengajuan ulang dijalankan: {$diajukanUlang}");
        $this->info("Pembayaran simulasi dilewati: {$dilewatiSimulasi}");
        $this->info("Pemeriksaan bermasalah: {$bermasalah}");

        Log::info('Pemeriksaan ulang refund selesai.', [
            'diperiksa' => $diperiksa,
            'berhasil' => $berhasil,
            'diajukan_ulang' => $diajukanUlang,
            'dilewati_simulasi' => $dilewatiSimulasi,
            'bermasalah' => $bermasalah,
        ]);

        return $bermasalah > 0
            ? self::FAILURE
            : self::SUCCESS;
    }
}
