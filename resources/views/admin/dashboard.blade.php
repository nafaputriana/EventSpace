<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | EventSpace</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
            box-shadow: 3px 0 12px rgba(15, 23, 42, 0.12);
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

        .admin-info {
            display: inline-block;
            margin-top: 14px;
            padding: 9px 14px;
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            color: #64748B;
            font-size: 13px;
        }

        .admin-info strong {
            color: #1E3A8A;
        }

        /* CARD */
        .card {
            background: white;
            border-radius: 13px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05);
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
            line-height: 1.5;
        }

        /* STATISTIK */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 13px;
            padding: 22px;
            border: 1px solid #E2E8F0;
            border-top: 4px solid #E11D48;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05);
            min-width: 0;
        }

        .stat-card p {
            color: #64748B;
            font-size: 13px;
            margin-bottom: 13px;
            line-height: 1.5;
        }

        .stat-card h2 {
            color: #1E3A8A;
            font-size: 24px;
            overflow-wrap: anywhere;
        }

        /* GRAFIK */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .chart-card {
            min-width: 0;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .chart-filter {
            padding: 9px 12px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            background: white;
            color: #334155;
            font-size: 13px;
            cursor: pointer;
            outline: none;
        }

        .chart-filter:focus {
            border-color: #E11D48;
            box-shadow: 0 0 0 3px rgba(225, 29, 72, 0.10);
        }

        .chart-container {
            position: relative;
            height: 290px;
            width: 100%;
        }

        /* NOTIFIKASI DATA KOSONG */
        .empty-period {
            padding: 17px 20px;
            margin-bottom: 22px;
            border-radius: 9px;
            background: #FFE4E6;
            color: #BE123C;
            border-left: 4px solid #E11D48;
            font-size: 14px;
            line-height: 1.6;
        }

        /* RESPONSIVE */


/* BAGIAN PENGGUNA */
.user-section {
    margin-top: 25px;
}

.user-filter-form {
    display: flex;
    align-items: end;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 22px;
}

.user-filter-group {
    display: flex;
    flex-direction: column;
    gap: 7px;
    flex: 1;
    min-width: 200px;
}

.user-filter-group label {
    color: #334155;
    font-size: 13px;
    font-weight: bold;
}

.user-filter-group input,
.user-filter-group select {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #CBD5E1;
    border-radius: 7px;
    background: white;
    color: #334155;
    font-size: 13px;
    outline: none;
}

.user-filter-group input:focus,
.user-filter-group select:focus {
    border-color: #E11D48;
    box-shadow: 0 0 0 3px rgba(225, 29, 72, 0.10);
}

.user-search-button,
.user-reset-button {
    display: inline-block;
    padding: 10px 17px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
    text-align: center;
}

.user-search-button {
    border: 1px solid #1E3A8A;
    background: #1E3A8A;
    color: white;
}

.user-search-button:hover {
    background: #172554;
}

.user-reset-button {
    border: 1px solid #CBD5E1;
    background: white;
    color: #475569;
}

.user-reset-button:hover {
    background: #F1F5F9;
}

.user-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.user-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

.user-table th {
    padding: 13px 14px;
    background: #EFF6FF;
    color: #1E3A8A;
    font-size: 12px;
    text-align: left;
    white-space: nowrap;
}

.user-table td {
    padding: 13px 14px;
    border-bottom: 1px solid #E2E8F0;
    color: #475569;
    font-size: 13px;
}

.user-table tbody tr:hover {
    background: #F8FAFC;
}

.user-empty {
    padding: 25px;
    text-align: center;
    color: #64748B;
    font-size: 13px;
}

.user-pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 20px;
    color: #64748B;
    font-size: 13px;
}

.user-pagination a,
.user-pagination span.page-disabled {
    display: inline-block;
    padding: 8px 13px;
    border: 1px solid #CBD5E1;
    border-radius: 6px;
    text-decoration: none;
}

.user-pagination a {
    color: #1E3A8A;
    background: white;
}

.user-pagination a:hover {
    background: #EFF6FF;
}

.user-pagination span.page-disabled {
    color: #94A3B8;
    background: #F1F5F9;
}

@media (max-width: 600px) {
    .user-filter-form {
        align-items: stretch;
        flex-direction: column;
    }

    .user-filter-group {
        min-width: 100%;
    }

    .user-search-button,
    .user-reset-button {
        width: 100%;
    }

    .user-pagination {
        align-items: flex-start;
        flex-direction: column;
    }
}

        @media (max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .charts-grid {
                grid-template-columns: 1fr;
            }
        }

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

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .stat-card {
                padding: 17px;
            }

            .stat-card h2 {
                font-size: 20px;
            }

            .card {
                padding: 18px;
            }

            .chart-container {
                height: 260px;
            }
        }

        @media (max-width: 380px) {
            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    @include('admin.partials.sidebar')

    <main class="main">

        <!-- HEADER -->
        <header class="header">
            <div class="header-label">PENGELOLAAN EVENTSPACE</div>

            <h1>Dashboard Admin</h1>

            <p>
                Ringkasan informasi dan aktivitas pengelolaan EventSpace.
            </p>

            <div class="admin-info">
                Halo, <strong>{{ Auth::user()->name }}</strong>
            </div>
        </header>

        <!-- RINGKASAN STATISTIK -->
        <section class="stats">

            <div class="stat-card">
                <p>Total Pendapatan Bersih</p>
                <h2>Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
            </div>

            <div class="stat-card">
                <p>Total Tiket Terjual</p>
                <h2>{{ number_format($totalTiketTerjual, 0, ',', '.') }}</h2>
            </div>

            <div class="stat-card">
                <p>Total Pemesanan</p>
                <h2>{{ number_format($totalPemesanan, 0, ',', '.') }}</h2>
            </div>

            <div class="stat-card">
                <p>Acara Aktif</p>
                <h2>{{ number_format($acaraAktif, 0, ',', '.') }}</h2>
            </div>

        </section>

        <!-- PESAN JIKA DATA PERIODE KOSONG -->
        @if (!$adaDataPeriode)
            <div class="empty-period">
                Belum ada data transaksi pada periode
                {{ $periode }} bulan terakhir.
            </div>
        @endif

        <!-- GRAFIK -->
        <div class="charts-grid">

            <!-- GRAFIK PENJUALAN TIKET -->
            <section class="card chart-card">

                <div class="card-heading chart-header">
                    <div>
                        <h3>Grafik Penjualan Tiket per Bulan</h3>
                        <p>Jumlah tiket yang terjual setiap bulan.</p>
                    </div>

                    <form method="GET" action="{{ route('admin.dashboard') }}">
                        <input type="hidden" name="search" value="{{ $cariPengguna }}">
                        <input type="hidden" name="event_id" value="{{ $filterAcara }}">
                        <select
                            name="periode"
                            onchange="this.form.submit()"
                            class="chart-filter"
                        >
                            <option value="6" {{ $periode == 6 ? 'selected' : '' }}>
                                6 Bulan Terakhir
                            </option>

                            <option value="12" {{ $periode == 12 ? 'selected' : '' }}>
                                12 Bulan Terakhir
                            </option>
                        </select>
                    </form>
                </div>

                <div class="chart-container">
                    <canvas id="grafikTiket"></canvas>
                </div>

            </section>

            <!-- GRAFIK PENDAPATAN BERSIH -->
            <section class="card chart-card">

                <div class="card-heading">
                    <h3>Grafik Pendapatan Bersih per Bulan</h3>
                    <p>
                        Jumlah pembayaran berhasil dikurangi refund berhasil setiap bulan.
                    </p>
                </div>

                <div class="chart-container">
                    <canvas id="grafikPendapatan"></canvas>
                </div>

            </section>

        </div>


        <!-- DATA PENGGUNA -->
        <section class="card user-section">

            <div class="card-heading">
                <h3>Data Pengguna</h3>
                <p>
                    Daftar peserta yang terdaftar di EventSpace.
                    Cari berdasarkan nama atau email, atau filter berdasarkan acara.
                </p>
            </div>

            <!-- FORM PENCARIAN DAN FILTER -->
            <form method="GET"
                  action="{{ route('admin.dashboard') }}"
                  class="user-filter-form">

                <input type="hidden" name="periode" value="{{ $periode }}">

                <div class="user-filter-group">
                    <label for="search">Cari Pengguna</label>

                    <input
                        type="text"
                        name="search"
                        id="search"
                        value="{{ $cariPengguna }}"
                        placeholder="Masukkan nama atau email"
                    >
                </div>

                <div class="user-filter-group">
                    <label for="event_id">Filter Acara</label>

                    <select name="event_id" id="event_id">
                        <option value="">Semua Acara</option>

                        @foreach ($daftarAcara as $acara)
                            <option
                                value="{{ $acara->id }}"
                                {{ (string) $filterAcara === (string) $acara->id ? 'selected' : '' }}
                            >
                                {{ $acara->nama_event }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="user-search-button">
                    Cari
                </button>

                <a
                    href="{{ route('admin.dashboard', ['periode' => $periode]) }}"
                    class="user-reset-button"
                >
                    Reset
                </a>

            </form>

            <!-- TABEL PENGGUNA -->
            <div class="user-table-wrapper">

                <table class="user-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Jumlah Pemesanan</th>
                            <th>Tanggal Bergabung</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pengguna as $loopIndex => $user)
                            <tr>
                                <td>
                                    {{ $pengguna->firstItem() + $loopIndex }}
                                </td>

                                <td>{{ $user->name }}</td>

                                <td>{{ $user->email }}</td>

                                <td>{{ $user->phone ?? '-' }}</td>

                                <td>{{ number_format($user->pemesanan_count, 0, ',', '.') }}</td>

                                <td>
                                    {{ $user->created_at?->format('d/m/Y') ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="user-empty">
                                    Tidak ada pengguna yang sesuai dengan pencarian atau filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>

            <!-- PAGINATION -->
            @if ($pengguna->hasPages())
                <div class="user-pagination">

                    <div>
                        Halaman {{ $pengguna->currentPage() }}
                        dari {{ $pengguna->lastPage() }}
                        ({{ $pengguna->total() }} pengguna)
                    </div>

                    <div>
                        @if ($pengguna->onFirstPage())
                            <span class="page-disabled">Sebelumnya</span>
                        @else
                            <a href="{{ $pengguna->previousPageUrl() }}">
                                Sebelumnya
                            </a>
                        @endif

                        @if ($pengguna->hasMorePages())
                            <a href="{{ $pengguna->nextPageUrl() }}">
                                Berikutnya
                            </a>
                        @else
                            <span class="page-disabled">Berikutnya</span>
                        @endif
                    </div>

                </div>
            @endif

        </section>


    </main>

    <script>
        const labelsGrafik = @json($labelsGrafik);

        // GRAFIK PENJUALAN TIKET
        new Chart(document.getElementById('grafikTiket'), {
            type: 'bar',

            data: {
                labels: labelsGrafik,

                datasets: [{
                    label: 'Tiket Terjual',
                    data: @json($dataTiketBulanan),
                    backgroundColor: '#1E3A8A',
                    borderColor: '#1E3A8A',
                    borderWidth: 1,
                    borderRadius: 5
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });

        // GRAFIK PENDAPATAN BERSIH
        new Chart(document.getElementById('grafikPendapatan'), {
            type: 'line',

            data: {
                labels: labelsGrafik,

                datasets: [{
                    label: 'Pendapatan Bersih (Rp)',
                    data: @json($dataPendapatanBulanan),
                    borderColor: '#E11D48',
                    backgroundColor: 'rgba(225, 29, 72, 0.10)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            callback: function(value) {
                                return 'Rp' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        }
                    }
                }
            }
        });
    </script>

</body>
</html>
