<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\Tiket;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\User;

class AdminDashboardController extends Controller
{

/**
 * Dashboard Admin
 * Menampilkan indikator, grafik bulanan,
 * dan daftar pengguna dengan pencarian serta filter acara.
 */
public function index(Request $request)
{
    // Filter periode: 6 atau 12 bulan.
    $periode = (int) $request->query('periode', 12);

    if (!in_array($periode, [6, 12], true)) {
        $periode = 6;
    }

    $awalPeriode = Carbon::now()
        ->startOfMonth()
        ->subMonths($periode - 1);

    $akhirPeriode = Carbon::now()->endOfMonth();

    // 1. Total pembayaran berhasil.
    $totalPembayaran = Pembayaran::where(
            'status_pembayaran',
            'success'
        )
        ->whereNotNull('waktu_pembayaran')
        ->whereBetween(
            'waktu_pembayaran',
            [$awalPeriode, $akhirPeriode]
        )
        ->sum('jumlah_pembayaran');

    // 2. Total refund berhasil.
    $totalRefund = Pembayaran::where(
            'status_refund',
            'success'
        )
        ->whereNotNull('waktu_refund')
        ->whereBetween(
            'waktu_refund',
            [$awalPeriode, $akhirPeriode]
        )
        ->sum('jumlah_refund');

    // Pendapatan bersih.
    $totalPendapatan = $totalPembayaran - $totalRefund;

    // 3. Total tiket terjual.
    $totalTiketTerjual = Tiket::whereHas(
            'detailPemesanan.pemesanan',
            function ($query) {
                $query->where('status', 'dibayar');
            }
        )
        ->whereNotNull('waktu_diterbitkan')
        ->whereBetween(
            'waktu_diterbitkan',
            [$awalPeriode, $akhirPeriode]
        )
        ->count();

    // 4. Total pemesanan.
    $totalPemesanan = Pemesanan::whereBetween(
            'created_at',
            [$awalPeriode, $akhirPeriode]
        )
        ->count();

    // 5. Acara aktif saat ini.
    $acaraAktif = Event::where('status', 'published')
        ->whereDate('tanggal_event', '>=', Carbon::today())
        ->count();

    $labelsGrafik = [];
    $dataTiketBulanan = [];
    $dataPendapatanBulanan = [];

    // Data tiket terjual per bulan.
    $dataTiket = Tiket::query()
        ->join(
            'detail_pemesanan',
            'tiket.detail_pemesanan_id',
            '=',
            'detail_pemesanan.id'
        )
        ->join(
            'pemesanan',
            'detail_pemesanan.pemesanan_id',
            '=',
            'pemesanan.id'
        )
        ->where('pemesanan.status', 'dibayar')
        ->whereNotNull('tiket.waktu_diterbitkan')
        ->whereBetween(
            'tiket.waktu_diterbitkan',
            [$awalPeriode, $akhirPeriode]
        )
        ->selectRaw(
            'YEAR(tiket.waktu_diterbitkan) as tahun,
            MONTH(tiket.waktu_diterbitkan) as bulan,
            COUNT(tiket.id) as total'
        )
        ->groupByRaw(
            'YEAR(tiket.waktu_diterbitkan),
            MONTH(tiket.waktu_diterbitkan)'
        )
        ->get()
        ->keyBy(fn ($item) => $item->tahun . '-' . $item->bulan);

    // Data pembayaran berhasil per bulan.
    $dataPembayaranBulanan = Pembayaran::where(
            'status_pembayaran',
            'success'
        )
        ->whereNotNull('waktu_pembayaran')
        ->whereBetween(
            'waktu_pembayaran',
            [$awalPeriode, $akhirPeriode]
        )
        ->selectRaw(
            'YEAR(waktu_pembayaran) as tahun,
            MONTH(waktu_pembayaran) as bulan,
            SUM(jumlah_pembayaran) as total'
        )
        ->groupByRaw(
            'YEAR(waktu_pembayaran),
            MONTH(waktu_pembayaran)'
        )
        ->get()
        ->keyBy(fn ($item) => $item->tahun . '-' . $item->bulan);

    // Data refund berhasil per bulan.
    $dataRefundBulanan = Pembayaran::where(
            'status_refund',
            'success'
        )
        ->whereNotNull('waktu_refund')
        ->whereBetween(
            'waktu_refund',
            [$awalPeriode, $akhirPeriode]
        )
        ->selectRaw(
            'YEAR(waktu_refund) as tahun,
            MONTH(waktu_refund) as bulan,
            SUM(jumlah_refund) as total'
        )
        ->groupByRaw(
            'YEAR(waktu_refund),
            MONTH(waktu_refund)'
        )
        ->get()
        ->keyBy(fn ($item) => $item->tahun . '-' . $item->bulan);

    // Susun data bulanan, termasuk bulan tanpa transaksi.
    for (
        $tanggal = $awalPeriode->copy();
        $tanggal <= $akhirPeriode;
        $tanggal->addMonth()
    ) {
        $key = $tanggal->year . '-' . $tanggal->month;

        $labelsGrafik[] = $tanggal->format('m/Y');

        $dataTiketBulanan[] = (int) (
            $dataTiket[$key]->total ?? 0
        );

        $pembayaranBulanIni = (float) (
            $dataPembayaranBulanan[$key]->total ?? 0
        );

        $refundBulanIni = (float) (
            $dataRefundBulanan[$key]->total ?? 0
        );

        $dataPendapatanBulanan[] =
            $pembayaranBulanIni - $refundBulanIni;
    }

    // Periksa apakah terdapat transaksi.
    $adaDataPeriode = (
        $totalPembayaran > 0 ||
        $totalRefund > 0 ||
        $totalTiketTerjual > 0 ||
        $totalPemesanan > 0
    );

    // 6. Daftar acara untuk pilihan filter.
    $daftarAcara = Event::orderBy('nama_event')
        ->get(['id', 'nama_event']);

    // 7. Ambil kata pencarian dan filter acara.
    $cariPengguna = trim($request->query('search', ''));

    $filterAcara = $request->query('event_id', '');

    // 8. Query daftar pengguna peserta.
    $queryPengguna = User::query()
        ->where('role', 'peserta')
        ->withCount('pemesanan');

    // Pencarian berdasarkan nama atau email.
    if ($cariPengguna !== '') {
        $queryPengguna->where(function ($query) use ($cariPengguna) {
            $query->where('name', 'like', '%' . $cariPengguna . '%')
                ->orWhere('email', 'like', '%' . $cariPengguna . '%');
        });
    }

    // Filter berdasarkan acara yang pernah dipesan.
    if ($filterAcara !== '') {
        $queryPengguna->whereHas('pemesanan', function ($query) use ($filterAcara) {
            $query->where('event_id', $filterAcara);
        });
    }

    // 9. Pagination daftar pengguna.
    $pengguna = $queryPengguna
        ->orderBy('name')
        ->paginate(10)
        ->withQueryString();

    return view('admin.dashboard', compact(
        'totalPendapatan',
        'totalTiketTerjual',
        'totalPemesanan',
        'acaraAktif',
        'periode',
        'labelsGrafik',
        'dataTiketBulanan',
        'dataPendapatanBulanan',
        'adaDataPeriode',
        'pengguna',
        'daftarAcara',
        'cariPengguna',
        'filterAcara'
    ));
}


    /**

/**
 * Halaman Analitik dan Prediksi
 * Menggunakan Moving Average 2, 3, dan 4 bulan.
 */
public function analitik(Request $request)
{
    // 1. Filter periode tampilan
    $periode = (int) $request->query('periode', 6);

    if (!in_array($periode, [6, 12], true)) {
        $periode = 6;
    }

    $sekarang = Carbon::now();

    $awalPeriode = $sekarang->copy()
        ->startOfMonth()
        ->subMonths($periode - 1);

    $akhirPeriode = $sekarang->copy()->endOfMonth();

    // 2. Periode evaluasi tetap: Mei-November 2026
    $awalEvaluasi = Carbon::create(2026, 5, 1)->startOfMonth();
    $akhirEvaluasi = Carbon::create(2026, 11, 1)->startOfMonth();

    // Data dimulai Januari 2026 agar MA(4)
    // dapat dihitung mulai Mei 2026.
    $awalData = Carbon::create(2026, 1, 1)->startOfMonth();

    // Ambil riwayat sebelum awal tampilan jika diperlukan.
    $awalTampilanDenganRiwayat = $awalPeriode->copy()
        ->subMonths(4)
        ->startOfMonth();

    if ($awalTampilanDenganRiwayat->lt($awalData)) {
        $awalData = $awalTampilanDenganRiwayat;
    }

    $akhirData = $akhirPeriode->copy();

    // 3. Tentukan bulan terakhir yang sudah selesai.
    // Bulan prediksi berikutnya menggunakan bulan setelahnya.
    $bulanTerakhirSelesai = $sekarang->copy()
        ->startOfMonth()
        ->subMonth();

    $bulanPrediksi = $bulanTerakhirSelesai->copy()
        ->addMonth();

    // 4. Data tiket terbit per bulan.
    // Hanya tiket dari pemesanan berstatus dibayar.
    $dataTiket = Tiket::query()
        ->join(
            'detail_pemesanan',
            'tiket.detail_pemesanan_id',
            '=',
            'detail_pemesanan.id'
        )
        ->join(
            'pemesanan',
            'detail_pemesanan.pemesanan_id',
            '=',
            'pemesanan.id'
        )
        ->where('pemesanan.status', 'dibayar')
        ->whereNotNull('tiket.waktu_diterbitkan')
        ->whereBetween(
            'tiket.waktu_diterbitkan',
            [$awalData, $akhirData]
        )
        ->selectRaw(
            'DATE_FORMAT(tiket.waktu_diterbitkan, "%Y-%m") as periode,
            COUNT(tiket.id) as total'
        )
        ->groupByRaw(
            'DATE_FORMAT(tiket.waktu_diterbitkan, "%Y-%m")'
        )
        ->get()
        ->keyBy('periode');

    // 5. Data pemesanan berhasil per bulan.
    $dataPemesanan = Pemesanan::query()
        ->where('status', 'dibayar')
        ->whereNotNull('created_at')
        ->whereBetween(
            'created_at',
            [$awalData, $akhirData]
        )
        ->selectRaw(
            'DATE_FORMAT(created_at, "%Y-%m") as periode,
            COUNT(id) as total'
        )
        ->groupByRaw(
            'DATE_FORMAT(created_at, "%Y-%m")'
        )
        ->get()
        ->keyBy('periode');

    // 6. Data pembayaran berhasil per bulan.
    $dataPembayaran = Pembayaran::query()
        ->where('status_pembayaran', 'success')
        ->whereNotNull('waktu_pembayaran')
        ->whereBetween(
            'waktu_pembayaran',
            [$awalData, $akhirData]
        )
        ->selectRaw(
            'DATE_FORMAT(waktu_pembayaran, "%Y-%m") as periode,
            SUM(jumlah_pembayaran) as total'
        )
        ->groupByRaw(
            'DATE_FORMAT(waktu_pembayaran, "%Y-%m")'
        )
        ->get()
        ->keyBy('periode');

    // 7. Data refund berhasil per bulan.
    $dataRefund = Pembayaran::query()
        ->where('status_refund', 'success')
        ->whereNotNull('waktu_refund')
        ->whereBetween(
            'waktu_refund',
            [$awalData, $akhirData]
        )
        ->selectRaw(
            'DATE_FORMAT(waktu_refund, "%Y-%m") as periode,
            SUM(jumlah_refund) as total'
        )
        ->groupByRaw(
            'DATE_FORMAT(waktu_refund, "%Y-%m")'
        )
        ->get()
        ->keyBy('periode');

    // 8. Susun data bulanan ketiga metrik.
    // Bulan tanpa transaksi tetap bernilai 0.
    $nilaiBulanan = [
        'tiket' => [],
        'pemesanan' => [],
        'pendapatan' => [],
    ];

    for (
        $tanggal = $awalData->copy();
        $tanggal <= $akhirData;
        $tanggal->addMonth()
    ) {
        $key = $tanggal->format('Y-m');

        $jumlahTiket = (int) (
            $dataTiket[$key]->total ?? 0
        );

        $jumlahPemesanan = (int) (
            $dataPemesanan[$key]->total ?? 0
        );

        $totalPembayaran = (float) (
            $dataPembayaran[$key]->total ?? 0
        );

        $totalRefund = (float) (
            $dataRefund[$key]->total ?? 0
        );

        $nilaiBulanan['tiket'][$key] = $jumlahTiket;

        $nilaiBulanan['pemesanan'][$key] = $jumlahPemesanan;

        // Pendapatan bersih = pembayaran berhasil - refund berhasil.
        $nilaiBulanan['pendapatan'][$key] =
            $totalPembayaran - $totalRefund;
    }

    // 9. Pengaturan metode Moving Average.
    $metodeMA = [2, 3, 4];

    $namaMetrik = [
        'tiket' => [
            'judul' => 'Tiket Terjual',
            'satuan' => 'tiket',
        ],
        'pemesanan' => [
            'judul' => 'Pemesanan Berhasil',
            'satuan' => 'pemesanan',
        ],
        'pendapatan' => [
            'judul' => 'Pendapatan Bersih',
            'satuan' => 'rupiah',
        ],
    ];

    $analisisMetrik = [];
    $perbandinganMetode = [];

    // 10. Evaluasi MA(2), MA(3), dan MA(4).
    foreach ($nilaiBulanan as $jenisMetrik => $dataBulanan) {

        $hasilMetode = [];

        /*
         * Periksa apakah benar-benar ada data sumber
         * pada periode evaluasi Mei-November 2026.
         *
         * Untuk pendapatan, periksa pembayaran dan refund
         * secara terpisah karena pendapatan bersih dapat 0
         * jika seluruh pembayaran telah direfund.
         */
        $adaDataEvaluasi = false;

        for (
            $tanggal = $awalEvaluasi->copy();
            $tanggal <= $akhirEvaluasi;
            $tanggal->addMonth()
        ) {
            $keyEvaluasi = $tanggal->format('Y-m');

            if ($jenisMetrik === 'tiket') {
                if (isset($dataTiket[$keyEvaluasi])) {
                    $adaDataEvaluasi = true;
                    break;
                }
            } elseif ($jenisMetrik === 'pemesanan') {
                if (isset($dataPemesanan[$keyEvaluasi])) {
                    $adaDataEvaluasi = true;
                    break;
                }
            } elseif ($jenisMetrik === 'pendapatan') {
                if (
                    isset($dataPembayaran[$keyEvaluasi]) ||
                    isset($dataRefund[$keyEvaluasi])
                ) {
                    $adaDataEvaluasi = true;
                    break;
                }
            }
        }

        foreach ($metodeMA as $jumlahBulanMA) {

            $totalErrorAbsolut = 0;
            $jumlahEvaluasi = 0;

            $totalPersentaseError = 0;
            $jumlahEvaluasiMape = 0;

            $rincianEvaluasi = [];

            // Evaluasi hanya dilakukan jika terdapat data sumber.
            if ($adaDataEvaluasi) {

                for (
                    $tanggal = $awalEvaluasi->copy();
                    $tanggal <= $akhirEvaluasi;
                    $tanggal->addMonth()
                ) {
                    $keyAktual = $tanggal->format('Y-m');

                    $totalSebelumnya = 0;
                    $dataLengkap = true;

                    // Ambil data sebanyak periode MA sebelumnya.
                    for (
                        $j = $jumlahBulanMA;
                        $j >= 1;
                        $j--
                    ) {
                        $tanggalSebelumnya = $tanggal->copy()
                            ->subMonths($j);

                        $keySebelumnya = $tanggalSebelumnya->format('Y-m');

                        if (!array_key_exists(
                            $keySebelumnya,
                            $dataBulanan
                        )) {
                            $dataLengkap = false;
                            break;
                        }

                        $totalSebelumnya += $dataBulanan[$keySebelumnya];
                    }

                    if (!$dataLengkap) {
                        continue;
                    }

                    $prediksi = $totalSebelumnya / $jumlahBulanMA;
                    $aktual = $dataBulanan[$keyAktual] ?? 0;

                    $errorAbsolut = abs($aktual - $prediksi);

                    // MAE menghitung semua periode,
                    // termasuk aktual 0 dan pendapatan negatif.
                    $totalErrorAbsolut += $errorAbsolut;
                    $jumlahEvaluasi++;

                    // MAPE hanya menghitung aktual lebih dari 0.
                    if ($aktual > 0) {
                        $totalPersentaseError += (
                            $errorAbsolut / $aktual
                        ) * 100;

                        $jumlahEvaluasiMape++;
                    }

                    $rincianEvaluasi[] = [
                        'periode' => $tanggal->format('Y-m'),
                        'aktual' => $aktual,
                        'prediksi' => round($prediksi, 2),
                        'error' => round($errorAbsolut, 2),
                    ];
                }
            }

            $mae = $jumlahEvaluasi > 0
                ? $totalErrorAbsolut / $jumlahEvaluasi
                : null;

            $mape = $jumlahEvaluasiMape > 0
                ? $totalPersentaseError / $jumlahEvaluasiMape
                : null;

            $hasilMetode[$jumlahBulanMA] = [
                'metode' => 'MA(' . $jumlahBulanMA . ')',
                'jumlah_periode_evaluasi' => $jumlahEvaluasi,
                'jumlah_periode_mape' => $jumlahEvaluasiMape,
                'mae' => $mae !== null ? round($mae, 2) : null,
                'mape' => $mape !== null ? round($mape, 2) : null,
                'rincian' => $rincianEvaluasi,
            ];
        }

        // Pilih metode dengan MAE paling rendah.
        // Jika data evaluasi belum tersedia, hasilnya null.
        $metodeTerbaik = null;

        foreach ($hasilMetode as $hasil) {

            if ($hasil['mae'] === null) {
                continue;
            }

            if (
                $metodeTerbaik === null ||
                $hasil['mae'] < $metodeTerbaik['mae']
            ) {
                $metodeTerbaik = $hasil;
            }
        }

        $perbandinganMetode[$jenisMetrik] = $hasilMetode;

        // 11. Siapkan data aktual dan prediksi grafik.
        $labelsGrafik = [];
        $dataAktualGrafik = [];
        $dataPrediksiGrafik = [];
        $rincianPrediksi = [];

        for (
            $tanggal = $awalPeriode->copy();
            $tanggal <= $akhirPeriode;
            $tanggal->addMonth()
        ) {
            $key = $tanggal->format('Y-m');

            $labelsGrafik[] = $tanggal->translatedFormat('M Y');

            $aktual = $dataBulanan[$key] ?? 0;

            $dataAktualGrafik[] = $aktual;

            $prediksi = null;

            if ($metodeTerbaik !== null) {

                $jumlahBulanMA = (int) str_replace(
                    ['MA(', ')'],
                    '',
                    $metodeTerbaik['metode']
                );

                $totalSebelumnya = 0;
                $dataLengkap = true;

                for (
                    $j = $jumlahBulanMA;
                    $j >= 1;
                    $j--
                ) {
                    $tanggalSebelumnya = $tanggal->copy()
                        ->subMonths($j);

                    $keySebelumnya = $tanggalSebelumnya->format('Y-m');

                    if (!array_key_exists(
                        $keySebelumnya,
                        $dataBulanan
                    )) {
                        $dataLengkap = false;
                        break;
                    }

                    $totalSebelumnya += $dataBulanan[$keySebelumnya];
                }

                if ($dataLengkap) {
                    $prediksi = round(
                        $totalSebelumnya / $jumlahBulanMA,
                        2
                    );
                }
            }

            $dataPrediksiGrafik[] = $prediksi;

            $rincianPrediksi[] = [
                'periode' => $key,
                'aktual' => $aktual,
                'prediksi' => $prediksi,
                'error' => $prediksi !== null
                    ? round(abs($aktual - $prediksi), 2)
                    : null,
            ];
        }

        // 12. Prediksi untuk bulan berikutnya.
        // Menggunakan data dari bulan-bulan terakhir yang sudah selesai.
        $prediksiBulanDepan = null;

        if ($metodeTerbaik !== null) {

            $jumlahBulanMA = (int) str_replace(
                ['MA(', ')'],
                '',
                $metodeTerbaik['metode']
            );

            $totalSebelumnya = 0;
            $dataLengkap = true;

            for (
                $j = $jumlahBulanMA - 1;
                $j >= 0;
                $j--
            ) {
                $tanggalSebelumnya = $bulanTerakhirSelesai->copy()
                    ->subMonths($j);

                $keySebelumnya = $tanggalSebelumnya->format('Y-m');

                if (!array_key_exists(
                    $keySebelumnya,
                    $dataBulanan
                )) {
                    $dataLengkap = false;
                    break;
                }

                $totalSebelumnya += $dataBulanan[$keySebelumnya];
            }

            if ($dataLengkap) {
                $prediksiBulanDepan = round(
                    $totalSebelumnya / $jumlahBulanMA,
                    2
                );
            }
        }

        $analisisMetrik[$jenisMetrik] = [
            'judul' => $namaMetrik[$jenisMetrik]['judul'],
            'satuan' => $namaMetrik[$jenisMetrik]['satuan'],
            'metode_terbaik' => $metodeTerbaik['metode'] ?? null,
            'mae' => $metodeTerbaik['mae'] ?? null,
            'mape' => $metodeTerbaik['mape'] ?? null,
            'aktual' => $dataAktualGrafik,
            'prediksi' => $dataPrediksiGrafik,
            'rincian' => $rincianPrediksi,
            'prediksi_bulan_depan' => $prediksiBulanDepan,
        ];
    }

    // 13. Nama bulan prediksi menggunakan acuan yang sama
    // dengan perhitungan prediksi.
    $namaBulanPrediksi = $bulanPrediksi->translatedFormat('F Y');

    // Variabel lama tetap disediakan untuk kompatibilitas.
    $dataTiketBulanan = $analisisMetrik['tiket']['aktual'];
    $dataPrediksiBulanan = $analisisMetrik['tiket']['prediksi'];
    $rincianPrediksi = $analisisMetrik['tiket']['rincian'];
    $prediksiBulanDepan = $analisisMetrik['tiket']['prediksi_bulan_depan'];
    $mae = $analisisMetrik['tiket']['mae'];
    $mape = $analisisMetrik['tiket']['mape'];

    $periodeEvaluasi = 'Mei-November 2026';

    return view('admin.analitik', compact(
        'periode',
        'labelsGrafik',
        'dataTiketBulanan',
        'dataPrediksiBulanan',
        'rincianPrediksi',
        'prediksiBulanDepan',
        'namaBulanPrediksi',
        'mae',
        'mape',
        'analisisMetrik',
        'perbandinganMetode',
        'periodeEvaluasi'
    ));

    }
}
