<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Untuk data_admin (admin only)
    public function index()
    {
        $admins = User::where('role', 'admin')->get();
        return view('admin.data_admin', compact('admins'));
    }

    // Untuk data_user (user only)
    public function users()
    {
        $users = User::where('role', 'user')->get();
        return view('admin.data_user', compact('users'));
    }

    // Untuk data_petugas
    public function petugas()
    {
        $petugas = User::where('role', 'petugas')->get();
        return view('admin.data_petugas', compact('petugas'));
    }

    public function createPetugas()
    {
        return view('admin.tambah_petugas');
    }

    public function storePetugas(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ], [
            'email.unique' => 'Email ini sudah terdaftar!',
            'email.email' => 'Format email tidak valid!',
            'password.min' => 'Password minimal 8 karakter!',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'petugas'
        ]);

        return redirect('/data_petugas')->with('success', 'Petugas berhasil ditambahkan');
    }

    public function editPetugas($id)
    {
        $petugas = User::findOrFail($id);
        return view('admin.edit_petugas', compact('petugas'));
    }

    public function updatePetugas(Request $request, $id)
    {
        $petugas = User::findOrFail($id);
        $petugas->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect('/data_petugas');
    }

    public function destroyPetugas($id)
    {
        User::destroy($id);
        return redirect('/data_petugas');
    }

    public function create()
    {
        return view('admin.tambah_admin');
    }

    // Untuk form tambah user di data_user
    public function createUser()
    {
        return view('admin.tambah_user');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ], [
            'email.unique' => 'Email ini sudah terdaftar!',
            'email.email' => 'Format email tidak valid!',
            'password.min' => 'Password minimal 8 karakter!',
        ]);

        $role = $request->role ?? 'user';
        
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $role
        ]);

        if ($role == 'admin') {
            return redirect('/data_admin')->with('success', 'Admin berhasil ditambahkan');
        }
        
        return redirect('/data_user')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $admin = User::findOrFail($id);
        return view('admin.edit_admin', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        $admin = User::findOrFail($id);
        $admin->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect('/data_admin');
    }

    public function destroy($id)
    {
        User::destroy($id);
        return redirect('/data_admin');
    }

    public function destroyUser($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();
            return redirect('/data_user')->with('success', 'User berhasil dihapus');
        } catch (\Exception $e) {
            return redirect('/data_user')->with('error', 'Gagal menghapus user: ' . $e->getMessage());
        }
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edit_user', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect('/data_user')->with('success', 'User berhasil diperbarui');
    }
}

