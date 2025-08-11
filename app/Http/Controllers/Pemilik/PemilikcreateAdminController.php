<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PemilikcreateAdminController extends Controller
{
    // Tampilkan semua admin
    public function index()
    {
        $admins = User::where('role', 'admin')->get();
        return view('pemilik.admin.index', compact('admins'));
    }

    // Tampilkan form tambah admin
    public function create()
    {
        return view('pemilik.admin.create');
    }

    // Simpan data admin baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:6',
            'alamat' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
        ]);

        User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'role' => 'admin',
        ]);

        return redirect()->route('pemilik.admin.index')->with('success', 'Admin berhasil ditambahkan.');
    }

    // Tampilkan form edit admin
    public function edit($id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);
        return view('pemilik.admin.edit', compact('admin'));
    }

    // Update data admin
    public function update(Request $request, $id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $admin->id,
            'alamat' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'password' => 'nullable|string|min:6',
        ]);

        $admin->update([
            'nama' => $request->nama,
            'username' => $request->username,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'password' => $request->password ? Hash::make($request->password) : $admin->password,
        ]);

        return redirect()->route('pemilik.admin.index')->with('success', 'Admin berhasil diperbarui.');
    }

    // Hapus data admin
    public function destroy($id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);
        $admin->delete();

        return redirect()->route('pemilik.admin.index')->with('success', 'Admin berhasil dihapus.');
    }
}
