<?php

namespace App\Http\Controllers\Penugasan;

use App\Http\Controllers\Controller;
use App\Models\ModelPenugasan;
use Illuminate\Http\Request;

class ControllerPenugasan extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN INDEX PENUGASAN
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = ModelPenugasan::with([
            'pengaduan.pengadu',
            'pengaduan.pmi',
            'pengaduan.kategori',
            'petugas',
            'pemberi',
        ]);

        // Pencarian data penugasan
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->whereHas('pengaduan', function ($sub) use ($cari) {
                    $sub->where('nomor_tiket', 'like', "%{$cari}%")
                        ->orWhere('judul', 'like', "%{$cari}%");
                })
                    ->orWhereHas('petugas', function ($sub) use ($cari) {
                        $sub->where('nama', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('pemberi', function ($sub) use ($cari) {
                        $sub->where('nama', 'like', "%{$cari}%");
                    });
            });
        }

        $penugasan = $query
            ->orderByDesc('tanggalpenugasan')
            ->orderByDesc('idpenugasan')
            ->paginate(10)
            ->withQueryString();

        // Statistik penugasan
        $totalPenugasan = ModelPenugasan::count();

        $totalPetugas = ModelPenugasan::distinct('iduser')
            ->whereNotNull('iduser')
            ->count('iduser');

        $totalPengaduan = ModelPenugasan::distinct('idpengaduan')
            ->count('idpengaduan');

        return view('admin.penugasan.index', compact(
            'penugasan',
            'totalPenugasan',
            'totalPetugas',
            'totalPengaduan'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN DETAIL PENUGASAN
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $penugasan = ModelPenugasan::with([
            'pengaduan.pengadu',
            'pengaduan.pmi',
            'pengaduan.kategori',
            'pengaduan.wilayah',
            'petugas',
            'pemberi',
        ])->findOrFail($id);

        return view('admin.penugasan.show', compact('penugasan'));
    }
}
