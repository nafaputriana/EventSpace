<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - EventSpace</title>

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

        /* ALERT */
        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
            line-height: 1.5;
        }

        .alert.success {
            background: #DCFCE7;
            color: #166534;
            border: 1px solid #BBF7D0;
        }

        .alert.error {
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FECACA;
        }

        /* FILTER */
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
            box-shadow: 0 0 0 3px rgba(30,58,138,0.08);
        }

        .filter button,
        .btn {
            border: none;
            padding: 11px 18px;
            border-radius: 7px;
            cursor: pointer;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
            white-space: nowrap;
        }

        .btn-primary {
            background: #E11D48;
        }

        .btn-primary:hover {
            background: #BE123C;
        }

        .btn-success {
            background: #16A34A;
        }

        .btn-success:hover {
            background: #15803D;
        }

        .btn-warning {
            background: #D97706;
        }

        .btn-warning:hover {
            background: #B45309;
        }

        .btn-danger {
            background: #E11D48;
        }

        .btn-danger:hover {
            background: #BE123C;
        }

        .btn-reset {
            background: #E2E8F0;
            color: #334155;
        }

        .btn-reset:hover {
            background: #CBD5E1;
        }

        /* TABLE */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th,
        td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #E2E8F0;
            font-size: 13px;
            vertical-align: middle;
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

        .user-name {
            color: #1E3A8A;
            font-weight: bold;
        }

        .role {
            font-weight: bold;
            text-transform: capitalize;
            color: #475569;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status.active {
            background: #DCFCE7;
            color: #166534;
        }

        .status.inactive {
            background: #FEE2E2;
            color: #991B1B;
        }

        /* ACTION */
        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .actions form {
            margin: 0;
        }

        .actions button {
            border: none;
            padding: 8px 11px;
            border-radius: 6px;
            cursor: pointer;
            color: white;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
            transition: 0.2s;
        }

        .account-label {
            color: #64748B;
            font-size: 12px;
            font-style: italic;
        }

        .empty {
            text-align: center;
            padding: 28px;
            color: #64748B;
        }


/* PAGINATION */
.pagination-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 16px;
    padding-top: 14px;
    border-top: 1px solid #E2E8F0;
}

.pagination-info {
    color: #64748B;
    font-size: 12px;
    font-weight: normal;
}

.pagination-controls {
    display: flex;
    align-items: center;
    gap: 4px;
    flex-wrap: wrap;
}

.pagination-controls a,
.pagination-controls span {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-width: 30px;
    height: 30px;
    padding: 0 8px;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    background: white;
    color: #1E3A8A;
    text-decoration: none;
    font-size: 12px;
    line-height: 1;
    white-space: nowrap;
}

.pagination-controls a:hover {
    background: #EFF6FF;
    border-color: #CBD5E1;
}

.pagination-controls .active {
    min-width: 30px;
    background: #1E3A8A;
    border-color: #1E3A8A;
    color: white;
    font-weight: bold;
}

.pagination-controls .disabled {
    background: #F8FAFC;
    color: #94A3B8;
    cursor: not-allowed;
}

.pagination-controls .ellipsis {
    min-width: 20px;
    padding: 0 4px;
    border: none;
    background: transparent;
}


        /* RESPONSIVE */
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
            .filter button,
            .filter .btn {
                width: 100%;
            }

            .pagination-wrapper {
                align-items: flex-start;
                flex-direction: column;
            }

            .pagination-controls {
                gap: 7px;
            }

            .pagination-controls a,
            .pagination-controls span {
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
        <div class="header-label">PENGELOLAAN EVENTSPACE</div>
        <h1>Kelola Pengguna</h1>
        <p>
            Kelola data, status akun, dan informasi pengguna EventSpace.
        </p>
    </header>

    @if (session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    <section class="card">

        <div class="card-heading">
            <h3>Daftar Pengguna</h3>
            <p>
                Informasi akun admin dan peserta yang terdaftar di EventSpace.
            </p>
        </div>

        <form
            action="{{ route('admin.pengguna.index') }}"
            method="GET"
            class="filter"
        >

            <input
                type="text"
                name="search"
                placeholder="Cari nama, email, atau nomor telepon..."
                value="{{ request('search') }}"
            >

            <select name="role">
                <option value="">Semua Role</option>

                <option value="admin" @selected(request('role') == 'admin')>
                    Admin
                </option>

                <option value="peserta" @selected(request('role') == 'peserta')>
                    Peserta
                </option>
            </select>

            <button type="submit" class="btn-primary">
                Cari
            </button>

            <a
                href="{{ route('admin.pengguna.index') }}"
                class="btn btn-reset"
            >
                Reset
            </a>

        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Tanggal Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>

                            <td>
                                {{ $users->firstItem() + $loop->index }}
                            </td>

                            <td class="user-name">
                                {{ $user->name }}
                            </td>

                            <td>
                                {{ $user->email }}
                            </td>

                            <td>
                                {{ $user->phone ?? '-' }}
                            </td>

                            <td class="role">
                                {{ $user->role }}
                            </td>

                            <td>
                                @if ($user->is_active)
                                    <span class="status active">
                                        Aktif
                                    </span>
                                @else
                                    <span class="status inactive">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td>
                               {{ waktuWib($user->created_at, 'd-m-Y') }}

                            <td>
                                <div class="actions">

                                    @if (auth()->id() !== $user->id)

                                        <form
                                            action="{{ route('admin.pengguna.status', $user->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin mengubah status akun ini?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="{{ $user->is_active ? 'btn-warning' : 'btn-success' }}"
                                            >
                                                {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        @if ($user->role !== 'admin')
                                            <form
                                                action="{{ route('admin.pengguna.destroy', $user->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn-danger">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif

                                    @else
                                        <span class="account-label">
                                            Akun Anda
                                        </span>
                                    @endif

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                Belum ada data pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->total() > 0)
            <div class="pagination-wrapper">

                <div class="pagination-info">
                    Menampilkan {{ $users->firstItem() }}
                    sampai {{ $users->lastItem() }}
                    dari {{ $users->total() }} pengguna
                </div>

                @if ($users->hasPages())
                    <div class="pagination-controls">

                        @if ($users->onFirstPage())
                            <span class="disabled">
                                ‹ Sebelumnya
                            </span>
                        @else
                            <a href="{{ $users->previousPageUrl() }}">
                                ‹ Sebelumnya
                            </a>
                        @endif

                        @for ($page = 1; $page <= $users->lastPage(); $page++)
                            @if (
                                $page == 1 ||
                                $page == $users->lastPage() ||
                                abs($page - $users->currentPage()) <= 1
                            )

                                @if ($page == $users->currentPage())
                                    <span class="active">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $users->appends(request()->query())->url($page) }}">
                                        {{ $page }}
                                    </a>
                                @endif

                            @elseif (abs($page - $users->currentPage()) == 2)
                                <span class="ellipsis">...</span>
                            @endif
                        @endfor

                        @if ($users->hasMorePages())
                            <a href="{{ $users->nextPageUrl() }}">
                                Berikutnya ›
                            </a>
                        @else
                            <span class="disabled">
                                Berikutnya ›
                            </span>
                        @endif

                    </div>
                @endif

            </div>
        @endif

    </section>

</main>

</body>
</html>
