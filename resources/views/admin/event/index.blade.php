<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Acara | EventSpace</title>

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

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 25px;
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
            color: #1E3A8A;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .header p {
            color: #64748B;
            font-size: 14px;
            line-height: 1.6;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .header-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
            white-space: nowrap;
        }

        .category-button {
            background: white;
            color: #1E3A8A;
            border: 1px solid #CBD5E1;
        }

        .category-button:hover {
            background: #EFF6FF;
            border-color: #1E3A8A;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #DCFCE7;
            color: #166534;
            border-left: 4px solid #16A34A;
        }

        .alert-error {
            background: #FFE4E6;
            color: #BE123C;
            border-left: 4px solid #E11D48;
        }

        .card {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(15, 23, 42, 0.04);
        }

        .card-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 23px;
        }

        .card-heading h2 {
            color: #1E3A8A;
            font-size: 19px;
            margin-bottom: 6px;
        }

        .card-heading p {
            color: #64748B;
            font-size: 13px;
            line-height: 1.5;
        }

        .add-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: #1E3A8A;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
            transition: 0.2s;
        }

        .add-button:hover {
            background: #E11D48;
            transform: translateY(-1px);
        }

        .filter-area {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 11px;
            padding: 19px;
            margin-bottom: 23px;
        }

        .filter-title {
            color: #1E3A8A;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 14px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: minmax(180px, 1.5fr) repeat(3, minmax(130px, 1fr)) auto auto;
            gap: 10px;
            align-items: center;
        }

        .filter-form input,
        .filter-form select {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            background: white;
            color: #334155;
            font-size: 12px;
            outline: none;
            min-width: 0;
        }

        .filter-form input:focus,
        .filter-form select:focus {
            border-color: #1E3A8A;
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.08);
        }

        .search-button,
        .reset-button {
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 15px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: 0.2s;
        }

        .search-button {
            background: #1E3A8A;
            color: white;
            border: none;
        }

        .search-button:hover {
            background: #E11D48;
        }

        .reset-button {
            background: white;
            border: 1px solid #CBD5E1;
            color: #64748B;
        }

        .reset-button:hover {
            background: #F1F5F9;
        }

        .table-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
            color: #64748B;
            font-size: 12px;
        }

        .total-label {
            background: #EFF6FF;
            color: #1E40AF;
            padding: 7px 11px;
            border-radius: 7px;
            font-weight: bold;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #E2E8F0;
            border-radius: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        thead {
            background: #1E3A8A;
            color: white;
        }

        th {
            padding: 15px 14px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        td {
            padding: 15px 14px;
            border-bottom: 1px solid #E2E8F0;
            font-size: 13px;
            color: #475569;
            vertical-align: middle;
            line-height: 1.5;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #FFF8F9;
        }

        .number-column {
            width: 55px;
            color: #94A3B8;
        }

        .event-name {
            display: block;
            color: #1E3A8A;
            font-weight: bold;
            max-width: 220px;
            overflow-wrap: anywhere;
        }

        .category-label {
            display: inline-block;
            background: #EFF6FF;
            color: #1D4ED8;
            padding: 6px 9px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: bold;
        }

        .location-text {
            display: block;
            max-width: 180px;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-draft {
            background: #FEF3C7;
            color: #92400E;
        }

        .status-published {
            background: #DCFCE7;
            color: #166534;
        }

        .status-cancelled {
            background: #FEE2E2;
            color: #991B1B;
        }

        .publish-button {
        background: #DCFCE7;
        color: #166534;
        border: none;
        padding: 7px 12px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
}

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 7px;
            white-space: nowrap;
        }

        .action-buttons form {
            margin: 0;
        }

        .edit-button,
        .delete-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 57px;
            padding: 8px 11px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .edit-button {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .edit-button:hover {
            background: #BFDBFE;
        }

        .delete-button {
            background: #FFE4E6;
            color: #BE123C;
            border: none;
        }

        .delete-button:hover {
            background: #FECDD3;
        }

        .empty {
            text-align: center;
            padding: 50px 20px !important;
        }

        .empty-icon {
            font-size: 34px;
            margin-bottom: 12px;
            color: #E11D48;
        }

        .empty h3 {
            color: #1E3A8A;
            font-size: 16px;
            margin-bottom: 7px;
        }

        .empty p {
            color: #64748B;
            font-size: 13px;
            margin-bottom: 16px;
        }

        .empty-add {
            display: inline-flex;
            background: #1E3A8A;
            color: white;
            padding: 10px 15px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
        }

        .empty-add:hover {
            background: #E11D48;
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
    flex-wrap: wrap;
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
    pointer-events: none;
}

@media (max-width: 600px) {
    .pagination-area {
        align-items: flex-start;
        flex-direction: column;
    }
}


@media (max-width: 600px) {
    .pagination nav > div:last-child {
        align-items: flex-start;
        flex-direction: column;
    }
}



        @media (max-width: 1250px) {
            .filter-form {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 900px) {
            .main {
                margin-left: 220px;
                padding: 24px 18px;
            }

            .card {
                padding: 20px;
            }

            .filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .main {
                margin-left: 0;
                padding: 20px 14px;
            }

            .header {
                align-items: flex-start;
            }

            .header h1 {
                font-size: 23px;
            }

            .header-actions {
                width: 100%;
            }

            .header-button {
                flex: 1;
            }

            .card {
                padding: 16px;
            }

            .filter-area {
                padding: 14px;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            .search-button,
            .reset-button {
                width: 100%;
            }

            .card-heading {
                align-items: flex-start;
            }

            .add-button {
                width: 100%;
            }

            .table-info {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main">

    <header class="header">
        <div>
            <div class="header-label">PENGELOLAAN EVENTSPACE</div>
            <h1>Manajemen Acara</h1>
            <p>Kelola informasi acara, kategori, dan jenis tiket dalam satu tempat.</p>
        </div>

        <div class="header-actions">
            <a href="{{ route('admin.kategori.index') }}"
               class="header-button category-button">
                Kelola Kategori
            </a>
        </div>
    </header>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    <section class="card">

        <div class="card-heading">
            <div>
                <h2>Daftar Acara</h2>
                <p>Pilih acara untuk mengelola informasi dan tiketnya.</p>
            </div>

            <a href="{{ route('admin.event.create') }}" class="add-button">
                + Tambah Acara
            </a>
        </div>

        <div class="filter-area">
            <div class="filter-title">Filter dan Pencarian Acara</div>

            <form action="{{ route('admin.event.index') }}"
                  method="GET"
                  class="filter-form">

                <input
                    type="text"
                    name="search"
                    placeholder="Cari nama acara..."
                    value="{{ request('search') }}"
                >

                <select name="kategori_id">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}"
                            {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                <select name="status">
                <option value="">Semua Acara</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Masih Aktif</option>
                <option value="berlangsung" {{ request('status') == 'berlangsung' ? 'selected' : '' }}>Sudah Berlangsung</option>
                <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>

                <select name="sort">
                    <option value="">Urutan Terbaru</option>
                    <option value="tanggal_asc" {{ request('sort') == 'tanggal_asc' ? 'selected' : '' }}>Tanggal Terlama</option>
                    <option value="tanggal_desc" {{ request('sort') == 'tanggal_desc' ? 'selected' : '' }}>Tanggal Terbaru</option>
                    <option value="nama_asc" {{ request('sort') == 'nama_asc' ? 'selected' : '' }}>Nama A-Z</option>
                    <option value="nama_desc" {{ request('sort') == 'nama_desc' ? 'selected' : '' }}>Nama Z-A</option>
                </select>

                <button type="submit" class="search-button">Terapkan</button>

                <a href="{{ route('admin.event.index') }}" class="reset-button">
                    Reset
                </a>
            </form>
        </div>

        <div class="table-info">
            <span>Daftar acara EventSpace</span>
            <span class="total-label">Total: {{ $events->total() }} acara</span>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width: 55px;">No.</th>
                        <th>Nama Acara</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($events as $index => $event)
                        <tr>
                            <td class="number-column">
                                {{ $events->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="event-name">
                                    {{ $event->nama_event }}
                                </span>
                            </td>

                            <td>
                                <span class="category-label">
                                    {{ $event->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($event->tanggal_event)->format('d-m-Y') }}
                            </td>

                            <td>
                                <span class="location-text">{{ $event->lokasi }}</span>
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

                            <td>
                                <div class="action-buttons">
    <a href="{{ route('admin.event.edit', $event->id) }}"
       class="edit-button">
        Edit
    </a>

    @if ($event->status === 'draft')
    <form action="{{ route('admin.event.publish', $event->id) }}"
          method="POST"
          onsubmit="return confirm('Publikasikan acara ini? Acara akan dapat dilihat pengunjung jika tanggalnya belum lewat.');">
        @csrf
        @method('PATCH')
        <button type="submit" class="publish-button">Publikasikan</button>
    </form>
@endif

    @if ($event->status !== 'cancelled')
        <form action="{{ route('admin.event.cancel', $event->id) }}"
              method="POST"
              onsubmit="return confirm('Yakin ingin membatalkan acara ini? Semua pembayaran berhasil akan diproses untuk refund penuh.');">
            @csrf
            @method('PATCH')

            <button type="submit" class="delete-button">
                Batalkan
            </button>
        </form>
    @endif

    <form action="{{ route('admin.event.destroy', $event->id) }}"
          method="POST"
          onsubmit="return confirm('Yakin ingin menghapus acara ini?');">
        @csrf
        @method('DELETE')

        <button type="submit" class="delete-button">
            Hapus
        </button>
    </form>
</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                <div class="empty-icon">▣</div>
                                <h3>Acara Tidak Ditemukan</h3>
                                <p>Belum ada acara yang sesuai dengan pencarian atau filter.</p>
                                <a href="{{ route('admin.event.index') }}" class="empty-add">
                                    Tampilkan Semua Acara
                                </a>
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
                @if ($page == $events->currentPage())
                    <span class="page-link active">{{ $page }}</span>
                @else
                    <a href="{{ $events->appends(request()->query())->url($page) }}"
                       class="page-link">
                        {{ $page }}
                    </a>
                @endif
            @endfor

            <a href="{{ $events->nextPageUrl() ?? '#' }}"
               class="page-link {{ !$events->hasMorePages() ? 'disabled' : '' }}">
                Selanjutnya ›
            </a>

        </div>
    @endif

</div>

    </section>

</main>

</body>
</html>
