<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ModelUser;
use App\Models\ModelPengadu;
use App\Models\ModelKategori;
use App\Models\ModelWilayah;
use App\Models\ModelNegara;
use App\Models\ModelPmi;
use App\Models\ModelPengaduan;
use App\Models\ModelNotifikasi;
use App\Models\ModelPerusahaan;
use App\Models\ModelTindaklanjut;
use App\Models\ModelPenugasan;
use App\Models\ModelRiwayatstatus;
use App\Models\ModelLogaktivitas;

class ControllerDashboardAdmin extends Controller
{
    public function index()
    {
        // ==========================================
        // 1. DATA PENGGUNA
        // ==========================================

        $jumlahUser = ModelUser::count();

        $jumlahAdmin = ModelUser::where('role', 'admin')->count();

        $jumlahPetugas = ModelUser::where('role', 'petugas')->count();

        // ==========================================
        // 2. DATA MASTER
        // ==========================================

        $jumlahPengadu = ModelPengadu::count();

        $jumlahKategori = ModelKategori::count();

        $jumlahWilayah = ModelWilayah::count();

        $jumlahNegara = ModelNegara::count();

        $jumlahPerusahaan = ModelPerusahaan::count();

        $jumlahPmi = ModelPmi::count();

        // Data kategori beserta jumlah pengaduan
        $kategori = ModelKategori::withCount('pengaduan')
            ->orderBy('namakategori')
            ->get();

        // ==========================================
        // 3. DATA PENGADUAN
        // ==========================================

        $jumlahPengaduan = ModelPengaduan::count();

        $jumlahMenunggu = ModelPengaduan::where(
            'status',
            'menunggu_verifikasi'
        )->count();

        $jumlahDiproses = ModelPengaduan::where(
            'status',
            'diproses'
        )->count();

        $jumlahSelesai = ModelPengaduan::where(
            'status',
            'selesai'
        )->count();

        $jumlahDitolak = ModelPengaduan::where(
            'status',
            'ditolak'
        )->count();

        // ==========================================
        // 4. DATA AKTIVITAS
        // ==========================================

        $jumlahNotifikasi = ModelNotifikasi::count();

        $jumlahTindaklanjut = ModelTindaklanjut::count();

        $jumlahPenugasan = ModelPenugasan::count();

        $jumlahRiwayatstatus = ModelRiwayatstatus::count();

        $jumlahLogaktivitas = ModelLogaktivitas::count();

        // ==========================================
        // 5. PENGADUAN TERBARU
        // ==========================================

        $pengaduanTerbaru = ModelPengaduan::with([
            'pengadu',
            'kategori',
            'pmi',
            'petugas',
        ])
            ->latest()
            ->take(5)
            ->get();

        // ==========================================
        // 6. KIRIM DATA KE DASHBOARD
        // ==========================================

        return view(
            'admin.dashboard.dashboardadmin',
            compact(
                'jumlahUser',
                'jumlahAdmin',
                'jumlahPetugas',

                'jumlahPengadu',
                'jumlahKategori',
                'jumlahWilayah',
                'jumlahNegara',
                'jumlahPerusahaan',
                'jumlahPmi',

                'jumlahPengaduan',
                'jumlahMenunggu',
                'jumlahDiproses',
                'jumlahSelesai',
                'jumlahDitolak',

                'jumlahNotifikasi',
                'jumlahTindaklanjut',
                'jumlahPenugasan',
                'jumlahRiwayatstatus',
                'jumlahLogaktivitas',

                'kategori',
                'pengaduanTerbaru'
            )
        );
    }
}
