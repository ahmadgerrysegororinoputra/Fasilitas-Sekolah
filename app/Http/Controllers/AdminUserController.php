<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public const ALLOWED_ROLES = ['siswa', 'guru', 'teknisi', 'admin'];

    /**
     * Tampilkan daftar pengguna untuk dikelola oleh admin.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $roleFilter = trim((string) $request->query('role', ''));

        $query = User::query()->orderByDesc('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (in_array($roleFilter, self::ALLOWED_ROLES, true)) {
            $query->where('role', $roleFilter);
        }

        $users = $query->get();
        $roles = self::ALLOWED_ROLES;

        return view('admin.users.index', compact('users', 'roles', 'search', 'roleFilter'));
    }

    /**
     * Tambah akun baru langsung oleh admin (termasuk guru/teknisi/admin).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', Rule::in(self::ALLOWED_ROLES)],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Akun {$data['name']} ({$data['role']}) berhasil ditambahkan.");
    }

    /**
     * Ubah role pengguna yang sudah terdaftar (misal dari siswa ke guru/teknisi).
     */
    public function updateRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(self::ALLOWED_ROLES)],
        ]);

        if ($user->id === $request->user()->id && $data['role'] !== 'admin') {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menurunkan role akun admin Anda sendiri.');
        }

        $user->update(['role' => $data['role']]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Role {$user->name} berhasil diubah menjadi {$data['role']}.");
    }
}
