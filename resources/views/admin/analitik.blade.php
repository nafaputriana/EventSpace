<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analitik & Prediksi - EventSpace</title>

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

        /* CARD */
        .content-card {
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

        .card-heading h2 {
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
        .filter-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
        }

        .chart-filter {
            padding: 10px 13px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            background: white;
            color: #334155;
            font-size: 13px;
            cursor: pointer;
            min-width: 180px;
        }

        .chart-filter:focus {
            outline: none;
            border-color: #E11D48;
            box-shadow: 0 0 0 3px rgba(225,29,72,0.08);
        }

        /* KARTU PREDIKSI */
        .prediction-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .prediction-card {
            background: #F8FAFC;
            padding: 22px;
            border-radius: 11px;
            border: 1px solid #E2E8F0;
            border-top: 4px solid #E11D48;
            min-width: 0;
        }

        .prediction-card h3 {
            color: #1E3A8A;
            font-size: 16px;
            margin-bottom: 17px;
        }

        .prediction-card p {
            color: #64748B;
            font-size: 12px;
            line-height: 1.5;
            margin-bottom: 6px;
        }

        .prediction-card h2 {
            color: #1E3A8A;
            font-size: 22px;
            margin-bottom: 15px;
            overflow-wrap: anywhere;
        }

        .prediction-card small {
            display: block;
            color: #64748B;
            margin-top: 7px;
            font-size: 11px;
        }

        .forecast-value {
            color: #E11D48 !important;
            font-size: 24px !important;
            margin-bottom: 0 !important;
        }

        /* GRAFIK */
        .chart-section {
            margin-top: 30px;
        }

        .chart-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }

        .section-title {
            color: #1E3A8A;
            font-size: 17px;
            border-left: 4px solid #E11D48;
            padding-left: 11px;
        }

        .prediction-chart-container {
            position: relative;
            width: 100%;
            height: 340px;
        }

        /* TABEL */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #E2E8F0;
            border-radius: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 13px 15px;
            text-align: left;
            border-bottom: 1px solid #E2E8F0;
            font-size: 13px;
            white-space: nowrap;
        }

        th {
            background: #1E3A8A;
            color: white;
            font-weight: bold;
        }

        tbody tr:nth-child(even) {
            background: #F8FAFC;
        }

        tbody tr:hover {
            background: #EFF6FF;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        td {
            color: #334155;
        }

        td.numeric {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        td.center {
            text-align: center;
        }

        .table-comparison {
            min-width: 760px;
        }

        .table-detail {
            min-width: 1050px;
        }

        .table-detail th,
        .table-detail td {
            text-align: right;
        }

        .table-detail th:first-child,
        .table-detail td:first-child {
            text-align: left;
        }

        .table-detail th:nth-child(2) {
            background: #334155;
        }

        .table-detail td:nth-child(2) {
            background: #F1F5F9;
        }

        .empty {
            text-align: center;
            padding: 25px !important;
            color: #64748B !important;
            white-space: normal;
        }

        .subsection {
            margin-top: 30px;
        }

        .subsection:first-child {
            margin-top: 0;
        }

        .table-subtitle {
            color: #1E3A8A;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .table-note {
            color: #64748B;
            font-size: 12px;
            margin-top: 10px;
            line-height: 1.5;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .prediction-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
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

            .content-card {
                padding: 18px;
            }

            .prediction-grid {
                grid-template-columns: 1fr;
            }

            .filter-row {
                align-items: flex-start;
                flex-direction: column;
            }

            .chart-filter {
                width: 100%;
            }

            .prediction-chart-container {
                height: 270px;
            }

            th, td {
                padding: 11px 12px;
                font-size: 12px;
            }
        }

        @media (max-width: 380px) {
            .main {
                padding: 16px 12px;
            }

            .content-card {
                padding: 15px;
            }

            .prediction-card {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main">

    <!-- HEADER -->
    <header class="header">
        <div class="header-label">ANALISIS EVENTSPACE</div>

        <h1>Analitik & Prediksi</h1>

        <p>
            Analisis penjualan tiket, pemesanan berhasil, dan pendapatan bersih
            menggunakan metode Moving Average dengan periode 2, 3, dan 4 bulan.
        </p>
    </header>

    <!-- PENGATURAN DAN RINGKASAN -->
    <section class="content-card">

        <div class="card-heading">
            <h2>Pengaturan Periode Analisis</h2>
            <p>
                Pilih periode untuk melihat data aktual dan hasil prediksi.
                Evaluasi akurasi metode menggunakan periode
                {{ $periodeEvaluasi }}.
            </p>
        </div>

        <div class="filter-row">
            <strong style="color:#334155;font-size:14px;">
                Periode Tampilan
            </strong>

            <form method="GET" action="{{ route('admin.analitik') }}">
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

        <div class="card-heading">
            <h2>Ringkasan Hasil Prediksi</h2>
            <p>
                Metode terbaik dipilih berdasarkan nilai MAE terendah
                pada setiap metrik.
            </p>
        </div>

        <div class="prediction-grid">

            @foreach ($analisisMetrik as $key => $metrik)

                <div class="prediction-card">

                    <h3>{{ $metrik['judul'] }}</h3>

                    <p>Metode Terbaik</p>

                    <h2>
                        {{ $metrik['metode_terbaik'] ?? 'Belum tersedia' }}
                    </h2>

                    <p>Mean Absolute Error (MAE)</p>

                    <strong>
                        {{ $metrik['mae'] !== null
                            ? number_format($metrik['mae'], 2, ',', '.')
                            : 'Belum tersedia' }}
                    </strong>

                    <small>Rata-rata kesalahan absolut</small>

                    <p style="margin-top:14px;">
                        Mean Absolute Percentage Error (MAPE)
                    </p>

                    <strong>
                        {{ $metrik['mape'] !== null
                            ? number_format($metrik['mape'], 2, ',', '.') . '%'
                            : 'Belum tersedia' }}
                    </strong>

                    <small>Rata-rata persentase kesalahan</small>

                    <p style="margin-top:18px;">
                        Prediksi {{ $namaBulanPrediksi }}
                    </p>

                    <h2 class="forecast-value">
                        @if ($metrik['prediksi_bulan_depan'] !== null)

                            @if ($key === 'pendapatan')
                                Rp {{ number_format(
                                    $metrik['prediksi_bulan_depan'],
                                    2,
                                    ',',
                                    '.'
                                ) }}
                            @else
                                {{ number_format(
                                    $metrik['prediksi_bulan_depan'],
                                    2,
                                    ',',
                                    '.'
                                ) }}
                                {{ $metrik['satuan'] }}
                            @endif

                        @else
                            Belum tersedia
                        @endif
                    </h2>

                </div>

            @endforeach

        </div>

        <!-- GRAFIK -->
        <div class="chart-section">

            <div class="chart-heading">

                <h3 class="section-title" id="judulGrafik">
                    Grafik Tiket Terjual
                </h3>

                <select
                    id="pilihanGrafik"
                    class="chart-filter"
                    aria-label="Pilih metrik grafik"
                >
                    <option value="tiket">Tiket Terjual</option>
                    <option value="pemesanan">Pemesanan Berhasil</option>
                    <option value="pendapatan">Pendapatan Bersih</option>
                </select>

            </div>

            <div class="prediction-chart-container">
                <canvas id="grafikAnalitik"></canvas>
            </div>

        </div>

    </section>

    <!-- PERBANDINGAN METODE -->
    <section class="content-card">

        <div class="card-heading">
            <h2>Perbandingan Metode Moving Average</h2>

            <p>
                Perbandingan MA(2), MA(3), dan MA(4) berdasarkan
                hasil evaluasi {{ $periodeEvaluasi }}.
                Nilai MAE yang lebih rendah menunjukkan kesalahan
                prediksi yang lebih kecil.
            </p>
        </div>

        @foreach ($perbandinganMetode as $key => $metodeMetrik)

            <div class="subsection">

                <h3 class="table-subtitle">
                    {{ $analisisMetrik[$key]['judul'] }}
                </h3>

                <div class="table-responsive">
                    <table class="table-comparison">
                        <thead>
                            <tr>
                                <th>Metode</th>
                                <th>Periode MAE</th>
                                <th>Periode MAPE</th>
                                <th>MAE</th>
                                <th>MAPE</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($metodeMetrik as $hasil)

                                <tr>
                                    <td>
                                        <strong>{{ $hasil['metode'] }}</strong>
                                    </td>

                                    <td class="numeric">
                                        {{ $hasil['jumlah_periode_evaluasi'] }}
                                    </td>

                                    <td class="numeric">
                                        {{ $hasil['jumlah_periode_mape'] }}
                                    </td>

                                    <td class="numeric">
                                        {{ $hasil['mae'] !== null
                                            ? number_format($hasil['mae'], 2, ',', '.')
                                            : '-' }}
                                    </td>

                                    <td class="numeric">
                                        {{ $hasil['mape'] !== null
                                            ? number_format($hasil['mape'], 2, ',', '.') . '%'
                                            : '-' }}
                                    </td>

                                    <td class="center">
                                        @if (
                                            $analisisMetrik[$key]['metode_terbaik']
                                            === $hasil['metode']
                                        )
                                            <strong style="color:#15803D;">
                                                Metode Terbaik
                                            </strong>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>
                    </table>
                </div>

            </div>

        @endforeach

    </section>

    <!-- RINCIAN EVALUASI -->
    <section class="content-card">

        <div class="card-heading">
            <h2>Rincian Evaluasi Prediksi</h2>

            <p>
                Perbandingan nilai aktual, hasil prediksi, dan error absolut
                metode MA(2), MA(3), dan MA(4) selama {{ $periodeEvaluasi }}.
            </p>
        </div>

        @foreach ($perbandinganMetode as $key => $metodeMetrik)

            @php
                $hasilByMetode = collect($metodeMetrik)->keyBy('metode');

                $rincianMA2 = collect(
                    $hasilByMetode->get('MA(2)')['rincian'] ?? []
                )->keyBy('periode');

                $rincianMA3 = collect(
                    $hasilByMetode->get('MA(3)')['rincian'] ?? []
                )->keyBy('periode');

                $rincianMA4 = collect(
                    $hasilByMetode->get('MA(4)')['rincian'] ?? []
                )->keyBy('periode');

                $periodeRincian = collect($metodeMetrik)
                    ->flatMap(function ($hasil) {
                        return collect($hasil['rincian'] ?? [])
                            ->pluck('periode');
                    })
                    ->unique()
                    ->sort()
                    ->values();
            @endphp

            <div class="subsection">

                <h3 class="table-subtitle">
                    {{ $analisisMetrik[$key]['judul'] }}
                </h3>

                <div class="table-responsive">
                    <table class="table-detail">

                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th>Aktual</th>
                                <th>Prediksi MA(2)</th>
                                <th>Error MA(2)</th>
                                <th>Prediksi MA(3)</th>
                                <th>Error MA(3)</th>
                                <th>Prediksi MA(4)</th>
                                <th>Error MA(4)</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($periodeRincian as $periodeKey)

                                @php
                                    $itemMA2 = $rincianMA2->get($periodeKey);
                                    $itemMA3 = $rincianMA3->get($periodeKey);
                                    $itemMA4 = $rincianMA4->get($periodeKey);

                                    $itemAktual = $itemMA2
                                        ?? $itemMA3
                                        ?? $itemMA4;
                                @endphp

                                <tr>
                                    <td>
                                        {{ \Carbon\Carbon::parse(
                                            $periodeKey . '-01'
                                        )->translatedFormat('F Y') }}
                                    </td>

                                    <!-- AKTUAL -->
                                    <td>
                                        @if ($itemAktual)
                                            @if ($key === 'pendapatan')
                                                Rp {{ number_format(
                                                    $itemAktual['aktual'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ) }}
                                            @else
                                                {{ number_format(
                                                    $itemAktual['aktual'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ) }}
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <!-- MA(2) -->
                                    <td>
                                        @if ($itemMA2)
                                            @if ($key === 'pendapatan')
                                                Rp {{ number_format(
                                                    $itemMA2['prediksi'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ) }}
                                            @else
                                                {{ number_format(
                                                    $itemMA2['prediksi'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ) }}
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>
                                        @if ($itemMA2)
                                            @if ($key === 'pendapatan')
                                                Rp {{ number_format(
                                                    $itemMA2['error'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ) }}
                                            @else
                                                {{ number_format(
                                                    $itemMA2['error'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ) }}
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <!-- MA(3) -->
                                    <td>
                                        @if ($itemMA3)
                                            @if ($key === 'pendapatan')
                                                Rp {{ number_format(
                                                    $itemMA3['prediksi'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ) }}
                                            @else
                                                {{ number_format(
                                                    $itemMA3['prediksi'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ) }}
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>
                                        @if ($itemMA3)
                                            @if ($key === 'pendapatan')
                                                Rp {{ number_format(
                                                    $itemMA3['error'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ) }}
                                            @else
                                                {{ number_format(
                                                    $itemMA3['error'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ) }}
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <!-- MA(4) -->
                                    <td>
                                        @if ($itemMA4)
                                            @if ($key === 'pendapatan')
                                                Rp {{ number_format(
                                                    $itemMA4['prediksi'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ) }}
                                            @else
                                                {{ number_format(
                                                    $itemMA4['prediksi'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ) }}
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>
                                        @if ($itemMA4)
                                            @if ($key === 'pendapatan')
                                                Rp {{ number_format(
                                                    $itemMA4['error'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ) }}
                                            @else
                                                {{ number_format(
                                                    $itemMA4['error'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ) }}
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="empty">
                                        Data evaluasi belum tersedia.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                <p class="table-note">
                    Keterangan: tanda (-) menunjukkan hasil prediksi
                    belum tersedia untuk periode dan metode tersebut.
                    Error absolut merupakan selisih mutlak antara
                    nilai aktual dan nilai prediksi.
                </p>

            </div>

        @endforeach

    </section>

</main>

<script>
    // Data grafik dari controller
    const dataGrafik = {
        tiket: @json($analisisMetrik['tiket']),
        pemesanan: @json($analisisMetrik['pemesanan']),
        pendapatan: @json($analisisMetrik['pendapatan'])
    };

    // Pengaturan setiap metrik
    const pengaturanGrafik = {
        tiket: {
            judul: 'Grafik Tiket Terjual',
            sumbu: 'Jumlah Tiket',
            rupiah: false
        },

        pemesanan: {
            judul: 'Grafik Pemesanan Berhasil',
            sumbu: 'Jumlah Pemesanan',
            rupiah: false
        },

        pendapatan: {
            judul: 'Grafik Pendapatan Bersih',
            sumbu: 'Pendapatan Bersih (Rupiah)',
            rupiah: true
        }
    };

    const labelsGrafik = @json($labelsGrafik);

    const canvas = document.getElementById('grafikAnalitik');
    const pilihanGrafik = document.getElementById('pilihanGrafik');
    const judulGrafik = document.getElementById('judulGrafik');

    let grafikAnalitik = null;

    // Format angka pada grafik
    function formatAngka(nilai, rupiah = false) {
        const angka = new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 2
        }).format(nilai);

        return rupiah ? 'Rp ' + angka : angka;
    }

    // Membuat atau memperbarui grafik
    function tampilkanGrafik(metrik) {
        const data = dataGrafik[metrik];
        const pengaturan = pengaturanGrafik[metrik];

        if (!data || !pengaturan || !canvas) {
            return;
        }

        judulGrafik.textContent = pengaturan.judul;

        const konfigurasiDataset = [
            {
                label: 'Aktual',
                data: data.aktual,
                backgroundColor: '#1E3A8A',
                borderColor: '#1E3A8A',
                borderWidth: 1,
                borderRadius: 5
            },
            {
                label: 'Prediksi',
                data: data.prediksi,
                backgroundColor: '#E11D48',
                borderColor: '#E11D48',
                borderWidth: 1,
                borderRadius: 5
            }
        ];

        if (grafikAnalitik) {
            grafikAnalitik.data.labels = labelsGrafik;
            grafikAnalitik.data.datasets = konfigurasiDataset;

            grafikAnalitik.options.scales.y.title.text =
                pengaturan.sumbu;

            grafikAnalitik.options.scales.y.ticks.callback =
                function(value) {
                    if (pengaturan.rupiah) {
                        return 'Rp ' + new Intl.NumberFormat('id-ID', {
                            notation: 'compact',
                            maximumFractionDigits: 1
                        }).format(value);
                    }

                    return new Intl.NumberFormat('id-ID', {
                        maximumFractionDigits: 0
                    }).format(value);
                };

            grafikAnalitik.options.plugins.tooltip.callbacks.label =
                function(context) {
                    const nilai = context.parsed.y;

                    if (nilai === null || nilai === undefined) {
                        return context.dataset.label + ': -';
                    }

                    return context.dataset.label + ': ' +
                        formatAngka(nilai, pengaturan.rupiah);
                };

            grafikAnalitik.update();
            return;
        }

        grafikAnalitik = new Chart(canvas, {
            type: 'bar',

            data: {
                labels: labelsGrafik,
                datasets: konfigurasiDataset
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20
                        }
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const nilai = context.parsed.y;

                                if (nilai === null || nilai === undefined) {
                                    return context.dataset.label + ': -';
                                }

                                return context.dataset.label + ': ' +
                                    formatAngka(nilai, pengaturan.rupiah);
                            }
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: false,

                        title: {
                            display: true,
                            text: pengaturan.sumbu
                        },

                        ticks: {
                            callback: function(value) {
                                if (pengaturan.rupiah) {
                                    return 'Rp ' +
                                        new Intl.NumberFormat('id-ID', {
                                            notation: 'compact',
                                            maximumFractionDigits: 1
                                        }).format(value);
                                }

                                return new Intl.NumberFormat('id-ID', {
                                    maximumFractionDigits: 0
                                }).format(value);
                            }
                        },

                        grid: {
                            color: '#E2E8F0'
                        }
                    },

                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Grafik pertama kali menampilkan tiket terjual
    tampilkanGrafik('tiket');

    // Mengganti grafik berdasarkan pilihan pengguna
    pilihanGrafik.addEventListener('change', function() {
        tampilkanGrafik(this.value);
    });
</script>

</body>
</html>
