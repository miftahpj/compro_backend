<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ComproUser;

class AdminController extends Controller
{
    public function dashboard()
    {
        $user = session('user');

        if (!$user) {
            return redirect()->route('admin.login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil data user beserta roles & modul
        $userData = ComproUser::with(['roles.permissions.modul'])->find($user->id_user);

        // Ambil modul yang bisa diakses user
        $modules = $userData ? $userData->modules() : collect([]);

        // Render halaman dashboard menggunakan layout admin
        return view('admin.dashboard', compact('userData', 'modules'));
    }

    public function users()
    {
        $users = ComproUser::all();
        return view('admin.users.index', compact('users')); // layout otomatis di admin.users.index
    }
}
