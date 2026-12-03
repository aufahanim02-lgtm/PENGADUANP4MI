<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ControllerAuthLogout extends Controller
{
    public function logout(Request $request)
    {
        // Logout Admin / Petugas
        Auth::guard('user')->logout();

        // Logout Pengadu
        Auth::guard('pengadu')->logout();

        // Hapus session lama
        $request->session()->invalidate();

        // Regenerasi CSRF token
        $request->session()->regenerateToken();

        // Redirect ke halaman Login
        return redirect()
            ->route('login')
            ->with('success', 'Anda berhasil keluar dari aplikasi.');
    }
}
