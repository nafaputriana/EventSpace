<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\Tiket;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Empat indikator dashboard
        $totalPendapatan = Pembayaran::where('status_pembayaran', 'success')
            ->sum('jumlah_pembayaran');

        $totalTiketTerjual = Tiket::whereHas(
            'detailPemesanan.pemesanan',
            function ($query) {
                $query->where('status', 'dibayar');
            }
        )->count();

        $totalPemesanan = Pemesanan::count();

        $acaraAktif = Event::where('status', 'published')->count();

        // Filter periode grafik: 6 atau 12 bulan
        $periode = (int) $request->query('periode', 6);

        if (!in_array($periode, [6, 12], true)) {
            $periode = 6;
        }

        $awalPeriode = Carbon::now()
            ->startOfMonth()
            ->subMonths($periode - 1);

        $akhirPeriode = Carbon::now();

        $labelsGrafik = [];
        $dataTiketBulanan = [];
        $dataPendapatanBulanan = [];

        // Data tiket berdasarkan waktu penerbitan
        $dataTiket = Tiket::query()
            ->join('detail_pemesanan', 'tiket.detail_pemesanan_id', '=', 'detail_pemesanan.id')
            ->join('pemesanan', 'detail_pemesanan.pemesanan_id', '=', 'pemesanan.id')
            ->where('pemesanan.status', 'dibayar')
            ->whereNotNull('tiket.waktu_diterbitkan')
            ->whereBetween('tiket.waktu_diterbitkan', [$awalPeriode, $akhirPeriode])
            ->selectRaw('YEAR(tiket.waktu_diterbitkan) as tahun, MONTH(tiket.waktu_diterbitkan) as bulan, COUNT(tiket.id) as total')
            ->groupByRaw('YEAR(tiket.waktu_diterbitkan), MONTH(tiket.waktu_diterbitkan)')
            ->get()
            ->keyBy(fn ($item) => $item->tahun . '-' . $item->bulan);

        // Data pendapatan berdasarkan waktu pembayaran berhasil
        $dataPendapatan = Pembayaran::where('status_pembayaran', 'success')
            ->whereNotNull('waktu_pembayaran')
            ->whereBetween('waktu_pembayaran', [$awalPeriode, $akhirPeriode])
            ->selectRaw('YEAR(waktu_pembayaran) as tahun, MONTH(waktu_pembayaran) as bulan, SUM(jumlah_pembayaran) as total')
            ->groupByRaw('YEAR(waktu_pembayaran), MONTH(waktu_pembayaran)')
            ->get()
            ->keyBy(fn ($item) => $item->tahun . '-' . $item->bulan);

        // Susun data bulanan, termasuk bulan tanpa transaksi
        for ($tanggal = $awalPeriode->copy(); $tanggal <= $akhirPeriode; $tanggal->addMonth()) {
            $key = $tanggal->year . '-' . $tanggal->month;

            $labelsGrafik[] = $tanggal->format('m/Y');
            $dataTiketBulanan[] = (int) ($dataTiket[$key]->total ?? 0);
            $dataPendapatanBulanan[] = (float) ($dataPendapatan[$key]->total ?? 0);
        }

        // Moving Average 3 bulan
        $jumlahPeriodeMA = 3;
        $prediksiBulanDepan = null;
        $mae = null;
        $mape = null;

        $jumlahData = count($dataTiketBulanan);
        $totalErrorAbsolut = 0;
        $jumlahEvaluasi = 0;
        $totalPersentaseError = 0;
        $jumlahEvaluasiMape = 0;

        // Evaluasi prediksi terhadap data aktual
        for ($i = $jumlahPeriodeMA; $i < $jumlahData; $i++) {
            $dataSebelumnya = array_slice(
                $dataTiketBulanan,
                $i - $jumlahPeriodeMA,
                $jumlahPeriodeMA
            );

            $prediksi = array_sum($dataSebelumnya) / $jumlahPeriodeMA;
            $aktual = $dataTiketBulanan[$i];

            $errorAbsolut = abs($aktual - $prediksi);

            $totalErrorAbsolut += $errorAbsolut;
            $jumlahEvaluasi++;

            // MAPE hanya dihitung jika nilai aktual bukan nol
            if ($aktual > 0) {
                $totalPersentaseError += ($errorAbsolut / $aktual) * 100;
                $jumlahEvaluasiMape++;
            }
        }

        if ($jumlahEvaluasi > 0) {
            $mae = $totalErrorAbsolut / $jumlahEvaluasi;
        }

        if ($jumlahEvaluasiMape > 0) {
            $mape = $totalPersentaseError / $jumlahEvaluasiMape;
        }

        // Prediksi bulan berikutnya dari tiga bulan terakhir
        if ($jumlahData >= $jumlahPeriodeMA) {
            $dataTerakhir = array_slice(
                $dataTiketBulanan,
                -$jumlahPeriodeMA
            );

            $prediksiBulanDepan = array_sum($dataTerakhir) / $jumlahPeriodeMA;
        }

        $namaBulanPrediksi = Carbon::now()
            ->addMonth()
            ->translatedFormat('F Y');

        return view('admin.dashboard', compact(
            'totalPendapatan',
            'totalTiketTerjual',
            'totalPemesanan',
            'acaraAktif',
            'periode',
            'labelsGrafik',
            'dataTiketBulanan',
            'dataPendapatanBulanan',
            'prediksiBulanDepan',
            'namaBulanPrediksi',
            'mae',
            'mape'
        ));
    }
}
