<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Acara - EventSpace</title>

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

        .back {
            display: inline-block;
            margin-bottom: 18px;
            color: #1E3A8A;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .back:hover {
            color: #E11D48;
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
            padding: 17px;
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
            min-width: 1050px;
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

        .transaction-id {
            color: #1E3A8A;
            font-weight: bold;
        }

        .amount {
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

        .status.success {
            background: #DCFCE7;
            color: #166534;
        }

        .status.pending {
            background: #FEF3C7;
            color: #92400E;
        }

        .status.late,
        .status.expire {
            background: #FEE2E2;
            color: #991B1B;
        }

        .detail {
            display: inline-block;
            color: #E11D48;
            text-decoration: none;
            font-weight: bold;
            padding: 6px 11px;
            border: 1px solid #FDA4AF;
            border-radius: 6px;
            font-size: 12px;
            transition: 0.2s;
        }

        .detail:hover {
            background: #E11D48;
            color: white;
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
            padding-top: 20px;
            border-top: 1px solid #E2E8F0;
        }

        .pagination-info {
            color: #64748B;
            font-size: 13px;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-width: 48px;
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
                flex-wrap: wrap;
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

    <a href="{{ route('admin.pembayaran.index') }}" class="back">
        ← Kembali ke Daftar Acara
    </a>

    <header class="header">
        <div class="header-label">TRANSAKSI EVENTSPACE</div>
        <h1>Data Pembayaran</h1>
        <p>
            Daftar transaksi pembayaran untuk acara:
            <strong>{{ $event->nama_event }}</strong>
        </p>
    </header>

    <section class="card">

        <div class="card-heading">
            <h3>Riwayat Pembayaran</h3>
            <p>Informasi pembayaran peserta pada acara ini.</p>
        </div>

        <form
            action="{{ route('admin.pembayaran.event', $event->id) }}"
            method="GET"
            class="filter"
        >
            <input
                type="text"
                name="search"
                placeholder="Cari ID transaksi Midtrans..."
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">Semua Status</option>
                <option value="pending" @selected(request('status') == 'pending')>
                    Pending
                </option>
                <option value="success" @selected(request('status') == 'success')>
                    Success
                </option>
                <option value="late" @selected(request('status') == 'late')>
                    Late
                </option>
                <option value="expire" @selected(request('status') == 'expire')>
                    Expire
                </option>
            </select>

            <button type="submit" class="btn-search">
                Cari / Filter
            </button>

            <a
                href="{{ route('admin.pembayaran.event', $event->id) }}"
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
                        <th>ID Transaksi</th>
                        <th>Peserta</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Waktu Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pembayaran as $item)
                        <tr>
                            <td>
                                {{ $pembayaran->firstItem() + $loop->index }}
                            </td>

                            <td class="transaction-id">
                                {{ $item->order_id_midtrans ?? '-' }}
                            </td>

                            <td>
                                {{ $item->pemesanan->nama_peserta ?? '-' }}
                            </td>

                            <td>
                                {{ strtoupper($item->metode_pembayaran ?? '-') }}
                            </td>

                            <td class="amount">
                                Rp{{ number_format($item->jumlah_pembayaran ?? 0, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status {{ strtolower($item->status_pembayaran ?? '') }}">
                                    {{ ucfirst($item->status_pembayaran ?? '-') }}
                                </span>
                            </td>

                            <td>
                                {{ $item->waktu_pembayaran
                                    ? waktuWib($item->waktu_pembayaran, 'd-m-Y H:i')
                                    : '-' }}
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.pembayaran.show', $item->id) }}"
                                    class="detail"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                Belum ada transaksi pembayaran untuk acara ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pembayaran->total() > 0)
            <div class="pagination-wrapper">

                <div class="pagination-info">
                    Menampilkan {{ $pembayaran->firstItem() }}
                    sampai {{ $pembayaran->lastItem() }}
                    dari {{ $pembayaran->total() }} pembayaran
                </div>

                @if ($pembayaran->hasPages())
                    <div class="pagination">

                        @if ($pembayaran->onFirstPage())
                            <span class="disabled">‹ Sebelumnya</span>
                        @else
                            <a href="{{ $pembayaran->previousPageUrl() }}">
                                ‹ Sebelumnya
                            </a>
                        @endif

                        @for ($page = 1; $page <= $pembayaran->lastPage(); $page++)
                            @if (
                                $page == 1 ||
                                $page == $pembayaran->lastPage() ||
                                abs($page - $pembayaran->currentPage()) <= 1
                            )
                                @if ($page == $pembayaran->currentPage())
                                    <span class="active">{{ $page }}</span>
                                @else
                                    <a href="{{ $pembayaran->appends(request()->query())->url($page) }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @elseif (abs($page - $pembayaran->currentPage()) == 2)
                                <span class="ellipsis">...</span>
                            @endif
                        @endfor

                        @if ($pembayaran->hasMorePages())
                            <a href="{{ $pembayaran->nextPageUrl() }}">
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
