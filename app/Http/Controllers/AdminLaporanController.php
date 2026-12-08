<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class AdminLaporanController extends Controller
{
    private function validasiFilter(Request $request)
    {
        return $request->validate([
            'jenis_laporan' => [
                'nullable',
                'in:acara,bulanan,enam_bulan,tahunan,keseluruhan,rentang_tanggal',
            ],
            'event_id' => [
                'nullable',
                'required_if:jenis_laporan,acara',
                'exists:event,id',
            ],
            'bulan' => [
                'nullable',
                'required_if:jenis_laporan,bulanan',
                'integer',
                'between:1,12',
            ],
            'semester' => [
                'nullable',
                'required_if:jenis_laporan,enam_bulan',
                'in:1,2',
            ],
            'tahun' => [
                'nullable',
                'required_if:jenis_laporan,bulanan,enam_bulan,tahunan',
                'integer',
                'between:2000,2100',
            ],
            'tanggal_mulai' => [
                'nullable',
                'required_if:jenis_laporan,rentang_tanggal',
                'date',
            ],
            'tanggal_selesai' => [
                'nullable',
                'required_if:jenis_laporan,rentang_tanggal',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
            'status' => [
                'nullable',
                'in:pending,dibayar,kedaluwarsa,dibatalkan,terlambat',
            ],
            'status_acara' => [
                'nullable',
                'in:published,draft,cancelled',
            ],
        ]);
    }

    private function queryLaporan(
        Request $request,
        $terapkanPeriode = true
    ) {
        $jenis = $request->input('jenis_laporan', 'keseluruhan');

        $query = Pemesanan::with([
            'user',
            'event',
            'pembayaran',
            'detailPemesanan',
        ]);

        if ($jenis === 'acara' && $request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        // Periode daftar transaksi berdasarkan tanggal pemesanan.
        // Saat menghitung pendapatan, filter ini tidak diterapkan.
        if ($terapkanPeriode) {
            if ($jenis === 'bulanan') {
                $query->whereYear('created_at', $request->tahun)
                    ->whereMonth('created_at', $request->bulan);
            }

            if ($jenis === 'enam_bulan') {
                $bulanMulai = $request->semester == 1 ? 1 : 7;
                $bulanSelesai = $request->semester == 1 ? 6 : 12;

                $query->whereYear('created_at', $request->tahun)
                    ->whereMonth('created_at', '>=', $bulanMulai)
                    ->whereMonth('created_at', '<=', $bulanSelesai);
            }

            if ($jenis === 'tahunan') {
                $query->whereYear('created_at', $request->tahun);
            }

            if ($jenis === 'rentang_tanggal') {
                if ($request->filled('tanggal_mulai')) {
                    $query->whereDate(
                        'created_at',
                        '>=',
                        $request->tanggal_mulai
                    );
                }

                if ($request->filled('tanggal_selesai')) {
                    $query->whereDate(
                        'created_at',
                        '<=',
                        $request->tanggal_selesai
                    );
                }
            }
        }

        // Filter status pemesanan.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter status acara secara terpisah dari status pemesanan.
        if ($request->filled('status_acara')) {
            $query->whereHas('event', function ($q) use ($request) {
                $q->where('status', $request->status_acara);
            });
        }

        return $query;
    }

    private function keteranganPeriode(Request $request)
    {
        $jenis = $request->input('jenis_laporan', 'keseluruhan');

        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        switch ($jenis) {
            case 'acara':
                $event = Event::find($request->event_id);

                return $event?->nama_event ?? 'Acara';

            case 'bulanan':
                return ($namaBulan[(int) $request->bulan] ?? '-')
                    . ' ' . $request->tahun;

            case 'enam_bulan':
                $semester = $request->semester == 1
                    ? 'Januari - Juni'
                    : 'Juli - Desember';

                return $semester . ' ' . $request->tahun;

            case 'tahunan':
                return 'Januari - Desember ' . $request->tahun;

            case 'rentang_tanggal':
                return date('d-m-Y', strtotime($request->tanggal_mulai))
                    . ' sampai '
                    . date('d-m-Y', strtotime($request->tanggal_selesai));

            default:
                return 'Keseluruhan Data';
        }
    }

    /**
     * Menentukan periode berdasarkan waktu pembayaran dan refund.
     */
    private function rentangPeriodePendapatan(Request $request)
    {
        $jenis = $request->input('jenis_laporan', 'keseluruhan');

        switch ($jenis) {
            case 'bulanan':
                $awal = Carbon::create(
                    (int) $request->tahun,
                    (int) $request->bulan,
                    1
                )->startOfMonth();

                return [
                    $awal,
                    $awal->copy()->endOfMonth(),
                ];

            case 'enam_bulan':
                $bulanMulai = (int) $request->semester === 1 ? 1 : 7;
                $bulanSelesai = $bulanMulai === 1 ? 6 : 12;

                return [
                    Carbon::create(
                        (int) $request->tahun,
                        $bulanMulai,
                        1
                    )->startOfDay(),

                    Carbon::create(
                        (int) $request->tahun,
                        $bulanSelesai,
                        1
                    )->endOfMonth(),
                ];

            case 'tahunan':
                return [
                    Carbon::create(
                        (int) $request->tahun,
                        1,
                        1
                    )->startOfDay(),

                    Carbon::create(
                        (int) $request->tahun,
                        12,
                        1
                    )->endOfMonth(),
                ];

            case 'rentang_tanggal':
                return [
                    Carbon::parse($request->tanggal_mulai)->startOfDay(),
                    Carbon::parse($request->tanggal_selesai)->endOfDay(),
                ];

            default:
                // Keseluruhan data dan laporan per acara
                // menggunakan seluruh periode.
                return [null, null];
        }
    }

    /**
     * Menghitung pendapatan bersih berdasarkan waktu pembayaran
     * berhasil dikurangi waktu refund berhasil.
     */
    private function hitungPendapatanBersih(Request $request)
    {
        // Ambil pemesanan sesuai filter acara dan status,
        // tetapi jangan batasi berdasarkan created_at.
        $queryPemesanan = $this->queryLaporan($request, false);

        $pemesananIds = $queryPemesanan->select('pemesanan.id');

        [$awalPeriode, $akhirPeriode] =
            $this->rentangPeriodePendapatan($request);

        // Total pembayaran berhasil berdasarkan waktu pembayaran.
        $queryPembayaran = Pembayaran::whereIn(
            'pemesanan_id',
            $pemesananIds
        )
            ->where('status_pembayaran', 'success')
            ->whereNotNull('waktu_pembayaran');

        // Total refund berhasil berdasarkan waktu refund.
        $queryRefund = Pembayaran::whereIn(
            'pemesanan_id',
            $pemesananIds
        )
            ->where('status_refund', 'success')
            ->whereNotNull('waktu_refund');

        if ($awalPeriode && $akhirPeriode) {
            $queryPembayaran->whereBetween(
                'waktu_pembayaran',
                [$awalPeriode, $akhirPeriode]
            );

            $queryRefund->whereBetween(
                'waktu_refund',
                [$awalPeriode, $akhirPeriode]
            );
        }

        $totalPembayaran = $queryPembayaran->sum('jumlah_pembayaran');

        $totalRefund = $queryRefund->sum('jumlah_refund');

        return $totalPembayaran - $totalRefund;
    }

    public function index(Request $request)
    {
        $this->validasiFilter($request);

        $queryRingkasan = $this->queryLaporan($request);

        $laporan = (clone $queryRingkasan)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalTransaksi = (clone $queryRingkasan)->count();

        $totalPendapatan = $this->hitungPendapatanBersih($request);

        $events = Event::orderBy('nama_event')->get([
            'id',
            'nama_event',
        ]);

        $judulPeriode = $this->keteranganPeriode($request);

        return view('admin.laporan.index', compact(
            'laporan',
            'totalTransaksi',
            'totalPendapatan',
            'events',
            'judulPeriode'
        ));
    }

    public function cetakPdf(Request $request)
    {
        $this->validasiFilter($request);

        // Batas memori khusus saat membuat PDF.
        ini_set('memory_limit', '512M');

        $laporan = $this->queryLaporan($request)
            ->latest()
            ->get();

        $totalTransaksi = $laporan->count();

        $totalPendapatan = $this->hitungPendapatanBersih($request);

        $judulPeriode = $this->keteranganPeriode($request);

        $pdf = Pdf::loadView('admin.laporan.pdf', compact(
            'laporan',
            'totalTransaksi',
            'totalPendapatan',
            'judulPeriode'
        ));

        return $pdf->setPaper('a4', 'landscape')
            ->download('laporan-transaksi-eventspace.pdf');
    }
}
