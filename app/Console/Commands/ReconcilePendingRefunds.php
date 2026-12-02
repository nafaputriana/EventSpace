<?php

namespace App\Console\Commands;

use App\Models\Pembayaran;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Transaction;
use Throwable;

class ReconcilePendingRefunds extends Command
{
    protected $signature = 'refunds:reconcile';

    protected $description = 'Memeriksa kembali status refund yang masih tertunda di Midtrans.';

    public function handle(): int
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$clientKey = config('services.midtrans.client_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = (bool) config('services.midtrans.is_sanitized');

        $diperiksa = 0;
        $berhasil = 0;
        $bermasalah = 0;

        Pembayaran::whereIn('status_refund', ['pending', 'processing'])
            ->whereNotNull('order_id_midtrans')
            ->orderBy('id')
            ->chunkById(100, function ($pembayaranList) use (
                &$diperiksa,
                &$berhasil,
                &$bermasalah
            ) {
                foreach ($pembayaranList as $pembayaran) {
                    $diperiksa++;

                    $refundKey = 'EVSREF-' . substr(
                        hash('sha256', $pembayaran->order_id_midtrans),
                        0,
                        24
                    );

                    $lockKey = 'eventspace:midtrans-refund:' . $refundKey;

                    try {
                        Cache::lock($lockKey, 600)->block(15, function () use (
                            $pembayaran,
                            $refundKey,
                            &$berhasil,
                            &$bermasalah
                        ) {
                            $pembayaranTerkini = Pembayaran::find(
                                $pembayaran->id
                            );

                            if (
                                !$pembayaranTerkini ||
                                !in_array(
                                    $pembayaranTerkini->status_refund,
                                    ['pending', 'processing'],
                                    true
                                )
                            ) {
                                return;
                            }

                            $response = Transaction::status(
                                $pembayaranTerkini->order_id_midtrans
                            );

                            $statusData = json_decode(
                                json_encode($response),
                                true
                            ) ?? [];

                            if (!is_array($statusData)) {
                                throw new \RuntimeException(
                                    'Format respons Status API Midtrans tidak valid.'
                                );
                            }

                            $refunds = $statusData['refunds'] ?? [];

                            if (!is_array($refunds)) {
                                throw new \RuntimeException(
                                    'Format daftar refund dari Midtrans tidak valid.'
                                );
                            }

                            $refundDitemukan = null;

                            foreach ($refunds as $refund) {
                                if (
                                    is_array($refund) &&
                                    ($refund['refund_key'] ?? null) === $refundKey
                                ) {
                                    $refundDitemukan = $refund;
                                    break;
                                }
                            }

                            if ($refundDitemukan === null) {
                                $bermasalah++;

                                Log::warning(
                                    'Refund EventSpace belum ditemukan di Status API Midtrans.',
                                    [
                                        'order_id' => $pembayaranTerkini->order_id_midtrans,
                                        'refund_key' => $refundKey,
                                    ]
                                );

                                return;
                            }

                            if (
                                !isset($refundDitemukan['refund_amount']) ||
                                !is_numeric($refundDitemukan['refund_amount'])
                            ) {
                                throw new \RuntimeException(
                                    'Nominal refund dari Midtrans tidak valid.'
                                );
                            }

                            $jumlahRefund = (int) round(
                                (float) $refundDitemukan['refund_amount'] * 100
                            );

                            $jumlahSeharusnya = (int) round(
                                (float) $pembayaranTerkini->jumlah_pembayaran * 100
                            );

                            if (
                                $jumlahSeharusnya <= 0 ||
                                $jumlahRefund < 0
                            ) {
                                throw new \RuntimeException(
                                    'Nominal pembayaran atau refund tidak valid.'
                                );
                            }

                            $bankConfirmedAt =
                                $refundDitemukan['bank_confirmed_at'] ?? null;

                            $refundPenuh = $jumlahRefund >= $jumlahSeharusnya;

                            $sudahDikonfirmasi = is_string($bankConfirmedAt)
                                && trim($bankConfirmedAt) !== '';

                            $dataUpdate = [
                                'jumlah_refund' => $jumlahRefund / 100,
                                'refund_id_midtrans' =>
                                    $refundDitemukan['refund_chargeback_id']
                                    ?? $pembayaranTerkini->refund_id_midtrans,
                                'status_refund' =>
                                    $refundPenuh && $sudahDikonfirmasi
                                        ? 'success'
                                        : 'pending',
                            ];

                            if ($sudahDikonfirmasi) {
                                $dataUpdate['waktu_refund'] = Carbon::parse(
                                    $bankConfirmedAt,
                                    'Asia/Jakarta'
                                )->utc();
                            }

                            $statusBerhasil = DB::transaction(function () use (
                                $pembayaranTerkini,
                                $dataUpdate
                            ) {
                                $pembayaranTerkunci = Pembayaran::whereKey(
                                    $pembayaranTerkini->id
                                )
                                    ->lockForUpdate()
                                    ->firstOrFail();

                                if (
                                    $pembayaranTerkunci->status_refund === 'success'
                                ) {
                                    return false;
                                }

                                $pembayaranTerkunci->update($dataUpdate);

                                return $dataUpdate['status_refund'] === 'success';
                            });

                            if ($statusBerhasil) {
                                $berhasil++;

                                Log::info(
                                    'Refund EventSpace telah dikonfirmasi Midtrans.',
                                    [
                                        'order_id' => $pembayaranTerkini->order_id_midtrans,
                                        'refund_key' => $refundKey,
                                        'jumlah_refund' => $jumlahRefund / 100,
                                    ]
                                );
                            } else {
                                Log::info(
                                    'Refund masih menunggu konfirmasi atau nominal belum penuh.',
                                    [
                                        'order_id' => $pembayaranTerkini->order_id_midtrans,
                                        'jumlah_refund' => $jumlahRefund / 100,
                                        'jumlah_seharusnya' => $jumlahSeharusnya / 100,
                                        'bank_confirmed_at' => $bankConfirmedAt,
                                    ]
                                );
                            }
                        });

                    } catch (Throwable $e) {
                        $bermasalah++;

                        Log::error(
                            'Pemeriksaan ulang refund gagal.',
                            [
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

        $this->info("Refund diperiksa: {$diperiksa}");
        $this->info("Refund terkonfirmasi: {$berhasil}");
        $this->info("Pemeriksaan bermasalah: {$bermasalah}");

        Log::info('Pemeriksaan ulang refund selesai.', [
            'diperiksa' => $diperiksa,
            'berhasil' => $berhasil,
            'bermasalah' => $bermasalah,
        ]);

        return $bermasalah > 0
            ? self::FAILURE
            : self::SUCCESS;
    }
}
