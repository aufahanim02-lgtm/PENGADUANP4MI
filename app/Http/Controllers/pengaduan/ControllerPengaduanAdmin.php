<?php

namespace App\Http\Controllers\Pengaduan;

use App\Http\Controllers\Controller;
use App\Models\ModelPengaduan;
use App\Models\ModelUser;
use App\Models\ModelPenugasan;
use App\Models\ModelNotifikasi;
use App\Models\ModelLogaktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ControllerPengaduanAdmin extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CATAT LOG AKTIVITAS
    |--------------------------------------------------------------------------
    */

    private function catatAktivitas(
        string $aktivitas,
        string $deskripsi
    ): void {
        ModelLogaktivitas::create([
            'iduser' => auth('user')->id(),
            'aktivitas' => $aktivitas,
            'modul' => 'pengaduan',
            'deskripsi' => $deskripsi,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX DATA PENGADUAN
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = ModelPengaduan::with([
            'pengadu',
            'pmi',
            'kategori',
            'wilayah',
            'petugas',
            'penugasan.petugas',
            'penugasan.pemberi',
        ]);

        // Pencarian pengaduan
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nomor_tiket', 'like', "%{$cari}%")
                    ->orWhere('judul', 'like', "%{$cari}%")
                    ->orWhereHas('pengadu', function ($sub) use ($cari) {
                        $sub->where('nama', 'like', "%{$cari}%");
                    });
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengaduan = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $data = $pengaduan;

        // Statistik pengaduan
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

        return view('admin.pengaduan.index', compact(
            'pengaduan',
            'data',
            'jumlahPengaduan',
            'jumlahMenunggu',
            'jumlahDiproses',
            'jumlahSelesai',
            'jumlahDitolak'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL PENGADUAN
    |--------------------------------------------------------------------------
    */

    public function show(string $id)
    {
        $pengaduan = ModelPengaduan::with([
            'pengadu',
            'pmi',
            'kategori',
            'wilayah',
            'petugas',
            'bukti',
            'tindaklanjut.petugas',
            'riwayatstatus.petugas',
            'penugasan.petugas',
            'penugasan.pemberi',
        ])->findOrFail($id);

        $petugas = ModelUser::where('role', 'petugas')
            ->where('aktif', true)
            ->orderBy('nama')
            ->get();

        return view('admin.pengaduan.show', compact(
            'pengaduan',
            'petugas'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | TUGASKAN PENGADUAN KEPADA PETUGAS
    |--------------------------------------------------------------------------
    */

    public function tugaskan(Request $request, string $id)
    {
        $validated = $request->validate([
            'iduser' => [
                'required',
                'integer',
                'exists:user,iduser',
            ],
            'catatan' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        // Pastikan akun benar-benar Petugas dan masih aktif
        $petugas = ModelUser::where(
            'iduser',
            $validated['iduser']
        )
            ->where('role', 'petugas')
            ->where('aktif', true)
            ->first();

        if (!$petugas) {
            return back()
                ->withErrors([
                    'iduser' => 'Petugas tidak ditemukan atau akun sedang tidak aktif.',
                ])
                ->withInput();
        }

        $berhasil = DB::transaction(function () use (
            $id,
            $petugas,
            $validated
        ) {
            // Kunci data agar tidak terjadi penugasan bersamaan
            $pengaduan = ModelPengaduan::where(
                'idpengaduan',
                $id
            )
                ->lockForUpdate()
                ->firstOrFail();

            // Pengaduan final tidak dapat ditugaskan kembali
            if (in_array($pengaduan->status, ['selesai', 'ditolak'], true)) {
                return false;
            }

            // Simpan penugasan baru tanpa menghapus riwayat lama
            ModelPenugasan::create([
                'idpengaduan' => $pengaduan->idpengaduan,
                'iduser' => $petugas->iduser,
                'idpemberi' => auth('user')->id(),
                'catatan' => $validated['catatan'] ?? null,
                'tanggalpenugasan' => now(),
            ]);

            // Simpan ID petugas yang menerima penugasan terbaru
            $pengaduan->update([
                'iduser' => $petugas->iduser,
            ]);

            // Notifikasi untuk Pengadu
            ModelNotifikasi::create([
                'idpengadu' => $pengaduan->idpengadu,
                'idpengaduan' => $pengaduan->idpengaduan,
                'judul' => 'Pengaduan telah ditugaskan',
                'pesan' => 'Pengaduan Anda dengan nomor tiket ' .
                    $pengaduan->nomor_tiket .
                    ' telah ditugaskan kepada petugas untuk ditangani.',
                'dibaca' => false,
            ]);

            // Catat aktivitas Admin
            $this->catatAktivitas(
                'tugaskan_pengaduan',
                'Admin menugaskan pengaduan ' .
                    $pengaduan->nomor_tiket .
                    ' kepada ' .
                    $petugas->nama
            );

            return true;
        });

        if (!$berhasil) {
            return back()->with(
                'error',
                'Pengaduan yang sudah selesai atau ditolak tidak dapat ditugaskan kembali.'
            );
        }

        return redirect()
            ->route('admin.pengaduan.show', $id)
            ->with(
                'success',
                'Pengaduan berhasil ditugaskan kepada Petugas.'
            );
    }
}
