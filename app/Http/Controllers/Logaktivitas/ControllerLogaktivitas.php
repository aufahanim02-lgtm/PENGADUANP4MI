<?php

namespace App\Http\Controllers\Logaktivitas;

use App\Http\Controllers\Controller;
use App\Models\ModelLogaktivitas;
use Illuminate\Http\Request;

class ControllerLogaktivitas extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN INDEX LOG AKTIVITAS
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = ModelLogaktivitas::with('user');

        // Filter berdasarkan aktivitas
        if ($request->filled('aktivitas')) {
            $query->where('aktivitas', $request->aktivitas);
        }

        // Filter berdasarkan modul
        if ($request->filled('modul')) {
            $query->where('modul', $request->modul);
        }

        // Pencarian data
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('aktivitas', 'like', "%{$cari}%")
                    ->orWhere('modul', 'like', "%{$cari}%")
                    ->orWhere('deskripsi', 'like', "%{$cari}%")
                    ->orWhere('ip', 'like', "%{$cari}%")
                    ->orWhereHas('user', function ($sub) use ($cari) {
                        $sub->where('nama', 'like', "%{$cari}%")
                            ->orWhere('username', 'like', "%{$cari}%");
                    });
            });
        }

        $logaktivitas = $query
            ->orderByDesc('created_at')
            ->orderByDesc('idlogaktivitas')
            ->paginate(15)
            ->withQueryString();

        // Statistik
        $totalLog = ModelLogaktivitas::count();

        $totalHariIni = ModelLogaktivitas::whereDate(
            'created_at',
            today()
        )->count();

        $totalPengguna = ModelLogaktivitas::whereNotNull('iduser')
            ->distinct()
            ->count('iduser');

        $daftarAktivitas = ModelLogaktivitas::select('aktivitas')
            ->whereNotNull('aktivitas')
            ->distinct()
            ->orderBy('aktivitas')
            ->pluck('aktivitas');

        $daftarModul = ModelLogaktivitas::select('modul')
            ->whereNotNull('modul')
            ->distinct()
            ->orderBy('modul')
            ->pluck('modul');

        return view('admin.logaktivitas.index', compact(
            'logaktivitas',
            'totalLog',
            'totalHariIni',
            'totalPengguna',
            'daftarAktivitas',
            'daftarModul'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN DETAIL LOG AKTIVITAS
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $logaktivitas = ModelLogaktivitas::with('user')
            ->findOrFail($id);

        return view('admin.logaktivitas.show', compact(
            'logaktivitas'
        ));
    }
}
