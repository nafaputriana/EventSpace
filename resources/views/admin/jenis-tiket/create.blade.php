<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jenis Tiket - EventSpace</title>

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

        /* CARD FORM */
        .card {
            background: white;
            border-radius: 13px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(15,23,42,0.05);
            border: 1px solid #E2E8F0;
            min-width: 0;
            max-width: 850px;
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

        .form-note {
            background: #EFF6FF;
            color: #1E40AF;
            padding: 13px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 22px;
            line-height: 1.5;
        }

        .alert-error {
            background: #FEE2E2;
            color: #991B1B;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 13px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #334155;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            font-size: 14px;
            background: white;
            color: #1E293B;
            font-family: Arial, Helvetica, sans-serif;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #E11D48;
            box-shadow: 0 0 0 3px rgba(225,29,72,0.08);
        }

        .error {
            color: #DC2626;
            font-size: 12px;
            margin-top: 5px;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: #E11D48;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            transition: 0.2s;
        }

        .btn-primary:hover {
            background: #BE123C;
        }

        .btn-secondary {
            background: #E2E8F0;
            color: #334155;
            padding: 12px 20px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn-secondary:hover {
            background: #CBD5E1;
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
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main">

    <header class="header">
        <div class="header-label">MANAJEMEN EVENTSPACE</div>
        <h1>Tambah Jenis Tiket</h1>
        <p>Tambahkan jenis tiket dan atur harga serta kuota penjualannya.</p>
    </header>

    <section class="card">

        <div class="card-heading">
            <h3>Formulir Jenis Tiket</h3>
            <p>Lengkapi informasi jenis tiket untuk acara yang dipilih.</p>
        </div>

        <div class="form-note">
            Pilih acara terlebih dahulu, kemudian lengkapi informasi tiket.
            Kuota tersedia akan otomatis mengikuti kuota awal.
        </div>

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.jenis-tiket.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Acara</label>
                <select name="event_id" required>
                    <option value="">-- Pilih Acara --</option>

                    @foreach($events as $event)
                        <option value="{{ $event->id }}"
                            {{ old('event_id') == $event->id ? 'selected' : '' }}>
                            {{ $event->nama_event }}
                        </option>
                    @endforeach
                </select>

                @error('event_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Nama Jenis Tiket</label>
                <input
                    type="text"
                    name="nama_tiket"
                    value="{{ old('nama_tiket') }}"
                    placeholder="Contoh: Regular, VIP, atau VVIP"
                    required
                >

                @error('nama_tiket')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Harga Tiket (Rp)</label>
                <input
                    type="number"
                    name="harga"
                    min="0"
                    step="1"
                    value="{{ old('harga') }}"
                    placeholder="Masukkan harga tiket"
                    required
                >

                @error('harga')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Kuota Awal</label>
                <input
                    type="number"
                    name="kuota"
                    min="1"
                    value="{{ old('kuota') }}"
                    placeholder="Masukkan jumlah kuota"
                    required
                >

                @error('kuota')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Mulai Penjualan</label>
                <input
                    type="datetime-local"
                    name="waktu_mulai_jual"
                    value="{{ old('waktu_mulai_jual') }}"
                    required
                >

                @error('waktu_mulai_jual')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Akhir Penjualan</label>
                <input
                    type="datetime-local"
                    name="waktu_akhir_jual"
                    value="{{ old('waktu_akhir_jual') }}"
                    required
                >

                @error('waktu_akhir_jual')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Maksimal Pembelian per Pemesanan</label>
                <input
                    type="number"
                    name="maksimal_pembelian"
                    min="1"
                    value="{{ old('maksimal_pembelian') }}"
                    placeholder="Contoh: 5"
                    required
                >

                @error('maksimal_pembelian')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="button-group">
                <button type="submit" class="btn-primary">
                    Simpan Jenis Tiket
                </button>

                <a href="{{ route('admin.jenis-tiket.index') }}"
                   class="btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </section>

</main>

</body>
</html>
