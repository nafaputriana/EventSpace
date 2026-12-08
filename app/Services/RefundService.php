<?php

namespace App\Services;

use App\Models\Pembayaran;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Transaction;
use RuntimeException;
use Throwable;

class RefundService
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$clientKey = config('services.midtrans.client_key');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Memeriksa apakah pembayaran merupakan data simulasi.
     */
    public function isSimulasi(Pembayaran $pembayaran): bool
    {
        $respons = $pembayaran->respons_midtrans ?? [];

        return (bool) (
            ($respons['simulation'] ?? false) ||
            ($respons['refund_simulation']['simulation'] ?? false)
        );
    }

    /**
     * Membuat kunci refund yang konsisten.
     */
    private function refundKey(Pembayaran $pembayaran): string
    {
        return 'EVSREF-' . substr(
            hash('sha256', $pembayaran->order_id_midtrans),
            0,
            24
        );
    }

    /**
     * Mengubah respons Midtrans menjadi array.
     */
    private function responseToArray($response): array
    {
        if (is_array($response)) {
            return $response;
        }

        if (is_object($response)) {
            return json_decode(
                json_encode($response),
                true
            ) ?? [];
        }

        return [];
    }

    /**
     * Mencari refund berdasarkan refund_key.
     */
    private function cariRefund(
        array $refunds,
        string $refundKey
    ): ?array {
        foreach ($refunds as $refund) {
            if (
                is_array($refund) &&
                ($refund['refund_key'] ?? null) === $refundKey
            ) {
                return $refund;
            }
        }

        return null;
    }

    /**
     * Memperbarui status refund berdasarkan respons Midtrans.
     */
    public function perbaruiStatusRefund(
        Pembayaran $pembayaran,
        array $refunds
    ): bool {
        $refund = $this->cariRefund(
            $refunds,
            $this->refundKey($pembayaran)
        );

        if (!$refund) {
            return false;
        }

        if (
            !isset($refund['refund_amount']) ||
            !is_numeric($refund['refund_amount'])
        ) {
            throw new RuntimeException(
                'Nominal refund dari Midtrans tidak valid.'
            );
        }

        $jumlahSeharusnya = (float) $pembayaran->jumlah_pembayaran;
        $jumlahRefund = (float) $refund['refund_amount'];

        $bankConfirmedAt = $refund['bank_confirmed_at'] ?? null;

        $refundPenuh = (
            $jumlahSeharusnya > 0 &&
            $jumlahRefund > 0 &&
            abs($jumlahRefund - $jumlahSeharusnya) < 0.01
        );

        $sudahDikonfirmasi = (
            is_string($bankConfirmedAt) &&
            trim($bankConfirmedAt) !== ''
        );

        $berhasil = $refundPenuh && $sudahDikonfirmasi;

        DB::transaction(function () use (
            $pembayaran,
            $refund,
            $jumlahRefund,
            $berhasil,
            $bankConfirmedAt
        ) {
            $terkunci = Pembayaran::whereKey($pembayaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($terkunci->status_refund === 'success') {
                return;
            }

            $respons = $terkunci->respons_midtrans ?? [];
            $respons['refund_confirmation'] = $refund;

            $dataUpdate = [
                'status_refund' => $berhasil
                    ? 'success'
                    : 'processing',
                'jumlah_refund' => $jumlahRefund,
                'refund_id_midtrans' =>
                    $refund['refund_chargeback_id']
                    ?? $refund['refund_id']
                    ?? $terkunci->refund_id_midtrans,
                'respons_midtrans' => $respons,
            ];

            if ($berhasil) {
                $dataUpdate['waktu_refund'] = now();
            }

            $terkunci->update($dataUpdate);
        });

        return true;
    }

    /**
     * Mengajukan refund penuh untuk pembayaran berhasil atau terlambat.
     *
     * Pembayaran simulasi diproses langsung di database.
     * Pembayaran asli diproses melalui Midtrans.
     */
    public function ajukanRefund(
        Pembayaran $pembayaran,
        string $alasan = 'Acara EventSpace dibatalkan.'
    ): void {
        $statusDiizinkan = ['success', 'late'];

        if (!in_array(
            $pembayaran->status_pembayaran,
            $statusDiizinkan,
            true
        )) {
            throw new RuntimeException(
                'Refund hanya dapat diajukan untuk pembayaran berhasil atau terlambat.'
            );
        }

        if ($pembayaran->status_refund === 'success') {
            return;
        }

        if (empty($pembayaran->order_id_midtrans)) {
            throw new RuntimeException(
                'Order ID Midtrans tidak tersedia.'
            );
        }

        $refundKey = $this->refundKey($pembayaran);
        $lockKey = 'eventspace:midtrans-refund:' . $refundKey;

        try {
            Cache::lock($lockKey, 600)->block(
                15,
                function () use (
                    $pembayaran,
                    $refundKey,
                    $alasan,
                    $statusDiizinkan
                ) {
                    $pembayaran = Pembayaran::findOrFail(
                        $pembayaran->id
                    );

                    if ($pembayaran->status_refund === 'success') {
                        return;
                    }

                    if (!in_array(
                        $pembayaran->status_pembayaran,
                        $statusDiizinkan,
                        true
                    )) {
                        throw new RuntimeException(
                            'Status pembayaran tidak memenuhi syarat refund.'
                        );
                    }

                    // Refund simulasi tidak memanggil Midtrans.
                    if ($this->isSimulasi($pembayaran)) {
                        DB::transaction(function () use (
                            $pembayaran,
                            $alasan
                        ) {
                            $terkunci = Pembayaran::whereKey(
                                $pembayaran->id
                            )->lockForUpdate()->firstOrFail();

                            if ($terkunci->status_refund === 'success') {
                                return;
                            }

                            $jumlah = (float) $terkunci->jumlah_pembayaran;

                            if ($jumlah <= 0) {
                                throw new RuntimeException(
                                    'Nominal pembayaran simulasi tidak valid.'
                                );
                            }

                            $respons = $terkunci->respons_midtrans ?? [];

                            $respons['simulation_refund'] = [
                                'status' => 'success',
                                'amount' => $jumlah,
                                'reason' => $alasan,
                                'processed_at' => now()->toISOString(),
                            ];

                            $terkunci->update([
                                'status_refund' => 'success',
                                'jumlah_refund' => $jumlah,
                                'waktu_refund' => now(),
                                'refund_id_midtrans' => null,
                                'respons_midtrans' => $respons,
                            ]);
                        });

                        Log::info('Refund simulasi berhasil.', [
                            'pembayaran_id' => $pembayaran->id,
                            'order_id' => $pembayaran->order_id_midtrans,
                        ]);

                        return;
                    }

                    // Periksa refund yang mungkin sudah diajukan.
                    $statusMidtrans = Transaction::status(
                        $pembayaran->order_id_midtrans
                    );

                    $statusData = $this->responseToArray(
                        $statusMidtrans
                    );

                    $refunds = $statusData['refunds'] ?? [];

                    if (!is_array($refunds)) {
                        throw new RuntimeException(
                            'Format daftar refund Midtrans tidak valid.'
                        );
                    }

                    if ($this->perbaruiStatusRefund(
                        $pembayaran,
                        $refunds
                    )) {
                        return;
                    }

                    $pembayaran->refresh();

                    if ($pembayaran->status_refund === 'success') {
                        return;
                    }

                    // Pastikan nominal refund valid.
                    $jumlahPembayaran = (float) $pembayaran->jumlah_pembayaran;

                    if ($jumlahPembayaran <= 0) {
                        throw new RuntimeException(
                            'Nominal pembayaran untuk refund tidak valid.'
                        );
                    }

                    // Ajukan refund dengan refund_key yang konsisten.
                    $response = Transaction::refund(
                        $pembayaran->order_id_midtrans,
                        [
                            'refund_key' => $refundKey,
                            'amount' => $jumlahPembayaran,
                            'reason' => $alasan,
                        ]
                    );

                    $responseData = $this->responseToArray($response);

                    if (
                        (string) ($responseData['status_code'] ?? '') !== '200'
                    ) {
                        throw new RuntimeException(
                            'Midtrans belum mengonfirmasi penerimaan refund.'
                        );
                    }

                    DB::transaction(function () use (
                        $pembayaran,
                        $responseData
                    ) {
                        $terkunci = Pembayaran::whereKey(
                            $pembayaran->id
                        )->lockForUpdate()->firstOrFail();

                        if ($terkunci->status_refund === 'success') {
                            return;
                        }

                        $respons = $terkunci->respons_midtrans ?? [];
                        $respons['refund_response'] = $responseData;

                        $terkunci->update([
                            'status_refund' => 'processing',
                            'refund_id_midtrans' =>
                                $responseData['refund_chargeback_id']
                                ?? $responseData['refund_id']
                                ?? $terkunci->refund_id_midtrans,
                            'respons_midtrans' => $respons,
                        ]);
                    });

                    Log::info('Permintaan refund dikirim ke Midtrans.', [
                        'pembayaran_id' => $pembayaran->id,
                        'order_id' => $pembayaran->order_id_midtrans,
                        'refund_key' => $refundKey,
                    ]);
                }
            );
        } catch (Throwable $e) {
            try {
                DB::transaction(function () use ($pembayaran) {
                    $terkunci = Pembayaran::whereKey(
                        $pembayaran->id
                    )->lockForUpdate()->first();

                    if (
                        $terkunci &&
                        $terkunci->status_refund !== 'success'
                    ) {
                        $terkunci->update([
                            'status_refund' => 'processing',
                        ]);
                    }
                });
            } catch (Throwable $updateError) {
                Log::error('Gagal memperbarui status refund.', [
                    'pembayaran_id' => $pembayaran->id,
                    'error' => $updateError->getMessage(),
                ]);
            }

            Log::error('Proses refund mengalami kendala.', [
                'pembayaran_id' => $pembayaran->id,
                'order_id' => $pembayaran->order_id_midtrans,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
