<?php

namespace App\\Http\\Middleware;

use Closure;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\Auth;
use Symfony\\Component\\HttpFoundation\\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $userRole = null;

        // Kompatibilitas dengan sesi hardcoded admin versi sebelumnya.
        if (session('is_hardcoded_admin') && session()->has('admin_data.role')) {
            $userRole = session('admin_data.role');
        }

        // Super Admin konfigurasi menggunakan guard terpisah dari tabel users.
        if (!$userRole && Auth::guard('admin_config')->check()) {
            Auth::shouldUse('admin_config');
            $userRole = Auth::guard('admin_config')->user()->role;
        }

        if (!$userRole && Auth::guard('web')->check()) {
            Auth::shouldUse('web');
            $userRole = Auth::guard('web')->user()->role;
        }

        if (
            !$userRole &&
            array_key_exists('outlet', config('auth.guards', [])) &&
            Auth::guard('outlet')->check()
        ) {
            Auth::shouldUse('outlet');
            $userRole = 'outlet';
        }

        // Super Admin memiliki hak akses pada route yang mensyaratkan role admin.
        $roleMatches = $userRole && (
            in_array($userRole, $roles, true) ||
            ($userRole === 'super_admin' && in_array('admin', $roles, true))
        );

        if ($roleMatches) {
            return $next($request);
        }

        if (!$userRole) {
            return redirect()->route('login');
        }

        abort(403, 'Akses Ditolak.');
    }
}
