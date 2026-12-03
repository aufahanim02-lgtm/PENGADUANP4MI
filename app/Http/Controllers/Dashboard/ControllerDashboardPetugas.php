<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ModelPengaduan;
use App\Models\ModelTindaklanjut;

class ControllerDashboardPetugas extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI PETUGAS
        |--------------------------------------------------------------------------
        */

        abort_unless(
            auth('user')->check()
                && auth('user')->user()->role === 'petugas'
                && auth('user')->user()->aktif,
            403,
            'Anda tidak memiliki akses ke dashboard Petugas.'
        );

        $iduser = auth('user')->id();

        /*
        |--------------------------------------------------------------------------
        | QUERY PENGADUAN PETUGAS
        |--------------------------------------------------------------------------
        |
        | Hanya menghitung pengaduan dengan iduser yang
        | menunjukkan petugas yang sedang bertanggung jawab.
        |
        */

        $pengaduanSaya = ModelPengaduan::query()
            ->where('iduser', $iduser);

        /*
        |--------------------------------------------------------------------------
        | STATISTIK PENGADUAN
        |--------------------------------------------------------------------------
        */

        $jumlahPengaduan = (clone $pengaduanSaya)->count();

        $jumlahMenunggu = (clone $pengaduanSaya)
            ->where('status', 'menunggu_verifikasi')
            ->count();

        $jumlahDiproses = (clone $pengaduanSaya)
            ->where('status', 'diproses')
            ->count();

        $jumlahSelesai = (clone $pengaduanSaya)
            ->where('status', 'selesai')
            ->count();

        $jumlahDitolak = (clone $pengaduanSaya)
            ->where('status', 'ditolak')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | PENGADUAN TERBARU
        |--------------------------------------------------------------------------
        */

        $pengaduanTerbaru = (clone $pengaduanSaya)
            ->with([
                'pengadu',
                'kategori',
                'pmi',
            ])
            ->orderByDesc('created_at')
            ->orderByDesc('idpengaduan')
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | JUMLAH TINDAK LANJUT
        |--------------------------------------------------------------------------
        |
        | Menghitung tindak lanjut yang dibuat oleh petugas
        | yang sedang login.
        |
        */

        $jumlahTindaklanjut = ModelTindaklanjut::where(
            'iduser',
            $iduser
        )->count();

        /*
        |--------------------------------------------------------------------------
        | JUMLAH PENUGASAN AKTIF
        |--------------------------------------------------------------------------
        |
        | Menghitung pengaduan yang saat ini menjadi
        | tanggung jawab petugas, bukan riwayat penugasan.
        |
        */

        $jumlahPenugasan = (clone $pengaduanSaya)->count();

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        return view('petugas.dashboard.dashboardpetugas', compact(
            'jumlahPengaduan',
            'jumlahMenunggu',
            'jumlahDiproses',
            'jumlahSelesai',
            'jumlahDitolak',
            'pengaduanTerbaru',
            'jumlahTindaklanjut',
            'jumlahPenugasan'
        ));
    }
}
