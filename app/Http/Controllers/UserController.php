<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Pastikan hanya owner yang bisa akses semua fungsi di sini
    private function cekOwner()
    {
        if (auth()->user()->role !== 'owner') {
            abort(403, 'Akses ditolak. Hanya Owner yang dapat mengelola akun.');
        }
    }

    public function index()
    {
        $this->cekOwner();

        $users = User::orderByRaw("FIELD(role, 'owner', 'karyawan')")
            ->orderBy('name')
            ->get();

        return view('akun.index', compact('users'));
    }

    public function store(Request $request)
    {
        $this->cekOwner();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:owner,karyawan',
        ], [
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return back()->with('success', 'Akun baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $this->cekOwner();

        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:owner,karyawan',
            'password' => 'nullable|string|min:6',
        ], [
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        // Password hanya diubah kalau kolomnya diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Data akun berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $this->cekOwner();

        // Cegah owner menghapus akunnya sendiri
        if ((int) $id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun yang sedang dipakai!');
        }

        User::findOrFail($id)->delete();

        return back()->with('success', 'Akun berhasil dihapus!');
    }
}