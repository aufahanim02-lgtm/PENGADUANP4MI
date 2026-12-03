<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ModelPengaduan;
use App\Models\ModelPmi;
use App\Models\ModelNotifikasi;

class ControllerDashboardPengadu extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI AKUN PENGADU
        |--------------------------------------------------------------------------
        */

        abort_unless(
            auth('pengadu')->check()
                && auth('pengadu')->user()->aktif,
            403,
            'Anda tidak memiliki akses ke dashboard Pengadu.'
        );

        $idPengadu = auth('pengadu')->id();

        /*
        |--------------------------------------------------------------------------
        | QUERY PENGADUAN MILIK PENGADU
        |--------------------------------------------------------------------------
        */

        $dataPengaduan = ModelPengaduan::where(
            'idpengadu',
            $idPengadu
        );

        /*
        |--------------------------------------------------------------------------
        | STATISTIK PENGADUAN
        |--------------------------------------------------------------------------
        */

        $jumlahPengaduan = (clone $dataPengaduan)->count();

        $jumlahMenunggu = (clone $dataPengaduan)
            ->where('status', 'menunggu_verifikasi')
            ->count();

        $jumlahDiproses = (clone $dataPengaduan)
            ->where('status', 'diproses')
            ->count();

        $jumlahSelesai = (clone $dataPengaduan)
            ->where('status', 'selesai')
            ->count();

        $jumlahDitolak = (clone $dataPengaduan)
            ->where('status', 'ditolak')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | DATA PMI MILIK PENGADU
        |--------------------------------------------------------------------------
        */

        $jumlahPmi = ModelPmi::where(
            'idpengadu',
            $idPengadu
        )->count();

        /*
        |--------------------------------------------------------------------------
        | PENGADUAN TERBARU
        |--------------------------------------------------------------------------
        */

        $pengaduanTerbaru = ModelPengaduan::with([
            'kategori',
            'pmi',
            'petugas',
        ])
            ->where('idpengadu', $idPengadu)
            ->orderByDesc('created_at')
            ->orderByDesc('idpengaduan')
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI PENGADU
        |--------------------------------------------------------------------------
        */

        $jumlahNotifikasi = ModelNotifikasi::where(
            'idpengadu',
            $idPengadu
        )->count();

        $jumlahBelumDibaca = ModelNotifikasi::where(
            'idpengadu',
            $idPengadu
        )
            ->where('dibaca', false)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD PENGADU
        |--------------------------------------------------------------------------
        */

        return view('pengadu.dashboard.dashboardpengadu', compact(
            'jumlahPengaduan',
            'jumlahMenunggu',
            'jumlahDiproses',
            'jumlahSelesai',
            'jumlahDitolak',
            'jumlahPmi',
            'jumlahNotifikasi',
            'jumlahBelumDibaca',
            'pengaduanTerbaru'
        ));
    }
}
