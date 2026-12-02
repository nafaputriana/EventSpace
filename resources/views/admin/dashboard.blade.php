<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - EventSpace</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #F1F5F9;
            color: #111827;
        }

        .sidebar {
            position: fixed;
            width: 245px;
            height: 100vh;
            background: #1E3A8A;
            padding: 30px 20px;
            color: white;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 45px;
        }

        .menu-title {
            font-size: 12px;
            color: #CBD5E1;
            margin: 25px 0 12px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 7px;
            font-size: 14px;
        }

        .menu a.active,
        .menu a:hover {
            background: rgba(255,255,255,0.16);
        }

        .main {
            margin-left: 245px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .topbar h1 {
            color: #1E3A8A;
            font-size: 27px;
        }

        .admin-info {
            color: #64748B;
            font-size: 14px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .stat-card p {
            color: #64748B;
            font-size: 13px;
            margin-bottom: 14px;
        }

        .stat-card h2 {
            font-size: 27px;
            color: #1E3A8A;
        }

        .content-card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
            margin-bottom: 25px;
        }

        .content-card h2 {
            color: #1E3A8A;
            margin-bottom: 12px;
            font-size: 19px;
        }

        .content-card p {
            color: #64748B;
            line-height: 1.6;
        }

        .logout {
            margin-top: 25px;
        }

        .logout button {
            width: 100%;
            padding: 12px;
            background: #E11D48;
            color: white;
            border: none;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
        }

        @media (max-width: 900px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<aside class="sidebar">
    <div class="brand">EventSpace</div>

    <div class="menu">
        <div class="menu-title">Menu Utama</div>
        
<a href="{{ route('admin.dashboard') }}" class="active">Dashboard</a>
<a href="{{ route('admin.event.index') }}">Kelola Acara</a>
<a href="{{ route('admin.kategori.index') }}">Kategori Acara</a>
<a href="{{ route('admin.jenis-tiket.index') }}">Jenis Tiket</a>

<div class="menu-title">Transaksi</div>
<a href="{{ route('admin.pemesanan.index') }}">Data Pemesanan</a>
<a href="{{ route('admin.pembayaran.index') }}">Data Pembayaran</a>
<a href="{{ route('admin.tiket.index') }}">Data Tiket</a>
<a href="{{ route('admin.laporan.index') }}">Laporan</a>
<div class="menu-title">Pengaturan</div>

<a href="{{ route('admin.pengguna.index') }}">Kelola Pengguna</a>    </div>

    <form action="{{ route('logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit">Logout</button>
    </form>
</aside>

<main class="main">
    <header class="topbar">
        <h1>Dashboard Admin</h1>
        <div class="admin-info">
            Halo, {{ Auth::user()->name }}
        </div>
    </header>

    <section class="stats">
    <div class="stat-card">
        <p>Total Pendapatan</p>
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

<section class="content-card">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
        <h2 style="margin-bottom: 0;">Grafik Penjualan Tiket per Bulan</h2>

        <form method="GET" action="{{ route('admin.dashboard') }}">
            <select name="periode" onchange="this.form.submit()"
                style="padding: 9px 12px; border: 1px solid #CBD5E1; border-radius: 7px;">
                <option value="6" {{ $periode == 6 ? 'selected' : '' }}>6 Bulan Terakhir</option>
                <option value="12" {{ $periode == 12 ? 'selected' : '' }}>12 Bulan Terakhir</option>
            </select>
        </form>
    </div>

    <div style="height: 300px;">
        <canvas id="grafikTiket"></canvas>
    </div>
</section>

<section class="content-card">
    <h2>Grafik Pendapatan per Bulan</h2>
    <div style="height: 300px;">
        <canvas id="grafikPendapatan"></canvas>
    </div>
</section>


<section class="content-card">
    <h2>Prediksi Penjualan Tiket (Moving Average)</h2>

    <p style="color: #64748B; margin: 10px 0 20px;">
        Prediksi menggunakan metode Moving Average dengan periode 3 bulan
        berdasarkan jumlah tiket yang diterbitkan.
    </p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">

        <div style="background: #F1F5F9; padding: 20px; border-radius: 10px;">
            <p style="color: #64748B; margin-bottom: 8px;">
                Prediksi Tiket {{ $namaBulanPrediksi }}
            </p>
            <h2 style="color: #1F3A8A;">
                {{ $prediksiBulanDepan !== null
                    ? number_format($prediksiBulanDepan, 2, ',', '.') . ' tiket'
                    : 'Belum tersedia' }}
            </h2>
        </div>

        <div style="background: #F1F5F9; padding: 20px; border-radius: 10px;">
            <p style="color: #64748B; margin-bottom: 8px;">
                Mean Absolute Error (MAE)
            </p>
            <h2 style="color: #1F3A8A;">
                {{ $mae !== null
                    ? number_format($mae, 2, ',', '.')
                    : 'Belum tersedia' }}
            </h2>
        </div>

        <div style="background: #F1F5F9; padding: 20px; border-radius: 10px;">
            <p style="color: #64748B; margin-bottom: 8px;">
                Mean Absolute Percentage Error (MAPE)
            </p>
            <h2 style="color: #1F3A8A;">
                {{ $mape !== null
                    ? number_format($mape, 2, ',', '.') . '%'
                    : 'Belum tersedia' }}
            </h2>
        </div>

    </div>

    <p style="font-size: 13px; color: #64748B; margin-top: 16px;">
        MAE dan MAPE dihitung dengan membandingkan hasil prediksi
        terhadap data penjualan aktual. Nilai evaluasi belum tersedia
        apabila data aktual belum mencukupi.
    </p>
</section>


    <section class="content-card">
        <h2>Selamat Datang di EventSpace</h2>
        <p>
            Kelola acara, kategori, tiket, pemesanan, dan pembayaran
            melalui halaman administrasi EventSpace.
        </p>
    </section>

    <section class="content-card">
        <h2>Informasi Dashboard</h2>
        <p>
            Ringkasan pendapatan, penjualan tiket, pemesanan,
            serta aktivitas acara akan ditampilkan di sini.
            Data akan terhubung langsung dengan database.
        </p>
    </section>
</main>


<script>
    const labelsGrafik = @json($labelsGrafik);

    // Grafik penjualan tiket
    new Chart(document.getElementById('grafikTiket'), {
        type: 'bar',
        data: {
            labels: labelsGrafik,
            datasets: [{
                label: 'Tiket Terjual',
                data: @json($dataTiketBulanan),
                borderWidth: 1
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

    // Grafik pendapatan
    new Chart(document.getElementById('grafikPendapatan'), {
        type: 'line',
        data: {
            labels: labelsGrafik,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: @json($dataPendapatanBulanan),
                borderWidth: 2,
                tension: 0.3,
                fill: false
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
