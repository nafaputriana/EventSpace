<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - EventSpace</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F1F5F9;
            color: #1E293B;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        h2 {
            color: #1F3A8A;
            margin-bottom: 8px;
        }

        .description {
            color: #64748B;
            margin-bottom: 25px;
        }

        .alert {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .success {
            background: #DCFCE7;
            color: #166534;
        }

        .error {
            background: #FEE2E2;
            color: #991B1B;
        }

        .filter {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        input, select {
            padding: 10px;
            border: 1px solid #CBD5E1;
            border-radius: 6px;
        }

        .filter input {
            flex: 1;
            min-width: 200px;
        }

        button, .btn {
            border: none;
            padding: 9px 13px;
            border-radius: 6px;
            cursor: pointer;
            color: white;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-primary {
            background: #1F3A8A;
        }

        .btn-success {
            background: #16A34A;
        }

        .btn-warning {
            background: #D97706;
        }

        .btn-danger {
            background: #E11D48;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #E2E8F0;
        }

        th {
            background: #F1F5F9;
            color: #334155;
        }

        .status {
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
        }

        .active {
            background: #DCFCE7;
            color: #166534;
        }

        .inactive {
            background: #FEE2E2;
            color: #991B1B;
        }

        .role {
            font-weight: bold;
            text-transform: capitalize;
        }

        .actions {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .actions form {
            margin: 0;
        }

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 600px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Kelola Pengguna</h2>
    <p class="description">
        Kelola data, status akun, dan informasi pengguna EventSpace.
    </p>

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

    <form action="{{ route('admin.pengguna.index') }}"
          method="GET"
          class="filter">

        <input
            type="text"
            name="search"
            placeholder="Cari nama, email, atau nomor telepon..."
            value="{{ request('search') }}"
        >

        <select name="role">
            <option value="">Semua Role</option>
            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>
                Admin
            </option>
            <option value="peserta" {{ request('role') == 'peserta' ? 'selected' : '' }}>
                Peserta
            </option>
        </select>

        <button type="submit" class="btn-primary">
            Cari
        </button>

        <a href="{{ route('admin.pengguna.index') }}" class="btn btn-warning">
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
                        <td>{{ $users->firstItem() + $loop->index }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? '-' }}</td>
                        <td class="role">{{ $user->role }}</td>

                        <td>
                            @if ($user->is_active)
                                <span class="status active">Aktif</span>
                            @else
                                <span class="status inactive">Nonaktif</span>
                            @endif
                        </td>

                        <td>{{ $user->created_at?->format('d-m-Y') ?? '-' }}</td>

                        <td>
                            <div class="actions">

                                @if (auth()->id() !== $user->id)
                                    <form action="{{ route('admin.pengguna.status', $user->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin mengubah status akun ini?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="{{ $user->is_active ? 'btn-warning' : 'btn-success' }}">
                                            {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    @if ($user->role !== 'admin')
                                        <form action="{{ route('admin.pengguna.destroy', $user->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <span style="color:#64748B; font-size:12px;">
                                        Akun Anda
                                    </span>
                                @endif

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center; padding:25px;">
                            Belum ada data pengguna.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $users->links() }}
    </div>

</div>

</body>
</html>
