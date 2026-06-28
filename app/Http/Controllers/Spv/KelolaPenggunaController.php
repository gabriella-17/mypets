<?php

namespace App\Http\Controllers\Spv;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class KelolaPenggunaController extends Controller
{
    public function index()
    {
        $users = User::orderByRaw("FIELD(role,'admin','spv','kasir')")
                     ->orderBy('nama_lengkap')
                     ->get();

        return view('spv.kelola-user', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'username'     => 'required|string|max:50|unique:users,username|alpha_dash',
            'password'     => 'required|string|min:6',
            'role'         => ['required', Rule::in(['kasir', 'spv', 'admin'])],
        ], [
            'username.unique'     => 'Username sudah dipakai.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, dan underscore.',
            'password.min'        => 'Password minimal 6 karakter.',
        ]);

        User::create([
            'nama_lengkap'        => $request->nama_lengkap,
            'username'            => $request->username,
            'password'            => Hash::make($request->password),
            'role'                => $request->role,
            'is_active'           => true,
            'must_change_password'=> true,
        ]);

        return redirect()->route('spv.users.index')
                         ->with('success', "User {$request->nama_lengkap} berhasil ditambahkan.");
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'username'     => ['required', 'string', 'max:50', 'alpha_dash',
                               Rule::unique('users', 'username')->ignore($user->id)],
            'role'         => ['required', Rule::in(['kasir', 'spv', 'admin'])],
            'password'     => 'nullable|string|min:6',
        ]);

        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'username'     => $request->username,
            'role'         => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password']             = Hash::make($request->password);
            $data['must_change_password'] = true;
        }

        $user->update($data);

        return redirect()->route('spv.users.index')
                         ->with('success', "Data user {$user->nama_lengkap} berhasil diperbarui.");
    }

    public function toggleAktif(User $user)
    {
        // Jangan nonaktifkan diri sendiri
        if ($user->id === auth()->id()) {
            return redirect()->route('spv.users.index')
                             ->with('error', 'Tidak bisa menonaktifkan akun sendiri.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('spv.users.index')
                         ->with('success', "User {$user->nama_lengkap} berhasil {$status}.");
    }
}
