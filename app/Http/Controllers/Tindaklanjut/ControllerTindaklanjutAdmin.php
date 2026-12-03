<?php

namespace App\Http\Controllers\Tindaklanjut;

use App\Http\Controllers\Controller;
use App\Models\ModelTindaklanjut;
use Illuminate\Http\Request;

class ControllerTindaklanjutAdmin extends Controller
{
    public function index(Request $request)
    {
        $query = ModelTindaklanjut::with([
            'pengaduan.pengadu',
            'pengaduan.kategori',
            'pengaduan.pmi',
            'petugas',
        ]);

        // PENCARIAN
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('keterangan', 'like', "%{$cari}%")
                    ->orWhereHas('pengaduan', function ($pengaduan) use ($cari) {
                        $pengaduan->where('nomor_tiket', 'like', "%{$cari}%")
                            ->orWhere('judul', 'like', "%{$cari}%")
                            ->orWhereHas('pengadu', function ($pengadu) use ($cari) {
                                $pengadu->where('nama', 'like', "%{$cari}%");
                            });
                    })
                    ->orWhereHas('petugas', function ($petugas) use ($cari) {
                        $petugas->where('nama', 'like', "%{$cari}%");
                    });
            });
        }

        // FILTER STATUS
        $statusValid = ['diproses', 'selesai', 'ditolak'];

        if (
            $request->filled('status') &&
            in_array($request->status, $statusValid, true)
        ) {
            $query->where('status', $request->status);
        }

        // DATA PAGINATION
        $tindaklanjut = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $data = $tindaklanjut;

        // STATISTIK KESELURUHAN
        $jumlahTindaklanjut = ModelTindaklanjut::count();

        $jumlahDiproses = ModelTindaklanjut::where(
            'status',
            'diproses'
        )->count();

        $jumlahSelesai = ModelTindaklanjut::where(
            'status',
            'selesai'
        )->count();

        $jumlahDitolak = ModelTindaklanjut::where(
            'status',
            'ditolak'
        )->count();

        return view('admin.tindaklanjut.index', compact(
            'tindaklanjut',
            'data',
            'jumlahTindaklanjut',
            'jumlahDiproses',
            'jumlahSelesai',
            'jumlahDitolak'
        ));
    }

    public function show(string $id)
    {
        $tindaklanjut = ModelTindaklanjut::with([
            'pengaduan.pengadu',
            'pengaduan.pmi',
            'pengaduan.kategori',
            'pengaduan.wilayah',
            'petugas',
        ])->findOrFail($id);

        $pengaduan = $tindaklanjut->pengaduan;

        return view('admin.tindaklanjut.show', compact(
            'tindaklanjut',
            'pengaduan'
        ));
    }
}
