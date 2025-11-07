<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\ComproUser;
use Illuminate\Support\Str;

class CheckModuleAccess
{
    public function handle(Request $request, Closure $next)
    {
        $user = session('user');

        // Jika belum login → arahkan ke login
        if (!$user) {
            return redirect()->route('admin.login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil nama modul dari URL, misal: admin/payment → "payment"
        $segments = $request->segments();
        $modulName = $segments[1] ?? null; // ambil setelah 'admin'
        if (!$modulName) {
            return $next($request);
        }

        // Ambil semua modul yang user punya
        $userData = ComproUser::with(['roles.permissions.modul'])->find($user->id_user);
        $allowedModules = $userData ? $userData->modules()->pluck('nama_modul')->map(fn($m) => Str::slug($m, '-'))->toArray() : [];

        // Cek apakah modul ini ada di daftar user
        if (!in_array(Str::slug($modulName, '-'), $allowedModules)) {
            abort(403, 'Anda tidak memiliki akses ke modul ini.');
        }

        return $next($request);
    }
}
