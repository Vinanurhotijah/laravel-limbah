<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
{
    $users = \App\Models\User::all();
    return view('pengaturan.manajemen_akun', compact('users'));
}
public function edit($id)
{
    $user = User::findOrFail($id);

    if (auth()->user()->id != $id) {
        abort(403, 'Anda tidak memiliki izin untuk mengedit akun ini.');
    }

    $user = \App\Models\User::findOrFail($id);
    return view('pengaturan.edit_akun', compact('user'));
}

public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    if (auth()->user()->id != $id) {
        abort(403, 'Anda tidak memiliki izin untuk mengedit akun ini.');
    }

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email,' . $id,
        'password' => 'nullable|string|min:6|confirmed',
    ]);

    $user->name = $request->name;
    $user->email = $request->email;

    // hanya update password kalau diisi
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return redirect()->route('manajemen.index')->with('success', 'Akun berhasil diperbarui.');
}
public function create()
{
    return view('pengaturan.tambah_akun');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users',
        'password' => 'required|string|min:6|confirmed',
        'role' => 'required|in:Admin,Pimpinan,petugas'
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role,
    ]);

    return redirect()->route('manajemen.index')->with('success', 'Akun berhasil ditambahkan.');
}


}
