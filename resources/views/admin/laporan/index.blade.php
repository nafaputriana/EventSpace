<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi - EventSpace</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #F1F5F9;
            color: #1E293B;
        }

        .main {
            margin-left: 245px;
            padding: 35px;
            min-height: 100vh;
        }

        /* HEADER */
        .header {
            margin-bottom: 28px;
            padding-bottom: 22px;
            border-bottom: 2px solid #FBCFE8;
        }

        .header-label {
            display: inline-block;
            background: #FFE4E6;
            color: #E11D48;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .header h1 {
            font-size: 29px;
            color: #1E3A8A;
            margin-bottom: 9px;
        }

        .header p {
            color: #64748B;
            font-size: 14px;
            line-height: 1.6;
        }

        /* RINGKASAN */
        .summary {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            padding: 23px;
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(15,23,42,0.05);
            border: 1px solid #E2E8F0;
            border-top: 4px solid #E11D48;
            min-width: 0;
        }

        .summary-card p {
            color: #64748B;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .summary-card h2 {
            color: #1E3A8A;
            font-size: 25px;
            overflow-wrap: anywhere;
        }

        /* CARD */
        .card {
            background: white;
            border-radius: 13px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(15,23,42,0.05);
            border: 1px solid #E2E8F0;
            min-width: 0;
        }

        .card-heading {
            border-left: 5px solid #E11D48;
            padding-left: 13px;
            margin-bottom: 22px;
        }

        .card-heading h3 {
            color: #1E3A8A;
            font-size: 18px;
            margin-bottom: 6px;
        }

        .card-heading p {
            font-size: 13px;
            color: #64748B;
            line-height: 1.6;
        }

        /* FILTER */
        .filter-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            align-items: end;
        }

        .filter-group {
            width: 100%;
            min-width: 0;
        }

        .filter-group label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-size: 13px;
            font-weight: bold;
        }

        .filter-group select,
        .filter-group input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            background: white;
            color: #334155;
            font-size: 13px;
            outline: none;
        }

        .filter-group select:focus,
        .filter-group input:focus {
            border-color: #1E3A8A;
            box-shadow: 0 0 0 3px rgba(30,58,138,0.08);
        }

        .filter-hidden {
            display: none !important;
        }

        .filter-actions {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
            grid-column: 1 / -1;
        }

        /* BUTTON */
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 17px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
            white-space: nowrap;
        }

        .button-primary {
            background: #E11D48;
            color: white;
        }

        .button-primary:hover {
            background: #BE123C;
        }

        .button-green {
            background: #16A34A;
            color: white;
        }

        .button-green:hover {
            background: #15803D;
        }

        .button-reset {
            background: #E2E8F0;
            color: #334155;
        }

        .button-reset:hover {
            background: #CBD5E1;
        }

        /* TABEL */
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        .table-header .card-heading {
            margin-bottom: 0;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1200px;
        }

        th,
        td {
            padding: 13px 12px;
            text-align: left;
            border-bottom: 1px solid #E2E8F0;
            font-size: 13px;
            vertical-align: middle;
            white-space: nowrap;
        }

        th {
            background: #F1F5F9;
            color: #334155;
            font-weight: bold;
        }

        tbody tr:hover {
            background: #F8FAFC;
        }

        .booking-code,
        .amount {
            color: #1E3A8A;
            font-weight: bold;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
            background: #E2E8F0;
            color: #334155;
        }

        .status-dibayar {
            background: #DCFCE7;
            color: #166534;
        }

        .status-pending {
            background: #FEF3C7;
            color: #92400E;
        }

        .status-kedaluwarsa {
            background: #FEE2E2;
            color: #991B1B;
        }

        .status-dibatalkan {
            background: #F1F5F9;
            color: #475569;
        }

        .status-terlambat {
            background: #FFEDD5;
            color: #9A3412;
        }

        .status-published {
            background: #DCFCE7;
            color: #166534;
        }

        .status-draft {
            background: #FEF3C7;
            color: #92400E;
        }

        .status-cancelled {
            background: #FEE2E2;
            color: #991B1B;
        }

        .status-refund-processing {
            background: #FEF3C7;
            color: #92400E;
        }

        .status-refund-success {
            background: #DCFCE7;
            color: #166534;
        }

        .status-refund-failed {
            background: #FEE2E2;
            color: #991B1B;
        }

        .payment-status {
            color: #475569;
            font-size: 12px;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 28px !important;
            color: #64748B;
            white-space: normal;
        }

        /* PAGINATION */
        .pagination-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 24px;
            padding-top: 25px;
            border-top: 1px solid #E2E8F0;
        }

        .pagination-info {
            color: #64748B;
            font-size: 13px;
        }

        .pagination-controls {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        .pagination-controls a,
        .pagination-controls span {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            border: 1px solid #E2E8F0;
            border-radius: 7px;
            background: white;
            color: #334155;
            text-decoration: none;
            font-size: 12px;
            white-space: nowrap;
        }

        .pagination-controls a:hover {
            border-color: #E11D48;
            color: #E11D48;
        }

        .pagination-controls .active {
            background: #1E3A8A;
            border-color: #1E3A8A;
            color: white;
            font-weight: bold;
        }

        .pagination-controls .disabled {
            background: #F8FAFC;
            color: #CBD5E1;
            cursor: not-allowed;
        }

        .pagination-controls .ellipsis {
            border: none;
            background: transparent;
            min-width: 20px;
        }

        /* RESPONSIVE */
        @media (max-width: 1000px) {
            .main {
                padding: 25px;
            }

            .filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .main {
                margin-left: 0;
                padding: 20px 14px;
            }

            .header h1 {
                font-size: 23px;
            }

            .card {
                padding: 18px;
            }

            .summary {
                grid-template-columns: 1fr;
            }

            .summary-card {
                padding: 19px;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .filter-actions {
                flex-direction: column;
            }

            .filter-actions .button {
                width: 100%;
            }

            .table-header {
                align-items: stretch;
                flex-direction: column;
            }

            .table-header > .button {
                width: 100%;
            }

            .pagination-wrapper {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main">

    <!-- HEADER -->
    <header class="header">
        <div class="header-label">LAPORAN EVENTSPACE</div>
        <h1>Laporan Transaksi</h1>
        <p>
            Lihat dan cetak laporan transaksi berdasarkan periode, tahun,
            acara, status pemesanan, dan status acara.
        </p>
    </header>

    <!-- RINGKASAN -->
    <section class="summary">

        <div class="summary-card">
            <p>Total Transaksi</p>
            <h2>{{ number_format($totalTransaksi, 0, ',', '.') }}</h2>
        </div>

        <div class="summary-card">
            <p>Total Pendapatan Bersih</p>
            <h2>Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
        </div>

    </section>

    <!-- FILTER LAPORAN -->
    <section class="card">

        <div class="card-heading">
            <h3>Filter Laporan</h3>
            <p>
                Pilih periode, tahun, acara, status pemesanan,
                atau status acara untuk menampilkan laporan.
            </p>
        </div>

        <form method="GET" action="{{ route('admin.laporan.index') }}" id="formFilter">

            @php
                $jenis = request('jenis_laporan', 'keseluruhan');
            @endphp

            <div class="filter-grid">

                <!-- JENIS LAPORAN -->
                <div class="filter-group">
                    <label for="jenis_laporan">Periode Laporan</label>

                    <select name="jenis_laporan" id="jenis_laporan">
                        <option value="keseluruhan" @selected($jenis == 'keseluruhan')>
                            Keseluruhan
                        </option>

                        <option value="bulanan" @selected($jenis == 'bulanan')>
                            Per Bulan
                        </option>

                        <option value="enam_bulan" @selected($jenis == 'enam_bulan')>
                            6 Bulan (Semester)
                        </option>

                        <option value="tahunan" @selected($jenis == 'tahunan')>
                            12 Bulan (Tahunan)
                        </option>

                        <option value="acara" @selected($jenis == 'acara')>
                            Per Acara
                        </option>

                        <option value="rentang_tanggal" @selected($jenis == 'rentang_tanggal')>
                            Rentang Tanggal
                        </option>
                    </select>
                </div>

                <!-- BULAN -->
                <div class="filter-group filter-hidden" id="filterBulan">
                    <label for="bulan">Pilih Bulan</label>

                    <select name="bulan" id="bulan">
                        <option value="">Pilih Bulan</option>

                        @foreach ([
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
                            12 => 'Desember'
                        ] as $nomor => $nama)
                            <option value="{{ $nomor }}" @selected(request('bulan') == $nomor)>
                                {{ $nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- SEMESTER -->
                <div class="filter-group filter-hidden" id="filterSemester">
                    <label for="semester">Pilih Semester</label>

                    <select name="semester" id="semester">
                        <option value="">Pilih Semester</option>

                        <option value="1" @selected(request('semester') == '1')>
                            Semester 1 (Januari - Juni)
                        </option>

                        <option value="2" @selected(request('semester') == '2')>
                            Semester 2 (Juli - Desember)
                        </option>
                    </select>
                </div>

                <!-- TAHUN -->
                <div class="filter-group filter-hidden" id="filterTahun">
                    <label for="tahun">Pilih Tahun</label>

                    <select name="tahun" id="tahun">
                        <option value="">Pilih Tahun</option>

                        @for ($tahun = now()->year; $tahun >= 2020; $tahun--)
                            <option value="{{ $tahun }}" @selected(request('tahun', now()->year) == $tahun)>
                                {{ $tahun }}
                            </option>
                        @endfor
                    </select>
                </div>

                <!-- ACARA -->
                <div class="filter-group filter-hidden" id="filterAcara">
                    <label for="event_id">Pilih Acara</label>

                    <select name="event_id" id="event_id">
                        <option value="">Pilih Acara</option>

                        @foreach ($events as $event)
                            <option value="{{ $event->id }}" @selected(request('event_id') == $event->id)>
                                {{ $event->nama_event }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- TANGGAL MULAI -->
                <div class="filter-group filter-hidden" id="filterTanggalMulai">
                    <label for="tanggal_mulai">Tanggal Mulai</label>

                    <input
                        type="date"
                        name="tanggal_mulai"
                        id="tanggal_mulai"
                        value="{{ request('tanggal_mulai') }}"
                    >
                </div>

                <!-- TANGGAL SELESAI -->
                <div class="filter-group filter-hidden" id="filterTanggalSelesai">
                    <label for="tanggal_selesai">Tanggal Selesai</label>

                    <input
                        type="date"
                        name="tanggal_selesai"
                        id="tanggal_selesai"
                        value="{{ request('tanggal_selesai') }}"
                    >
                </div>

                <!-- STATUS PEMESANAN -->
                <div class="filter-group">
                    <label for="status">Status Pemesanan</label>

                    <select name="status" id="status">
                        <option value="">Semua Status</option>

                        <option value="pending" @selected(request('status') == 'pending')>
                            Pending
                        </option>

                        <option value="dibayar" @selected(request('status') == 'dibayar')>
                            Dibayar
                        </option>

                        <option value="kedaluwarsa" @selected(request('status') == 'kedaluwarsa')>
                            Kedaluwarsa
                        </option>

                        <option value="dibatalkan" @selected(request('status') == 'dibatalkan')>
                            Dibatalkan
                        </option>

                        <option value="terlambat" @selected(request('status') == 'terlambat')>
                            Terlambat
                        </option>
                    </select>
                </div>

                <!-- STATUS ACARA -->
                <div class="filter-group">
                    <label for="status_acara">Status Acara</label>

                    <select name="status_acara" id="status_acara">
                        <option value="">Semua Status Acara</option>

                        <option value="published" @selected(request('status_acara') == 'published')>
                            Dipublikasikan
                        </option>

                        <option value="draft" @selected(request('status_acara') == 'draft')>
                            Draft
                        </option>

                        <option value="cancelled" @selected(request('status_acara') == 'cancelled')>
                            Dibatalkan
                        </option>
                    </select>
                </div>

                <!-- TOMBOL -->
                <div class="filter-actions">
                    <button type="submit" class="button button-primary">
                        Terapkan Filter
                    </button>

                    <a
                        href="{{ route('admin.laporan.index') }}"
                        class="button button-reset"
                    >
                        Reset
                    </a>
                </div>

            </div>
        </form>

    </section>

    <!-- DATA TRANSAKSI -->
    <section class="card">

        <div class="table-header">

            <div class="card-heading">
                <h3>Data Transaksi</h3>
                <p>
                    Periode: {{ $judulPeriode }}
                </p>
            </div>

            <a
                href="{{ route('admin.laporan.pdf', request()->query()) }}"
                class="button button-green"
            >
                Cetak Laporan PDF
            </a>

        </div>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pemesanan</th>
                        <th>Peserta</th>
                        <th>Nama Acara</th>
                        <th>Tanggal Pemesanan</th>
                        <th>Total Harga</th>
                        <th>Status Pemesanan</th>
                        <th>Status Acara</th>
                        <th>Status Pembayaran</th>
                        <th>Status Refund</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($laporan as $index => $item)

                        @php
                            $pembayaran = $item->pembayaran->first();

                            $statusAcara = $item->event?->status;

                            $labelStatusAcara = match ($statusAcara) {
                                'published' => 'Dipublikasikan',
                                'draft' => 'Draft',
                                'cancelled' => 'Dibatalkan',
                                default => '-',
                            };

                            $statusRefund = $pembayaran?->status_refund;

                            $labelStatusRefund = match ($statusRefund) {
                                'processing' => 'Diproses',
                                'success' => 'Berhasil',
                                'failed' => 'Gagal',
                                default => '-',
                            };
                        @endphp

                        <tr>
                            <td>
                                {{ $laporan->firstItem() + $index }}
                            </td>

                            <td class="booking-code">
                                {{ $item->kode_pemesanan }}
                            </td>

                            <td>{{ $item->nama_peserta }}</td>

                            <td>{{ $item->nama_event }}</td>

                            <td>
                                {{ waktuWib($item->created_at, 'd-m-Y H:i') }}
                            </td>

                            <td class="amount">
                                Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                            </td>

                            <!-- STATUS PEMESANAN -->
                            <td>
                                <span class="status status-{{ $item->status }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>

                            <!-- STATUS ACARA -->
                            <td>
                                <span class="status status-{{ $statusAcara ?? '' }}">
                                    {{ $labelStatusAcara }}
                                </span>
                            </td>

                            <!-- STATUS PEMBAYARAN -->
                            <td class="payment-status">
                                {{ $pembayaran?->status_pembayaran ?? '-' }}
                            </td>

                            <!-- STATUS REFUND -->
                            <td>
                                @if ($statusRefund)
                                    <span class="status status-refund-{{ $statusRefund }}">
                                        {{ $labelStatusRefund }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="empty">
                                Tidak ada transaksi untuk filter yang dipilih.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        <!-- PAGINATION -->
        @if ($laporan->total() > 0)

            <div class="pagination-wrapper">

                <div class="pagination-info">
                    Menampilkan {{ $laporan->firstItem() }}
                    sampai {{ $laporan->lastItem() }}
                    dari {{ $laporan->total() }} transaksi
                </div>

                @if ($laporan->hasPages())

                    <div class="pagination-controls">

                        @if ($laporan->onFirstPage())
                            <span class="disabled">‹ Sebelumnya</span>
                        @else
                            <a href="{{ $laporan->previousPageUrl() }}">
                                ‹ Sebelumnya
                            </a>
                        @endif

                        @for ($page = 1; $page <= $laporan->lastPage(); $page++)

                            @if (
                                $page == 1 ||
                                $page == $laporan->lastPage() ||
                                abs($page - $laporan->currentPage()) <= 1
                            )

                                @if ($page == $laporan->currentPage())
                                    <span class="active">{{ $page }}</span>
                                @else
                                    <a href="{{ $laporan->appends(request()->query())->url($page) }}">
                                        {{ $page }}
                                    </a>
                                @endif

                            @elseif (abs($page - $laporan->currentPage()) == 2)

                                <span class="ellipsis">...</span>

                            @endif

                        @endfor

                        @if ($laporan->hasMorePages())
                            <a href="{{ $laporan->nextPageUrl() }}">
                                Berikutnya ›
                            </a>
                        @else
                            <span class="disabled">Berikutnya ›</span>
                        @endif

                    </div>

                @endif

            </div>

        @endif

    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const jenis = document.getElementById('jenis_laporan');

    const filterBulan = document.getElementById('filterBulan');
    const filterSemester = document.getElementById('filterSemester');
    const filterTahun = document.getElementById('filterTahun');
    const filterAcara = document.getElementById('filterAcara');
    const filterTanggalMulai = document.getElementById('filterTanggalMulai');
    const filterTanggalSelesai = document.getElementById('filterTanggalSelesai');

    const bulan = document.getElementById('bulan');
    const semester = document.getElementById('semester');
    const tahun = document.getElementById('tahun');
    const acara = document.getElementById('event_id');
    const tanggalMulai = document.getElementById('tanggal_mulai');
    const tanggalSelesai = document.getElementById('tanggal_selesai');

    function aturFilter() {
        const pilihan = jenis.value;

        const tampilkan = (elemen, aktif) => {
            elemen.classList.toggle('filter-hidden', !aktif);
        };

        tampilkan(filterBulan, pilihan === 'bulanan');
        tampilkan(filterSemester, pilihan === 'enam_bulan');

        tampilkan(
            filterTahun,
            ['bulanan', 'enam_bulan', 'tahunan'].includes(pilihan)
        );

        tampilkan(filterAcara, pilihan === 'acara');

        tampilkan(filterTanggalMulai, pilihan === 'rentang_tanggal');
        tampilkan(filterTanggalSelesai, pilihan === 'rentang_tanggal');

        bulan.required = pilihan === 'bulanan';
        semester.required = pilihan === 'enam_bulan';

        tahun.required = [
            'bulanan',
            'enam_bulan',
            'tahunan'
        ].includes(pilihan);

        acara.required = pilihan === 'acara';

        tanggalMulai.required = pilihan === 'rentang_tanggal';
        tanggalSelesai.required = pilihan === 'rentang_tanggal';
    }

    jenis.addEventListener('change', aturFilter);

    aturFilter();
});
</script>

</body>
</html>
