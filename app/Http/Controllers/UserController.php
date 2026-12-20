<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->query('role');
        $q = trim((string) $request->query('q'));

        $query = User::query();

        if (in_array($role, ['admin', 'petugas', 'warga'], true)) {
            $query->where('role', $role);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $users = $query
            ->orderByRaw("FIELD(role, 'admin', 'petugas', 'warga')")
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalUsers = User::count();
        $totalAdmin = User::where('role', 'admin')->count();
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalWarga = User::where('role', 'warga')->count();

        return view('users.index', compact(
            'users',
            'role',
            'q',
            'totalUsers',
            'totalAdmin',
            'totalPetugas',
            'totalWarga'
        ));
    }

    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', 'in:admin,petugas,warga'],
        ]);

        if ($user->id === Auth::id() && $validated['role'] !== 'admin') {
            return back()->with('error', 'Anda tidak dapat menurunkan peran akun Anda sendiri.');
        }

        $user->update(['role' => $validated['role']]);

        return back()->with('success', "Peran pengguna {$user->name} berhasil diubah menjadi " . ucfirst($validated['role']) . '.');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        try {
            $nama = $user->name;
            $user->delete();
            return back()->with('success', "Akun {$nama} berhasil dihapus.");
        } catch (\Throwable $e) {
            return back()->with('error', 'Akun tidak dapat dihapus karena masih tercatat sebagai petugas pada data verifikasi alert.');
        }
    }
}