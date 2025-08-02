<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AkunController extends Controller
{
    public function ubahPassword(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password_lama' => 'required',
        'password_baru' => 'required|min:6',
    ]);

    $user = \App\Models\User::where('email', $request->email)->first();

    if (!$user) {
        return response()->json(['message' => 'User tidak ditemukan'], 404);
    }

    if (!\Hash::check($request->password_lama, $user->password)) {
        return response()->json(['message' => 'Password lama salah'], 403);
    }

    $user->password = bcrypt($request->password_baru);
    $user->save();

    return response()->json(['message' => 'Password berhasil diubah']);
}

}
