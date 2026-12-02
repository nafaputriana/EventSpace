<?php

namespace App\Console\Commands;

use App\Models\Pemesanan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ExpirePendingBookings extends Command
{
    protected $signature = 'bookings:expire';

    protected $description = 'Mengakhiri pemesanan yang melewati batas pembayaran 15 menit dan mengembalikan kuota tiket.';

    public function handle(): int
    {
        $jumlahKedaluwarsa = 0;

        Pemesanan::where('status', 'pending')
            ->where('waktu_kedaluwarsa', '<=', now())
            ->orderBy('id')
            ->chunkById(100, function ($pemesananList) use (&$jumlahKedaluwarsa) {
                foreach ($pemesananList as $item) {
                    DB::transaction(function () use ($item, &$jumlahKedaluwarsa) {
                        $pemesanan = Pemesanan::whereKey($item->id)
                            ->lockForUpdate()
                            ->first();

                        if (
                            !$pemesanan ||
                            $pemesanan->status !== 'pending' ||
                            $pemesanan->waktu_kedaluwarsa > now()
                        ) {
                            return;
                        }

                        $details = $pemesanan->detailPemesanan()
                            ->orderBy('jenis_tiket_id')
                            ->get();

                        foreach ($details as $detail) {
                            $jenisTiket = $detail->jenisTiket()
                                ->lockForUpdate()
                                ->first();

                            if ($jenisTiket) {
                                $kuotaBaru = min(
                                    $jenisTiket->kuota,
                                    $jenisTiket->kuota_tersedia + $detail->jumlah
                                );

                                $jenisTiket->update([
                                    'kuota_tersedia' => $kuotaBaru,
                                ]);
                            }
                        }

                        $pemesanan->update([
                            'status' => 'kedaluwarsa',
                        ]);

                        $pemesanan->pembayaran()
                            ->where('status_pembayaran', 'pending')
                            ->update([
                                'status_pembayaran' => 'expired',
                                'status_transaksi_midtrans' => 'expire',
                            ]);

                        $jumlahKedaluwarsa++;
                    });
                }
            });

        $this->info("Jumlah pemesanan kedaluwarsa: {$jumlahKedaluwarsa}");

        Log::info('Pemeriksaan pemesanan kedaluwarsa selesai.', [
            'jumlah' => $jumlahKedaluwarsa,
        ]);

        return self::SUCCESS;
    }
}
