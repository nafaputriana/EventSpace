<style>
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
        z-index: 1000;
        box-shadow: 3px 0 12px rgba(15,23,42,0.12);
    }

    .sidebar .brand {
        min-height: 75px;
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 0 23px;
        color: white;
        border-bottom: 1px solid rgba(255,255,255,0.15);
        flex-shrink: 0;
    }

    .sidebar .brand svg {
        display: block;
        width: 30px;
        height: 38px;
        min-width: 30px;
        flex-shrink: 0;
    }

    .sidebar .brand h2 {
        font-size: 21px;
        font-weight: bold;
    }

    .sidebar .menu {
        padding: 18px 13px;
        flex: 1;
    }

    .sidebar .menu a {
        display: block;
        padding: 11px 14px;
        margin: 4px 0;
        color: #DBEAFE;
        text-decoration: none;
        font-size: 13px;
        border-radius: 7px;
        transition: 0.2s;
    }

    .sidebar .menu a:hover {
        background: rgba(255,255,255,0.12);
        color: white;
    }

    .sidebar .menu a.active {
        background: #E11D48;
        color: white;
        font-weight: bold;
        box-shadow: 0 3px 8px rgba(225,29,72,0.25);
    }

    .sidebar .menu-title {
        color: #FDA4AF;
        font-size: 10px;
        font-weight: bold;
        letter-spacing: 1.2px;
        padding: 19px 14px 7px;
    }

    .sidebar .menu-icon {
        display: inline-block;
        width: 20px;
        text-align: center;
        margin-right: 4px;
    }

    .sidebar .sidebar-bottom {
        padding: 15px;
        border-top: 1px solid rgba(255,255,255,0.15);
        flex-shrink: 0;
    }

    .sidebar .sidebar-bottom button {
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

    .sidebar .sidebar-bottom button:hover {
        background: #E11D48;
        border-color: #E11D48;
    }

    @media (max-width: 600px) {
        .sidebar {
            width: 100%;
            height: auto;
            position: relative;
        }

        .sidebar .brand {
            padding: 15px 20px;
        }

        .sidebar .menu {
            padding: 10px 13px;
        }

        .sidebar .sidebar-bottom {
            padding: 10px 15px;
        }
    }
</style>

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
        <div class="menu-title">MENU UTAMA</div>

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="menu-icon">⌂</span>
            Dashboard
        </a>

        <div class="menu-title">MANAJEMEN</div>

        <a href="{{ route('admin.event.index') }}"
           class="{{ request()->routeIs('admin.event.*', 'admin.kategori.*', 'admin.jenis-tiket.*') ? 'active' : '' }}">
            <span class="menu-icon">▣</span>
            Manajemen Acara
        </a>

        <div class="menu-title">TRANSAKSI</div>

        <a href="{{ route('admin.transaksi.index') }}"
   class="{{ request()->routeIs('admin.transaksi.*', 'admin.pemesanan.*', 'admin.pembayaran.*', 'admin.tiket.*') ? 'active' : '' }}">
    <span class="menu-icon">🛒</span>
    Transaksi
</a>

        <div class="menu-title">PENGELOLAAN</div>

        <a href="{{ route('admin.pengguna.index') }}"
           class="{{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
            <span class="menu-icon">♟</span>
            Kelola Pengguna
        </a>

        <div class="menu-title">ANALISIS</div>

        <a href="{{ route('admin.analitik') }}"
           class="{{ request()->routeIs('admin.analitik') ? 'active' : '' }}">
            <span class="menu-icon">▥</span>
            Analitik & Prediksi
        </a>

        <a href="{{ route('admin.laporan.index') }}"
           class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
            <span class="menu-icon">▤</span>
            Laporan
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
