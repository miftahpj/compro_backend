<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

class Authenticate
{
    public function handle($request, Closure $next, ...$guards)
    {
        if (!$request->session()->has('user')) {
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
