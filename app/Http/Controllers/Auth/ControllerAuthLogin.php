<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ControllerAuthLogin extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN LOGIN ADMIN DAN PETUGAS
    |--------------------------------------------------------------------------
    */

    public function showLogin()
    {
        if (Auth::guard('user')->check()) {
            return $this->redirectByRole(
                Auth::guard('user')->user()->role
            );
        }

        if (Auth::guard('pengadu')->check()) {
            return redirect()->route('pengadu.dashboard');
        }

        return view('auth.login');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES LOGIN ADMIN DAN PETUGAS
    |--------------------------------------------------------------------------
    */

    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $key = 'user|' .
            Str::lower($request->input('username')) .
            '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'username' => 'Terlalu banyak percobaan login. Silakan coba kembali beberapa saat lagi.',
            ]);
        }

        $credentials = $request->only([
            'username',
            'password',
        ]);

        /*
        |--------------------------------------------------------------------------
        | LOGIN ADMIN / PETUGAS
        |--------------------------------------------------------------------------
        */

        if (Auth::guard('user')->attempt($credentials)) {

            $user = Auth::guard('user')->user();

            // Periksa status akun
            if (!$user->aktif) {

                Auth::guard('user')->logout();

                RateLimiter::hit($key, 60);

                return back()
                    ->withErrors([
                        'username' => 'Akun Anda sedang tidak aktif.',
                    ])
                    ->onlyInput('username');
            }

            // Bersihkan batas percobaan login
            RateLimiter::clear($key);

            // Regenerasi session
            $request->session()->regenerate();

            // Arahkan berdasarkan role
            return $this->redirectByRole($user->role);
        }

        /*
        |--------------------------------------------------------------------------
        | LOGIN GAGAL
        |--------------------------------------------------------------------------
        */

        RateLimiter::hit($key, 60);

        return back()
            ->withErrors([
                'username' => 'Username atau password yang Anda masukkan salah.',
            ])
            ->onlyInput('username');
    }

    /*
    |--------------------------------------------------------------------------
    | REDIRECT BERDASARKAN ROLE
    |--------------------------------------------------------------------------
    */

    private function redirectByRole(string $role)
    {
        return match ($role) {

            'admin' => redirect()->route('admin.dashboard'),

            'petugas' => redirect()->route('petugas.dashboard'),

            default => abort(403, 'Role pengguna tidak valid.'),
        };
    }
}
