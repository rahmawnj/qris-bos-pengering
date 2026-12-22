<?php

namespace App\\Http\\Middleware;

use App\\Providers\\RouteServiceProvider;
use Closure;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\Auth;
use Symfony\\Component\\HttpFoundation\\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \\Closure(\\Illuminate\\Http\\Request): (\\Symfony\\Component\\HttpFoundation\\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        // Login page harus mengenali sesi akun database maupun Super Admin konfigurasi.
        $guards = empty($guards) ? ['web', 'admin_config'] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::shouldUse($guard);

                return redirect(RouteServiceProvider::HOME);
            }
        }

        return $next($request);
    }
}
