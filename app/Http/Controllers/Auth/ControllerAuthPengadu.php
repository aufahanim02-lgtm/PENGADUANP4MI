<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ModelPengadu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ControllerAuthPengadu extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN LOGIN PENGADU
    |--------------------------------------------------------------------------
    */

    public function showLogin()
    {
        if (Auth::guard('pengadu')->check()) {
            return redirect()->route('pengadu.dashboard');
        }

        if (Auth::guard('user')->check()) {
            return redirect()->route('login');
        }

        return view('auth.pengadu.login');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES LOGIN PENGADU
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

        $key = 'pengadu|' . Str::lower($request->username) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'username' => 'Terlalu banyak percobaan login. Silakan coba kembali beberapa saat lagi.',
            ]);
        }

        if (Auth::guard('pengadu')->attempt(
            $request->only('username', 'password')
        )) {
            $pengadu = Auth::guard('pengadu')->user();

            if (!$pengadu->aktif) {
                Auth::guard('pengadu')->logout();

                RateLimiter::hit($key, 60);

                return back()
                    ->withErrors([
                        'username' => 'Akun Pengadu Anda sedang tidak aktif.',
                    ])
                    ->onlyInput('username');
            }

            RateLimiter::clear($key);

            $request->session()->regenerate();

            return redirect()
                ->intended(route('pengadu.dashboard'));
        }

        RateLimiter::hit($key, 60);

        return back()
            ->withErrors([
                'username' => 'Username atau password yang Anda masukkan salah.',
            ])
            ->onlyInput('username');
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN REGISTER PENGADU
    |--------------------------------------------------------------------------
    */

    public function showRegister()
    {
        if (Auth::guard('pengadu')->check()) {
            return redirect()->route('pengadu.dashboard');
        }

        return view('auth.pengadu.register');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES REGISTER PENGADU
    |--------------------------------------------------------------------------
    */

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
            ],

            'nik' => [
                'required',
                'string',
                'max:30',
                Rule::unique('pengadu', 'nik'),
            ],

            'nohp' => [
                'required',
                'string',
                'max:20',
            ],

            'alamat' => [
                'required',
                'string',
                'max:1000',
            ],

            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('pengadu', 'username'),
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'nohp.required' => 'Nomor HP wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $pengadu = new ModelPengadu();

        $pengadu->nama = $validated['nama'];
        $pengadu->nik = $validated['nik'];
        $pengadu->nohp = $validated['nohp'];
        $pengadu->alamat = $validated['alamat'];
        $pengadu->username = $validated['username'];
        $pengadu->password = Hash::make($validated['password']);
        $pengadu->aktif = true;

        $pengadu->save();

        Auth::guard('pengadu')->login($pengadu);

        $request->session()->regenerate();

        return redirect()
            ->route('pengadu.dashboard')
            ->with('success', 'Pendaftaran berhasil. Selamat datang di Portal Pengaduan P4MI!');
    }
}
