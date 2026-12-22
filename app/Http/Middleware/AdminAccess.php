<?php

namespace App\\Http\\Middleware;

use Closure;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\Auth;

class AdminAccess
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('admin_config')->check()) {
            // Jadikan akun konfigurasi sebagai user aktif selama request ini.
            Auth::shouldUse('admin_config');

            return $next($request);
        }

        if (Auth::guard('web')->check() && Auth::guard('web')->user()->role === 'admin') {
            Auth::shouldUse('web');

            return $next($request);
        }

        return redirect()->route('login')->with('error', 'Anda tidak memiliki akses.');
    }
}
