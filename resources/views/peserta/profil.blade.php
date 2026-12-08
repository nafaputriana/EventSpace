<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - EventSpace</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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
            letter-spacing: .3px;
        }

        .menu {
            padding: 18px 13px;
            flex: 1;
        }

        .menu-label {
            color: #FDA4AF;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.2px;
            padding: 19px 14px 7px;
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
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        .topbar h1 {
            font-size: 27px;
            color: #1E3A8A;
        }

        .topbar p {
            color: #64748B;
            font-size: 14px;
            line-height: 1.7;
            margin-top: 7px;
        }

        .user-badge {
            background: white;
            padding: 11px 19px;
            border-radius: 30px;
            font-size: 13px;
            color: #1E3A8A;
            font-weight: bold;
            box-shadow: 0 3px 12px rgba(15,23,42,0.05);
        }

        /* KARTU PROFIL */
        .profile-card {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 30px;
            max-width: 1000px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15,23,42,0.04);
        }

        .profile-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #1E3A8A, #E11D48);
        }

        .profile-heading {
            display: flex;
            align-items: center;
            gap: 19px;
            padding: 22px;
            background: linear-gradient(110deg, #EFF6FF, #FFF1F2);
            border: 1px solid #DBEAFE;
            border-radius: 12px;
            margin-bottom: 28px;
        }

        .avatar {
            width: 76px;
            height: 76px;
            flex-shrink: 0;
            border-radius: 18px;
            background: linear-gradient(135deg, #1E3A8A, #3B82F6);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            font-weight: bold;
            border: 4px solid white;
            box-shadow: 0 5px 15px rgba(30,58,138,0.15);
        }

        .profile-heading h2 {
            color: #1E3A8A;
            font-size: 20px;
            margin-bottom: 7px;
        }

        .profile-heading p {
            color: #64748B;
            font-size: 13px;
        }

        .form-section-title {
            color: #1E3A8A;
            font-size: 17px;
            margin-bottom: 20px;
        }

        /* FORM */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 5px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
            color: #334155;
        }

        .form-group input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            color: #334155;
            transition: 0.2s;
            background: white;
        }

        .form-group input:focus {
            border-color: #1E3A8A;
            box-shadow: 0 0 0 3px rgba(30,58,138,0.10);
        }

        .form-group input::placeholder {
            color: #94A3B8;
        }

        .error {
            color: #DC2626;
            font-size: 12px;
            margin-top: 6px;
        }

        /* NOTIFIKASI */
        .alert-success {
            background: #DCFCE7;
            color: #166534;
            border: 1px solid #BBF7D0;
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .alert-error {
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FECACA;
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 22px;
            font-size: 13px;
        }

        /* TOMBOL */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 27px;
            padding-top: 20px;
            border-top: 1px solid #E2E8F0;
        }

        .save-button {
            border: none;
            background: #E11D48;
            color: white;
            padding: 12px 23px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .save-button:hover {
            background: #BE123C;
            transform: translateY(-1px);
        }

        /* RESPONSIVE */
        @media (max-width: 760px) {
            .sidebar {
                width: 100%;
                height: auto;
                min-height: auto;
                position: relative;
                overflow: visible;
            }

            .brand {
                padding: 15px 20px;
            }

            .menu-label {
                display: none;
            }

            .menu {
                display: flex;
                gap: 6px;
                overflow-x: auto;
                padding: 10px 13px;
            }

            .menu a {
                white-space: nowrap;
                margin: 0;
                padding: 11px;
                font-size: 12px;
            }

            .sidebar-bottom {
                padding: 10px 15px;
            }

            .main {
                margin-left: 0;
                padding: 25px 17px;
            }

            .topbar h1 {
                font-size: 23px;
            }

            .profile-card {
                padding: 22px;
            }
        }

        @media (max-width: 480px) {
            .main {
                padding: 20px 14px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .user-badge {
                display: none;
            }

            .profile-heading {
                gap: 13px;
                padding: 17px;
            }

            .avatar {
                width: 60px;
                height: 60px;
                font-size: 24px;
            }

            .profile-heading h2 {
                font-size: 17px;
            }

            .profile-card {
                padding: 19px;
            }

            .form-actions {
                justify-content: stretch;
            }

            .save-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <svg viewBox="0 0 48 58" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M24 55 C19 47 4 31 4 20 A20 20 0 1 1 44 20 C44 31 29 47 24 55Z"
                    fill="white"
                />
                <circle cx="24" cy="20" r="12" fill="#1E3A8A"/>
                <path
                    d="M24 12 L26.5 17.5 L32.5 18.2 L28 22.3 L29.2 28.2 L24 25.2 L18.8 28.2 L20 22.3 L15.5 18.2 L21.5 17.5Z"
                    fill="#E11D48"
                />
            </svg>
            <h2>EventSpace</h2>
        </div>

        <nav class="menu">

            <div class="menu-label">MENU UTAMA</div>

            <a href="{{ route('peserta.dashboard') }}"
               class="{{ request()->routeIs('peserta.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">⌂</span> Beranda
            </a>

            <a href="{{ route('peserta.profil') }}"
               class="{{ request()->routeIs('peserta.profil') ? 'active' : '' }}">
                <span class="menu-icon">♙</span> Profil Saya
            </a>

            <a href="{{ route('peserta.tiket.index') }}"
               class="{{ request()->routeIs('peserta.tiket.*') ? 'active' : '' }}">
                <span class="menu-icon">▣</span> E-Tiket Saya
            </a>

            <a href="{{ route('peserta.pemesanan.riwayat') }}"
               class="{{ request()->routeIs('peserta.pemesanan.*') ? 'active' : '' }}">
                <span class="menu-icon">◷</span> Riwayat Pemesanan
            </a>

        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">
                    ⇥ &nbsp; Keluar
                </button>
            </form>
        </div>

    </aside>

    <!-- KONTEN PROFIL -->
    <main class="main">

        <div class="topbar">
            <div>
                <h1>Profil Saya</h1>
                <p>Kelola informasi akun EventSpace kamu.</p>
            </div>

            <div class="user-badge">
                {{ Auth::user()->name }}
            </div>
        </div>

        <section class="profile-card">

            <div class="profile-heading">
                <div class="avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div>
                    <h2>{{ Auth::user()->name }}</h2>
                    <p>Peserta EventSpace</p>
                </div>
            </div>

            <h3 class="form-section-title">Informasi Akun</h3>

            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    Periksa kembali data yang kamu masukkan.
                </div>
            @endif

            <form action="{{ route('peserta.profil.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-grid">

                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', Auth::user()->name) }}"
                            placeholder="Masukkan nama lengkap"
                            required
                        >
                        @error('name')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', Auth::user()->email) }}"
                            placeholder="Masukkan alamat email"
                            required
                        >
                        @error('email')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group full">
                        <label for="phone">Nomor HP</label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="{{ old('phone', Auth::user()->phone) }}"
                            placeholder="Contoh: 081234567890"
                        >
                        @error('phone')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="form-actions">
                    <button type="submit" class="save-button">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </section>

    </main>

</div>

</body>
</html>
