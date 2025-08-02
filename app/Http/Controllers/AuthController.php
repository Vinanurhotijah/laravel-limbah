<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    public function loginMobile(Request $request)
    {
        // Validasi input dari request
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Cari user berdasarkan email
        $user = User::where('email', $request->email)->first();

        // Cek apakah user ditemukan dan password cocok
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Login gagal'], 401);
        }

        // Kembalikan respons JSON jika berhasil login
        return response()->json([
            'message' => 'Login berhasil',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]
        ]);
    }

    public function showlogin()
    {
       

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
    
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
    
            // Cek role user yang login
            $user = Auth::user();

            if ($user->role === 'Admin') {
                return redirect()->intended('/');
            } elseif ($user->role === 'Pimpinan') {
                return redirect()->intended('/pimpinan/Dashboard');
            }

            return redirect('/Masuk');

        }
    
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }
    

    public function showregis()
    {
       

        return view('auth.regis');
    }

    public function regis(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,pimpinan,petugas',
        ]);
    
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), 
            'role' => $request->role, 
        ]);
    
        return redirect('/Masuk')->with('success', 'Pendaftaran berhasil. Silakan login.');
        
    }
}