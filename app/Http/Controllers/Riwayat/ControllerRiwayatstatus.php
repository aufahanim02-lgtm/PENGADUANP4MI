<?php

namespace App\Http\Controllers\Riwayat;

use App\Http\Controllers\Controller;
use App\Models\ModelRiwayatstatus;
use Illuminate\Http\Request;

class ControllerRiwayatstatus extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN INDEX RIWAYAT STATUS
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = ModelRiwayatstatus::with([
            'pengaduan.pengadu',
            'pengaduan.kategori',
            'petugas',
        ]);

        // Pencarian berdasarkan tiket, judul, petugas, atau status
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('statuslama', 'like', "%{$cari}%")
                    ->orWhere('statusbaru', 'like', "%{$cari}%")
                    ->orWhere('keterangan', 'like', "%{$cari}%")
                    ->orWhereHas('pengaduan', function ($sub) use ($cari) {
                        $sub->where('nomor_tiket', 'like', "%{$cari}%")
                            ->orWhere('judul', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('petugas', function ($sub) use ($cari) {
                        $sub->where('nama', 'like', "%{$cari}%");
                    });
            });
        }

        $riwayatstatus = $query
            ->orderByDesc('created_at')
            ->orderByDesc('idriwayatstatus')
            ->paginate(10)
            ->withQueryString();

        // Statistik riwayat
        $totalRiwayat = ModelRiwayatstatus::count();

        $totalPengaduan = ModelRiwayatstatus::distinct('idpengaduan')
            ->count('idpengaduan');

        $totalPetugas = ModelRiwayatstatus::distinct('iduser')
            ->whereNotNull('iduser')
            ->count('iduser');

        return view('admin.riwayatstatus.index', compact(
            'riwayatstatus',
            'totalRiwayat',
            'totalPengaduan',
            'totalPetugas'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN DETAIL RIWAYAT STATUS
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $riwayatstatus = ModelRiwayatstatus::with([
            'pengaduan.pengadu',
            'pengaduan.pmi',
            'pengaduan.kategori',
            'pengaduan.wilayah',
            'petugas',
        ])->findOrFail($id);

        return view('admin.riwayatstatus.show', compact(
            'riwayatstatus'
        ));
    }
}
