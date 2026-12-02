<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Menampilkan daftar pengguna
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($request->role, function ($query, $role) {
                $query->where('role', $role);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengguna.index', compact('users'));
    }

    // Mengaktifkan atau menonaktifkan akun
    public function toggleStatus(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        if (
            $user->role === 'admin' &&
            $user->is_active &&
            User::where('role', 'admin')->where('is_active', true)->count() <= 1
        ) {
            return back()->with('error', 'Admin aktif terakhir tidak dapat dinonaktifkan.');
        }

        $user->update([
            'is_active' => !$user->is_active,
        ]);

        return back()->with('success', 'Status akun pengguna berhasil diperbarui.');
    }

    // Menghapus akun pengguna
    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($user->role === 'admin') {
            return back()->with('error', 'Akun Admin tidak dapat dihapus melalui menu ini.');
        }

        if ($user->events()->exists() || $user->pemesanan()->exists()) {
            return back()->with('error', 'Pengguna memiliki data acara atau pemesanan. Nonaktifkan akun jika tidak ingin pengguna mengakses sistem.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
