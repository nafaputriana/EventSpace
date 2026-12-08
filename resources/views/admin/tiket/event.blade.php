<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tiket {{ $event->nama_event }} | EventSpace</title>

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

        .header {
            margin-bottom: 25px;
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

        .back {
            display: inline-block;
            margin-bottom: 15px;
            color: #1E3A8A;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .back:hover {
            color: #E11D48;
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

        .event-info {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 24px;
        }

        .info-box {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 9px;
            padding: 18px;
            box-shadow: 0 3px 12px rgba(15,23,42,0.04);
            min-width: 0;
        }

        .info-box span {
            display: block;
            font-size: 12px;
            color: #64748B;
            margin-bottom: 8px;
        }

        .info-box strong {
            display: block;
            color: #1E3A8A;
            font-size: 16px;
            overflow-wrap: anywhere;
        }

        .card {
            background: white;
            border-radius: 13px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(15,23,42,0.05);
            border: 1px solid #E2E8F0;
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
            line-height: 1.5;
        }

        .filter {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .filter input,
        .filter select {
            padding: 11px 13px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            font-size: 13px;
            background: white;
            color: #334155;
            outline: none;
        }

        .filter input {
            flex: 1;
            min-width: 220px;
        }

        .filter input:focus,
        .filter select:focus {
            border-color: #1E3A8A;
            box-shadow: 0 0 0 3px rgba(30,58,138,0.08);
        }

        .btn-search {
            padding: 11px 18px;
            background: #E11D48;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-search:hover {
            background: #BE123C;
        }

        .btn-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 18px;
            background: #E2E8F0;
            color: #334155;
            text-decoration: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-reset:hover {
            background: #CBD5E1;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 13px 12px;
            text-align: left;
            border-bottom: 1px solid #E2E8F0;
            font-size: 13px;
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

        .ticket-code {
            color: #1E3A8A;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            background: #E2E8F0;
            color: #334155;
        }

        .status.aktif {
            background: #DCFCE7;
            color: #166534;
        }

        .status.digunakan {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .status.dibatalkan {
            background: #FEE2E2;
            color: #991B1B;
        }

        .empty {
            text-align: center;
            padding: 28px;
            color: #64748B;
        }

        /* Pagination */
        .pagination-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 24px;
            padding-top: 30px;
            border-top: 1px solid #E2E8F0;
        }

        .pagination-info {
            color: #64748B;
            font-size: 14px;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-width: 76px;
            height: 44px;
            padding: 0 14px;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            background: white;
            color: #334155;
            text-decoration: none;
            font-size: 14px;
            line-height: 1;
            white-space: nowrap;
        }

        .pagination a:hover {
            border-color: #1E3A8A;
            color: #1E3A8A;
        }

        .pagination .active {
            min-width: 76px;
            background: #1E3A8A;
            border-color: #1E3A8A;
            color: white;
            font-weight: bold;
        }

        .pagination .disabled {
            background: #F8FAFC;
            color: #CBD5E1;
            cursor: not-allowed;
        }

        .pagination .ellipsis {
            min-width: 20px;
            padding: 0 4px;
            border: none;
            background: transparent;
        }

        @media (max-width: 900px) {
            .main {
                margin-left: 0;
            }

            .event-info {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .main {
                padding: 20px 14px;
            }

            .header h1 {
                font-size: 23px;
            }

            .card {
                padding: 18px;
            }

            .filter {
                flex-direction: column;
            }

            .filter input,
            .filter select,
            .btn-search,
            .btn-reset {
                width: 100%;
            }

            .pagination-wrapper {
                align-items: flex-start;
                flex-direction: column;
            }

            .pagination {
                gap: 7px;
            }

            .pagination a,
            .pagination span {
                min-width: 40px;
                height: 40px;
                padding: 0 10px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main">

    <header class="header">
        <div class="header-label">TRANSAKSI EVENTSPACE</div>

        <a href="{{ route('admin.tiket.index') }}" class="back">
            ← Kembali ke Daftar Acara
        </a>

        <h1>Data E-Ticket</h1>
        <p>
            Daftar tiket yang telah diterbitkan khusus untuk acara
            <strong>{{ $event->nama_event }}</strong>.
        </p>
    </header>

    <section class="event-info">

        <div class="info-box">
            <span>Nama Acara</span>
            <strong>{{ $event->nama_event }}</strong>
        </div>

        <div class="info-box">
            <span>Tanggal Acara</span>
            <strong>
                {{ $event->tanggal_event
                    ? \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('d F Y')
                    : '-' }}
            </strong>
        </div>

        <div class="info-box">
            <span>Jumlah E-Ticket</span>
            <strong>{{ $tikets->total() }} tiket</strong>
        </div>

    </section>

    <section class="card">

        <div class="card-heading">
            <h3>Daftar E-Ticket {{ $event->nama_event }}</h3>
            <p>
                Informasi kode tiket, pemegang tiket, peserta, dan status tiket.
            </p>
        </div>

        <form
            method="GET"
            action="{{ route('admin.tiket.event', $event->id) }}"
            class="filter"
        >
            <input
                type="text"
                name="search"
                placeholder="Cari kode tiket atau nama pemegang..."
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">Semua Status</option>
                <option value="aktif" @selected(request('status') === 'aktif')>
                    Aktif
                </option>
                <option value="digunakan" @selected(request('status') === 'digunakan')>
                    Digunakan
                </option>
                <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>
                    Dibatalkan
                </option>
            </select>

            <button type="submit" class="btn-search">
                Cari / Filter
            </button>

            <a
                href="{{ route('admin.tiket.event', $event->id) }}"
                class="btn-reset"
            >
                Reset
            </a>
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Tiket</th>
                        <th>Nama Pemegang</th>
                        <th>Nama Peserta</th>
                        <th>Nama Acara</th>
                        <th>Status Tiket</th>
                        <th>Waktu Terbit</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($tikets as $tiket)
                        <tr>
                            <td>
                                {{ $tikets->firstItem() + $loop->index }}
                            </td>

                            <td class="ticket-code">
                                {{ $tiket->kode_tiket }}
                            </td>

                            <td>
                                {{ $tiket->nama_pemegang }}
                            </td>

                            <td>
                                {{ $tiket->detailPemesanan->pemesanan->nama_peserta ?? '-' }}
                            </td>

                            <td>
                                {{ $tiket->detailPemesanan->pemesanan->event->nama_event ?? $event->nama_event }}
                            </td>

                            <td>
                                <span class="status {{ strtolower($tiket->status) }}">
                                    {{ ucfirst($tiket->status) }}
                                </span>
                            </td>

                            <td>
                                {{ $tiket->waktu_diterbitkan
                                    ? waktuWib($tiket->waktu_diterbitkan, 'd-m-Y H:i')
                                    : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada e-ticket untuk acara ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($tikets->total() > 0)
            <div class="pagination-wrapper">

                <div class="pagination-info">
                    Menampilkan {{ $tikets->firstItem() }}
                    sampai {{ $tikets->lastItem() }}
                    dari {{ $tikets->total() }} tiket
                </div>

                @if ($tikets->hasPages())
                    <div class="pagination">

                        @if ($tikets->onFirstPage())
                            <span class="disabled">‹ Sebelumnya</span>
                        @else
                            <a href="{{ $tikets->previousPageUrl() }}">
                                ‹ Sebelumnya
                            </a>
                        @endif

                        @for ($page = 1; $page <= $tikets->lastPage(); $page++)
                            @if (
                                $page == 1 ||
                                $page == $tikets->lastPage() ||
                                abs($page - $tikets->currentPage()) <= 1
                            )
                                @if ($page == $tikets->currentPage())
                                    <span class="active">{{ $page }}</span>
                                @else
                                    <a href="{{ $tikets->appends(request()->query())->url($page) }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @elseif (abs($page - $tikets->currentPage()) == 2)
                                <span class="ellipsis">...</span>
                            @endif
                        @endfor

                        @if ($tikets->hasMorePages())
                            <a href="{{ $tikets->nextPageUrl() }}">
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

</body>
</html>
