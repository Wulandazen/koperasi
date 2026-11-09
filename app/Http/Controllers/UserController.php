<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    // Menampilkan daftar pengguna
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('users.index', compact('users'));
    }

    // Menampilkan form tambah pengguna
    public function create()
    {
        return view('users.create');
    }

    // Menyimpan pengguna baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'anggota'])],
            'is_active' => ['required', 'boolean'],
        ]);

        $user = new User();

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = $validated['password'];
        $user->role = $validated['role'];
        $user->is_active = $validated['is_active'];

        $user->save();

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    // Menampilkan detail pengguna
    public function show(string $id)
    {
        $user = User::findOrFail($id);

        return view('users.show', compact('user'));
    }

    // Menampilkan form edit pengguna
    public function edit(string $id)
    {
        $user = User::findOrFail($id);

        return view('users.edit', compact('user'));
    }

    // Memperbarui data pengguna
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'anggota'])],
            'is_active' => ['required', 'boolean'],
        ]);

        // Admin tidak boleh menonaktifkan atau mengubah role dirinya sendiri.
        if (
            Auth::id() === $user->id &&
            (
                $validated['role'] !== 'admin' ||
                !$validated['is_active']
            )
        ) {
            throw ValidationException::withMessages([
                'role' => 'Anda tidak dapat menonaktifkan atau mengubah role akun sendiri.',
            ]);
        }

        // Jangan sampai tidak ada admin aktif yang tersisa.
        $isLastActiveAdmin = $user->role === 'admin'
            && $user->is_active
            && User::where('role', 'admin')
                ->where('is_active', true)
                ->where('id', '!=', $user->id)
                ->doesntExist();

        if (
            $isLastActiveAdmin &&
            (
                $validated['role'] !== 'admin' ||
                !$validated['is_active']
            )
        ) {
            throw ValidationException::withMessages([
                'role' => 'Tidak dapat menonaktifkan atau mengubah role admin terakhir.',
            ]);
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->is_active = $validated['is_active'];

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()
            ->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // Menghapus pengguna
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        if (Auth::id() === $user->id) {
            return back()->withErrors([
                'user' => 'Anda tidak dapat menghapus akun sendiri.',
            ]);
        }

        $isLastActiveAdmin = $user->role === 'admin'
            && $user->is_active
            && User::where('role', 'admin')
                ->where('is_active', true)
                ->where('id', '!=', $user->id)
                ->doesntExist();

        if ($isLastActiveAdmin) {
            return back()->withErrors([
                'user' => 'Admin aktif terakhir tidak dapat dihapus.',
            ]);
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
