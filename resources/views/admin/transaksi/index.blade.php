<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi | EventSpace</title>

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
            padding: 32px;
            min-height: 100vh;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 15px;
            margin-bottom: 22px;
            background: white;
            color: #1E3A8A;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
        }

        .back-link:hover {
            background: #1E3A8A;
            color: white;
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

        .header h1 {
            font-size: 28px;
            color: #1E3A8A;
            margin-bottom: 8px;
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
            margin-bottom: 24px;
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

        .filter-form {
            display: grid;
            grid-template-columns: minmax(180px, 2fr) repeat(3, minmax(140px, 1fr)) auto auto;
            gap: 12px;
            align-items: end;
            margin-bottom: 23px;
            padding: 18px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
        }

        .filter-group label {
            display: block;
            margin-bottom: 7px;
            color: #475569;
            font-size: 12px;
            font-weight: bold;
        }

        .filter-group input,
        .filter-group select {
            width: 100%;
            height: 39px;
            padding: 0 10px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            background: white;
            color: #334155;
            font-size: 12px;
            outline: none;
        }

        .filter-group input:focus,
        .filter-group select:focus {
            border-color: #1E3A8A;
        }

        .btn {
            height: 39px;
            padding: 0 15px;
            border: none;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-filter {
            background: #1E3A8A;
            color: white;
        }

        .btn-filter:hover {
            background: #172554;
        }

        .btn-reset {
            background: #E2E8F0;
            color: #475569;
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
            min-width: 900px;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #E2E8F0;
            font-size: 13px;
        }

        th {
            background: #F1F5F9;
            color: #334155;
            font-weight: bold;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #F8FAFC;
        }

        .event-name {
            color: #1E3A8A;
            font-weight: bold;
        }

        .event-date {
            color: #64748B;
            white-space: nowrap;
        }

        .category {
            color: #475569;
        }

        .count {
            font-weight: bold;
            color: #1E3A8A;
            white-space: nowrap;
        }

        .amount {
            color: #1E3A8A;
            font-weight: bold;
            white-space: nowrap;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-published {
            background: #DCFCE7;
            color: #166534;
        }
        .status-completed {
            background: #E0E7FF;
            color: #3730A3;
        }

        .status-draft {
            background: #FEF3C7;
            color: #92400E;
        }

        .status-cancelled {
            background: #FFE4E6;
            color: #BE123C;
        }

        .detail {
            display: inline-block;
            color: #E11D48;
            text-decoration: none;
            font-weight: bold;
            padding: 8px 12px;
            border: 1px solid #FDA4AF;
            border-radius: 6px;
            font-size: 12px;
            white-space: nowrap;
            transition: .2s;
        }

        .detail:hover {
            background: #E11D48;
            color: white;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #64748B;
        }


.pagination-area {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 16px;
    padding-top: 14px;
    border-top: 1px solid #E2E8F0;
}

.pagination-info {
    color: #64748B;
    font-size: 12px;
    font-weight: normal;
}

.pagination {
    display: flex;
    align-items: center;
    gap: 4px;
}

.page-link {
    min-width: 30px;
    height: 30px;
    padding: 0 8px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    background: white;
    color: #1E3A8A;
    text-decoration: none;
    font-size: 12px;
    transition: 0.2s;
}

.page-link:hover {
    background: #EFF6FF;
    border-color: #CBD5E1;
}

.page-link.active {
    background: #1E3A8A;
    border-color: #1E3A8A;
    color: white;
    font-weight: bold;
}

.page-link.disabled {
    background: #F8FAFC;
    color: #94A3B8;
    cursor: not-allowed;
}


        @media (max-width: 1100px) {
            .filter-form {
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
                padding: 17px;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            .pagination-area {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main">

    <a href="{{ route('admin.dashboard') }}" class="back-link">
        ← Kembali ke Dashboard
    </a>

    <header class="header">
        <div class="header-label">TRANSAKSI EVENTSPACE</div>
        <h1>Transaksi</h1>
        <p>
            Kelola seluruh data pemesanan, pembayaran, tiket, dan refund
            berdasarkan masing-masing acara dalam satu halaman terpadu.
        </p>
    </header>

    <section class="card">

        <div class="card-heading">
            <h3>Daftar Acara</h3>
            <p>
                Pilih acara untuk melihat ringkasan dan seluruh aktivitas
                transaksinya, termasuk pemesanan, pembayaran, tiket, dan refund.
            </p>
        </div>

        <form action="{{ route('admin.transaksi.index') }}"
              method="GET"
              class="filter-form">

            <div class="filter-group">
                <label for="search">Cari Nama Acara</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    placeholder="Masukkan nama acara..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="filter-group">
                <label for="status">Status Acara</label>
                <select name="status" id="status">
    <option value="">Semua Acara</option>
    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>
        Draft
    </option>
    <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>
        Masih Aktif
    </option>
    <option value="berlangsung" {{ request('status') == 'berlangsung' ? 'selected' : '' }}>
        Sudah Berlangsung
    </option>
    <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>
        Dibatalkan
    </option>
</select>
            </div>

            <div class="filter-group">
                <label for="kategori_id">Kategori</label>
                <select name="kategori_id" id="kategori_id">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kategori)
                        <option
                            value="{{ $kategori->id }}"
                            {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}
                        >
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group">
                <label for="sort">Urutan Acara</label>
                <select name="sort" id="sort">
                    <option value="terbaru" {{ request('sort', 'terbaru') == 'terbaru' ? 'selected' : '' }}>
                        Terbaru
                    </option>
                    <option value="terlama" {{ request('sort') == 'terlama' ? 'selected' : '' }}>
                        Terlama
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-filter">
                Terapkan
            </button>

            <a href="{{ route('admin.transaksi.index') }}" class="btn btn-reset">
                Reset
            </a>

        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Acara</th>
                        <th>Kategori</th>
                        <th>Tanggal Acara</th>
                        <th>Status Acara</th>
                        <th>Jumlah Pemesanan</th>
                        <th>Total Nilai Pemesanan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td>{{ $events->firstItem() + $loop->index }}</td>

                            <td>
                                <div class="event-name">
                                    {{ $event->nama_event }}
                                </div>
                            </td>

                            <td class="category">
                                {{ $event->kategori->nama_kategori ?? '-' }}
                            </td>

                            <td class="event-date">
                                {{ \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('d F Y') }}
                            </td>

                            <td>
                                @php
    $tanggalEvent = substr((string) $event->tanggal_event, 0, 10);

    if ($event->status === 'draft') {
        $labelStatus = 'Draft';
        $classStatus = 'status-draft';
    } elseif ($event->status === 'cancelled') {
        $labelStatus = 'Dibatalkan';
        $classStatus = 'status-cancelled';
    } elseif ($tanggalEvent < now('Asia/Jakarta')->toDateString()) {
        $labelStatus = 'Sudah Berlangsung';
        $classStatus = 'status-completed';
    } else {
        $labelStatus = 'Masih Aktif';
        $classStatus = 'status-published';
    }
@endphp

<span class="status {{ $classStatus }}">
    {{ $labelStatus }}
</span>
                            </td>

                            <td class="count">
                                {{ $event->pemesanan_count }} pemesanan
                            </td>

                            <td class="amount">
                                Rp{{ number_format($event->pemesanan_sum_total_harga ?? 0, 0, ',', '.') }}
                            </td>

                            <td>
                                <a href="{{ route('admin.transaksi.event', $event->id) }}"
                                   class="detail">
                                    Lihat Transaksi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                Tidak ada acara yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-area">

            <div class="pagination-info">
                @if ($events->total() > 0)
                    Menampilkan {{ $events->firstItem() }}
                    sampai {{ $events->lastItem() }}
                    dari {{ $events->total() }} acara
                @else
                    Tidak ada data acara
                @endif
            </div>

            @if ($events->hasPages())
                <div class="pagination">

                    <a href="{{ $events->previousPageUrl() ?? '#' }}"
                       class="page-link {{ $events->onFirstPage() ? 'disabled' : '' }}">
                        ‹ Sebelumnya
                    </a>

                    @php
                        $startPage = max(1, $events->currentPage() - 2);
                        $endPage = min($events->lastPage(), $events->currentPage() + 2);
                    @endphp

                    @for ($page = $startPage; $page <= $endPage; $page++)
                        <a href="{{ $events->url($page) }}"
                           class="page-link {{ $events->currentPage() == $page ? 'active' : '' }}">
                            {{ $page }}
                        </a>
                    @endfor

                    <a href="{{ $events->nextPageUrl() ?? '#' }}"
                       class="page-link {{ !$events->hasMorePages() ? 'disabled' : '' }}">
                        Berikutnya ›
                    </a>

                </div>
            @endif

        </div>

    </section>

</main>

</body>
</html>
