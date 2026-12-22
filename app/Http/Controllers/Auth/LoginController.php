<?php

namespace App\\Http\\Controllers\\Auth;

use App\\Http\\Controllers\\Controller;
use App\\Providers\\RouteServiceProvider;
use Illuminate\\Foundation\\Auth\\AuthenticatesUsers;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\Auth;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Guard yang berhasil digunakan pada proses login saat ini.
     */
    protected string $authenticatedGuard = 'web';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Coba akun Super Admin konfigurasi terlebih dahulu, lalu akun database.
     */
    protected function attemptLogin(Request $request): bool
    {
        $credentials = $this->credentials($request);

        if (Auth::guard('admin_config')->attempt($credentials)) {
            $this->authenticatedGuard = 'admin_config';
            Auth::shouldUse('admin_config');

            return true;
        }

        $this->authenticatedGuard = 'web';

        return Auth::guard('web')->attempt(
            $credentials,
            $request->boolean('remember')
        );
    }

    /**
     * Pastikan response login mengambil user dari guard yang benar.
     */
    protected function guard()
    {
        return Auth::guard($this->authenticatedGuard);
    }

    /**
     * Logout dari kedua guard agar sesi akun konfigurasi dan database bersih.
     */
    public function logout(Request $request)
    {
        Auth::guard('admin_config')->logout();
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $this->loggedOut($request);

        return redirect('/');
    }
}
