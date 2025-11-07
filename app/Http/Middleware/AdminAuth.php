<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah session 'user' sudah ada
        if (!$request->session()->has('user')) {
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
