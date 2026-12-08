<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Jenis Tiket | EventSpace</title>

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

        /* SIDEBAR */
        .sidebar {
            width: 245px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #1E3A8A;
            color: white;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 10;
            box-shadow: 3px 0 12px rgba(15,23,42,0.12);
        }

        .brand {
            min-height: 75px;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 23px;
            color: white;
            border-bottom: 1px solid rgba(255,255,255,0.15);
            flex-shrink: 0;
        }

        .brand svg {
            width: 30px;
            height: 38px;
            flex-shrink: 0;
        }

        .brand h2 {
            font-size: 21px;
            font-weight: bold;
        }

        .menu {
            padding: 18px 13px;
            flex: 1;
        }

        .menu a {
            display: block;
            padding: 11px 14px;
            margin: 4px 0;
            color: #DBEAFE;
            text-decoration: none;
            font-size: 13px;
            border-radius: 7px;
            transition: 0.2s;
        }

        .menu a:hover {
            background: rgba(255,255,255,0.12);
            color: white;
        }

        .menu a.active {
            background: #E11D48;
            color: white;
            font-weight: bold;
            box-shadow: 0 3px 8px rgba(225,29,72,0.25);
        }

        .menu-title {
            color: #FDA4AF;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.2px;
            padding: 19px 14px 7px;
        }

        .menu-icon {
            display: inline-block;
            width: 20px;
            text-align: center;
            margin-right: 4px;
        }

        .sidebar-bottom {
            padding: 15px;
            border-top: 1px solid rgba(255,255,255,0.15);
            flex-shrink: 0;
        }

        .sidebar-bottom button {
            width: 100%;
            padding: 11px;
            border: 1px solid #FDA4AF;
            border-radius: 8px;
            background: transparent;
            color: white;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .sidebar-bottom button:hover {
            background: #E11D48;
            border-color: #E11D48;
        }

        /* KONTEN UTAMA */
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

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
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

        .back-button {
            display: inline-block;
            background: white;
            color: #1E3A8A;
            border: 1px solid #CBD5E1;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
            transition: 0.2s;
        }

        .back-button:hover {
            background: #DBEAFE;
            border-color: #1E3A8A;
        }

        /* NOTIFIKASI */
        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.6;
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

        .alert-error p {
            margin-top: 4px;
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

        .content-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .add-button {
            display: inline-block;
            background: #1E3A8A;
            color: white;
            padding: 11px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
            transition: 0.2s;
        }

        .add-button:hover {
            background: #E11D48;
        }

        /* TABEL */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        thead {
            background: #1E3A8A;
            color: white;
        }

        th {
            padding: 14px 12px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #E2E8F0;
            font-size: 13px;
            color: #475569;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #FFF1F2;
        }

        .event-name {
            color: #1E3A8A;
            font-weight: bold;
        }

        .price {
            color: #1E3A8A;
            font-weight: bold;
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #94A3B8;
        }

        /* TOMBOL AKSI */
        .action-buttons {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .btn-edit {
            display: inline-block;
            background: #DBEAFE;
            color: #1D4ED8;
            padding: 8px 11px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .btn-edit:hover {
            background: #BFDBFE;
        }

        .btn-delete {
            background: #FFE4E6;
            color: #BE123C;
            padding: 8px 11px;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-delete:hover {
            background: #FECDD3;
        }

        /* PAGINATION */
        .pagination {
            margin-top: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            color: #1E3A8A;
            text-decoration: none;
            padding: 6px 10px;
            font-size: 13px;
        }

        .pagination svg {
            width: 18px;
            height: 18px;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .brand {
                padding: 15px 20px;
            }

            .menu {
                padding: 10px 13px;
            }

            .sidebar-bottom {
                padding: 10px 15px;
            }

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

            .content-top {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main">

    <header class="header">
        <div class="header-label">PENGELOLAAN EVENTSPACE</div>

        <div class="header-top">
            <div>
                <h1>Kelola Jenis Tiket</h1>
                <p>Kelola harga, kuota, dan periode penjualan tiket setiap acara.</p>
            </div>

            <a href="{{ route('admin.event.index') }}" class="back-button">
                ← Kembali ke Manajemen Acara
            </a>
        </div>
    </header>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Periksa kembali data yang dimasukkan:</strong>

            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <section class="card">

        <div class="content-top">
            <div class="card-heading">
                <h3>Daftar Jenis Tiket</h3>
                <p>Daftar jenis tiket yang tersedia untuk setiap acara.</p>
            </div>

            <a href="{{ route('admin.jenis-tiket.create') }}" class="add-button">
                + Tambah Jenis Tiket
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Acara</th>
                        <th>Jenis Tiket</th>
                        <th>Harga</th>
                        <th>Kuota Awal</th>
                        <th>Kuota Tersedia</th>
                        <th>Mulai Penjualan</th>
                        <th>Akhir Penjualan</th>
                        <th>Maks. Pembelian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($jenisTiket as $index => $item)
                        <tr>
                            <td>
                                {{ $jenisTiket->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="event-name">
                                    {{ $item->event->nama_event ?? '-' }}
                                </span>
                            </td>

                            <td>{{ $item->nama_tiket }}</td>

                            <td>
                                <span class="price">
                                    Rp{{ number_format($item->harga, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>{{ $item->kuota }}</td>

                            <td>{{ $item->kuota_tersedia }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->waktu_mulai_jual)->format('d-m-Y H:i') }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->waktu_akhir_jual)->format('d-m-Y H:i') }}
                            </td>

                            <td>{{ $item->maksimal_pembelian }} tiket</td>

                            <td>
                                <div class="action-buttons">
                                    <a
                                        href="{{ route('admin.jenis-tiket.edit', $item->id) }}"
                                        class="btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.jenis-tiket.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus jenis tiket ini?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="empty">
                                Belum ada jenis tiket yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $jenisTiket->links() }}
        </div>

    </section>

</main>

</body>
</html>
