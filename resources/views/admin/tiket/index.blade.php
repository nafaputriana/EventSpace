<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tiket - EventSpace</title>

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

        .card {
            background: white;
            border-radius: 13px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(15,23,42,.05);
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
            box-shadow: 0 0 0 3px rgba(30,58,138,.08);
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
            min-width: 750px;
        }

        th, td {
            padding: 14px 12px;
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

        .event-name {
            color: #1E3A8A;
            font-weight: bold;
        }

        .count {
            display: inline-block;
            padding: 6px 11px;
            background: #DBEAFE;
            color: #1E40AF;
            border-radius: 20px;
            font-weight: bold;
            font-size: 12px;
        }

        .btn-detail {
            display: inline-block;
            padding: 8px 13px;
            background: #1E3A8A;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
        }

        .btn-detail:hover {
            background: #172554;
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
        <h1>Data Tiket</h1>
        <p>
            Pilih acara untuk melihat e-ticket yang telah diterbitkan kepada peserta.
        </p>
    </header>

    <section class="card">

        <div class="card-heading">
            <h3>Daftar Acara</h3>
            <p>
                Jumlah e-ticket yang telah diterbitkan untuk setiap acara.
            </p>
        </div>

        <form
            method="GET"
            action="{{ route('admin.tiket.index') }}"
            class="filter"
        >
            <input
                type="text"
                name="search"
                placeholder="Cari nama acara..."
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">Semua Status Acara</option>

                <option value="draft" @selected(request('status') == 'draft')>
                    Draft
                </option>

                <option value="published" @selected(request('status') == 'published')>
                    Published
                </option>

                <option value="cancelled" @selected(request('status') == 'cancelled')>
                    Cancelled
                </option>
            </select>

            <button type="submit" class="btn-search">
                Cari / Filter
            </button>

            <a
                href="{{ route('admin.tiket.index') }}"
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
                        <th>Nama Acara</th>
                        <th>Tanggal Acara</th>
                        <th>Lokasi</th>
                        <th>Jumlah E-Ticket</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td>
                                {{ $events->firstItem() + $loop->index }}
                            </td>

                            <td class="event-name">
                                {{ $event->nama_event }}
                            </td>

                            <td>
                                {{ $event->tanggal_event
                                    ? \Carbon\Carbon::parse($event->tanggal_event)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $event->lokasi ?? '-' }}
                            </td>

                            <td>
                                <span class="count">
                                    {{ $event->jumlah_tiket }} tiket
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.tiket.event', $event->id) }}"
                                    class="btn-detail"
                                >
                                    Lihat Tiket
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada acara.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($events->total() > 0)
            <div class="pagination-wrapper">

                <div class="pagination-info">
                    Menampilkan {{ $events->firstItem() }}
                    sampai {{ $events->lastItem() }}
                    dari {{ $events->total() }} acara
                </div>

                @if ($events->hasPages())
                    <div class="pagination">

                        @if ($events->onFirstPage())
                            <span class="disabled">‹ Sebelumnya</span>
                        @else
                            <a href="{{ $events->previousPageUrl() }}">
                                ‹ Sebelumnya
                            </a>
                        @endif

                        @for ($page = 1; $page <= $events->lastPage(); $page++)
                            @if (
                                $page == 1 ||
                                $page == $events->lastPage() ||
                                abs($page - $events->currentPage()) <= 1
                            )
                                @if ($page == $events->currentPage())
                                    <span class="active">{{ $page }}</span>
                                @else
                                    <a href="{{ $events->appends(request()->query())->url($page) }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @elseif (abs($page - $events->currentPage()) == 2)
                                <span class="ellipsis">...</span>
                            @endif
                        @endfor

                        @if ($events->hasMorePages())
                            <a href="{{ $events->nextPageUrl() }}">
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
