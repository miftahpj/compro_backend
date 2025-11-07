<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ComproUser;

class AuthController extends Controller
{
    /**
     * Tampilkan form login.
     */
    public function showLoginForm()
    {
        return view('auth.login'); // pastikan file: resources/views/auth/login.blade.php
    }

    /**
     * Proses login manual (tanpa hash password).
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_user' => 'required|string',
            'password'  => 'required|string',
        ]);

        $credentials = $request->only('nama_user', 'password');

        // Cek user berdasarkan nama_user
        $user = ComproUser::where('nama_user', $credentials['nama_user'])->first();

        if ($user && $user->password === $credentials['password']) {
            // Simpan data user ke session
            session(['user' => $user]);

            // Arahkan ke dashboard
            return redirect()->route('admin.dashboard');
        }

        // Jika gagal
        return back()->withErrors(['login' => 'Nama pengguna atau password salah.'])->withInput();
    }

    /**
     * Logout user.
     */
    public function logout(Request $request)
    {
        // Hapus semua session user
        $request->session()->forget('user');

        // Tambahan keamanan untuk invalidasi session & regenerate token CSRF
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect ke halaman login
        return redirect()->route('admin.login')->with('success', 'Anda telah logout.');
    }
}
