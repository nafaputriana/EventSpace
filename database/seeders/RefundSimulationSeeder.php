<?php

namespace Database\Seeders;

use App\Models\Pembayaran;
use App\Models\Tiket;
use App\Services\RefundService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RefundSimulationSeeder extends Seeder
{
    private const EVENT_SUMMER_DANCE = 'Summer Dance Festival';

    private const EVENT_BUSINESS_TALK = 'Business Talk Series';

    public function run(): void
    {
        $refundService = app(RefundService::class);

        $summerDance = $this->ambilPembayaranAcara(
            self::EVENT_SUMMER_DANCE,
            30
        );

        $businessTalk = $this->ambilPembayaranAcara(
            self::EVENT_BUSINESS_TALK,
            35
        );

        $seluruhPembayaran = $summerDance->concat(
            $businessTalk
        );

        $this->pastikanPembayaranSimulasi(
            $seluruhPembayaran
        );

        $this->command->info(
            'Memproses refund Summer Dance Festival...'
        );

        foreach ($summerDance as $pembayaran) {
            $this->prosesRefund(
                $refundService,
                $pembayaran,
                self::EVENT_SUMMER_DANCE
            );
        }

        $this->command->info(
            'Memproses refund Business Talk Series...'
        );

        foreach ($businessTalk as $pembayaran) {
            $this->prosesRefund(
                $refundService,
                $pembayaran,
                self::EVENT_BUSINESS_TALK
            );
        }

        // Ambil ID seluruh pemesanan yang direfund.
        $pemesananIds = $seluruhPembayaran
            ->pluck('pemesanan_id')
            ->unique()
            ->values();

        // Pastikan seluruh refund berhasil sebelum membatalkan tiket.
        $this->verifikasiRefund($seluruhPembayaran);

        // Menyamakan proses simulasi dengan pembatalan acara di aplikasi.
        DB::transaction(function () use ($pemesananIds) {
            Tiket::whereHas(
                'detailPemesanan',
                function ($query) use ($pemesananIds) {
                    $query->whereIn(
                        'pemesanan_id',
                        $pemesananIds
                    );
                }
            )
                ->where('status', 'aktif')
                ->update([
                    'status' => 'dibatalkan',
                ]);
        });

        $this->verifikasiTiket($pemesananIds);

        $this->command->info(
            'Berhasil memproses 65 refund simulasi penuh dan membatalkan seluruh e-ticket terkait.'
        );
    }

    /**
     * Mengambil pembayaran berhasil dari satu acara.
     */
    private function ambilPembayaranAcara(
        string $namaEvent,
        int $jumlahTarget
    ) {
        $pembayaranList = Pembayaran::with([
            'pemesanan.event',
        ])
            ->where('status_pembayaran', 'success')
            ->whereHas('pemesanan', function ($query) use ($namaEvent) {
                $query
                    ->where('status', 'dibayar')
                    ->whereHas('event', function ($eventQuery) use ($namaEvent) {
                        $eventQuery
                            ->where('nama_event', $namaEvent)
                            ->where('status', 'cancelled');
                    });
            })
            ->orderBy('id')
            ->get();

        if ($pembayaranList->count() !== $jumlahTarget) {
            throw new RuntimeException(
                "Jumlah pembayaran untuk {$namaEvent} harus tepat {$jumlahTarget}, ditemukan {$pembayaranList->count()}."
            );
        }

        return $pembayaranList;
    }

    /**
     * Memastikan seluruh pembayaran adalah data simulasi.
     */
    private function pastikanPembayaranSimulasi(
        $pembayaranList
    ): void {
        foreach ($pembayaranList as $pembayaran) {
            $respons = $pembayaran->respons_midtrans ?? [];

            if (($respons['simulation'] ?? false) !== true) {
                throw new RuntimeException(
                    "Pembayaran ID {$pembayaran->id} bukan transaksi simulasi."
                );
            }

            if (
                $pembayaran->status_refund === 'success' &&
                abs(
                    (float) $pembayaran->jumlah_refund -
                    (float) $pembayaran->jumlah_pembayaran
                ) >= 0.01
            ) {
                throw new RuntimeException(
                    "Refund pembayaran ID {$pembayaran->id} tidak penuh."
                );
            }
        }
    }

    /**
     * Memproses refund melalui RefundService.
     */
    private function prosesRefund(
        RefundService $refundService,
        Pembayaran $pembayaran,
        string $namaEvent
    ): void {
        $pembayaran->refresh();

        // Refund yang sudah berhasil penuh tidak diproses ulang.
        if ($pembayaran->status_refund === 'success') {
            return;
        }

        $alasan = "Refund penuh karena acara {$namaEvent} dibatalkan (simulasi).";

        $refundService->ajukanRefund(
            $pembayaran,
            $alasan
        );

        $pembayaran->refresh();

        if (
            $pembayaran->status_refund !== 'success' ||
            abs(
                (float) $pembayaran->jumlah_refund -
                (float) $pembayaran->jumlah_pembayaran
            ) >= 0.01
        ) {
            throw new RuntimeException(
                "Refund pembayaran ID {$pembayaran->id} belum berhasil penuh."
            );
        }
    }

    /**
     * Memastikan seluruh 65 refund berhasil penuh.
     */
    private function verifikasiRefund(
        $pembayaranList
    ): void {
        foreach ($pembayaranList as $pembayaran) {
            $pembayaran->refresh();

            if (
                $pembayaran->status_refund !== 'success' ||
                abs(
                    (float) $pembayaran->jumlah_refund -
                    (float) $pembayaran->jumlah_pembayaran
                ) >= 0.01
            ) {
                throw new RuntimeException(
                    "Verifikasi refund gagal untuk pembayaran ID {$pembayaran->id}."
                );
            }
        }
    }

    /**
     * Memastikan seluruh tiket dari 65 pemesanan dibatalkan.
     */
    private function verifikasiTiket(
        $pemesananIds
    ): void {
        $query = Tiket::whereHas(
            'detailPemesanan',
            function ($detailQuery) use ($pemesananIds) {
                $detailQuery->whereIn(
                    'pemesanan_id',
                    $pemesananIds
                );
            }
        );

        $jumlahTiket = (clone $query)->count();

        $jumlahTiketDibatalkan = (clone $query)
            ->where('status', 'dibatalkan')
            ->count();

        if (
            $jumlahTiket === 0 ||
            $jumlahTiket !== $jumlahTiketDibatalkan
        ) {
            throw new RuntimeException(
                'Verifikasi tiket gagal. Tidak seluruh tiket dari acara cancelled berstatus dibatalkan.'
            );
        }

        $this->command->info(
            "Verifikasi tiket berhasil: {$jumlahTiket} tiket berstatus dibatalkan."
        );
    }
}
