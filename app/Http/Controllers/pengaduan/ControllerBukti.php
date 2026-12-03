<?php

namespace App\Http\Controllers\Pengaduan;

use App\Http\Controllers\Controller;
use App\Models\ModelPengaduan;
use App\Models\ModelBukti;
use App\Models\ModelLogaktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ControllerBukti extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Memastikan Petugas Aktif
    |--------------------------------------------------------------------------
    */
    private function pastikanPetugas(): void
    {
        abort_unless(
            auth('user')->check()
                && auth('user')->user()->role === 'petugas'
                && (bool) auth('user')->user()->aktif,
            403,
            'Akses hanya untuk Petugas yang aktif.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Mengambil Pengaduan yang Ditugaskan kepada Petugas
    |--------------------------------------------------------------------------
    */
    private function pengaduanPetugas(string $idpengaduan): ModelPengaduan
    {
        $this->pastikanPetugas();

        return ModelPengaduan::where('idpengaduan', $idpengaduan)
            ->where('iduser', auth('user')->id())
            ->firstOrFail();
    }

    /*
    |--------------------------------------------------------------------------
    | Mencatat Aktivitas Petugas
    |--------------------------------------------------------------------------
    */
    private function catatAktivitas(
        string $aktivitas,
        string $deskripsi
    ): void {
        ModelLogaktivitas::create([
            'iduser' => auth('user')->id(),
            'aktivitas' => $aktivitas,
            'modul' => 'bukti',
            'deskripsi' => $deskripsi,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Menampilkan Daftar Dokumentasi Penanganan
    |--------------------------------------------------------------------------
    */
    public function index(string $idpengaduan)
    {
        $pengaduan = $this->pengaduanPetugas($idpengaduan);

        $bukti = ModelBukti::where(
            'idpengaduan',
            $pengaduan->idpengaduan
        )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $data = $bukti;

        return view(
            'petugas.pengaduan.bukti.index',
            compact('pengaduan', 'bukti', 'data')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Form Tambah Dokumentasi
    |--------------------------------------------------------------------------
    */
    public function create(string $idpengaduan)
    {
        $pengaduan = $this->pengaduanPetugas($idpengaduan);

        return view(
            'petugas.pengaduan.bukti.create',
            compact('pengaduan')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Menyimpan Dokumentasi
    |--------------------------------------------------------------------------
    */
    public function store(Request $request, string $idpengaduan)
    {
        $pengaduan = $this->pengaduanPetugas($idpengaduan);

        $validated = $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf,doc,docx',
                'max:10240',
            ],
            'keterangan' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'file.required' => 'File dokumentasi wajib diunggah.',
            'file.mimes' => 'Format file harus JPG, JPEG, PNG, PDF, DOC, atau DOCX.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
            'keterangan.max' => 'Keterangan maksimal 1000 karakter.',
        ]);

        $file = $request->file('file');
        $namaAsli = $file->getClientOriginalName();
        $namaFile = Str::uuid() . '.' . $file->getClientOriginalExtension();

        $pathFile = $file->storeAs(
            'bukti-pengaduan',
            $namaFile,
            'public'
        );

        try {
            DB::transaction(function () use (
                $pengaduan,
                $validated,
                $namaAsli,
                $pathFile,
                $file
            ) {
                ModelBukti::create([
                    'idpengaduan' => $pengaduan->idpengaduan,
                    'namafile' => $namaAsli,
                    'pathfile' => $pathFile,
                    'jenisfile' => $file->getClientMimeType(),
                    'ukuranfile' => $file->getSize(),
                    'keterangan' => $validated['keterangan'] ?? null,
                ]);

                $this->catatAktivitas(
                    'Menambahkan dokumentasi penanganan',
                    'Petugas menambahkan dokumentasi untuk pengaduan '
                        . $pengaduan->nomor_tiket
                );
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($pathFile);

            throw $e;
        }

        return redirect()
            ->route('petugas.pengaduan.bukti.index', $pengaduan->idpengaduan)
            ->with('success', 'Dokumentasi berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | Detail Dokumentasi
    |--------------------------------------------------------------------------
    */
    public function show(string $idpengaduan, string $idbukti)
    {
        $pengaduan = $this->pengaduanPetugas($idpengaduan);

        $bukti = ModelBukti::where(
            'idpengaduan',
            $pengaduan->idpengaduan
        )->findOrFail($idbukti);

        return view(
            'petugas.pengaduan.bukti.show',
            compact('pengaduan', 'bukti')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Form Edit Dokumentasi
    |--------------------------------------------------------------------------
    */
    public function edit(string $idpengaduan, string $idbukti)
    {
        $pengaduan = $this->pengaduanPetugas($idpengaduan);

        $bukti = ModelBukti::where(
            'idpengaduan',
            $pengaduan->idpengaduan
        )->findOrFail($idbukti);

        return view(
            'petugas.pengaduan.bukti.edit',
            compact('pengaduan', 'bukti')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Memperbarui Dokumentasi
    |--------------------------------------------------------------------------
    */
    public function update(
        Request $request,
        string $idpengaduan,
        string $idbukti
    ) {
        $pengaduan = $this->pengaduanPetugas($idpengaduan);

        $bukti = ModelBukti::where(
            'idpengaduan',
            $pengaduan->idpengaduan
        )->findOrFail($idbukti);

        $validated = $request->validate([
            'file' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf,doc,docx',
                'max:10240',
            ],
            'keterangan' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'file.mimes' => 'Format file harus JPG, JPEG, PNG, PDF, DOC, atau DOCX.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
            'keterangan.max' => 'Keterangan maksimal 1000 karakter.',
        ]);

        $pathLama = $bukti->pathfile;
        $pathBaru = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');

            $namaFile = Str::uuid()
                . '.'
                . $file->getClientOriginalExtension();

            $pathBaru = $file->storeAs(
                'bukti-pengaduan',
                $namaFile,
                'public'
            );
        }

        try {
            DB::transaction(function () use (
                $bukti,
                $validated,
                $request,
                $pathBaru,
                $pengaduan
            ) {
                $dataUpdate = [
                    'keterangan' => $validated['keterangan'] ?? null,
                ];

                if ($request->hasFile('file')) {
                    $file = $request->file('file');

                    $dataUpdate['namafile'] =
                        $file->getClientOriginalName();

                    $dataUpdate['pathfile'] = $pathBaru;
                    $dataUpdate['jenisfile'] =
                        $file->getClientMimeType();

                    $dataUpdate['ukuranfile'] =
                        $file->getSize();
                }

                $bukti->update($dataUpdate);

                $this->catatAktivitas(
                    'Memperbarui dokumentasi penanganan',
                    'Petugas memperbarui dokumentasi pengaduan '
                        . $pengaduan->nomor_tiket
                );
            });
        } catch (\Throwable $e) {
            if ($pathBaru) {
                Storage::disk('public')->delete($pathBaru);
            }

            throw $e;
        }

        if ($pathBaru && $pathLama) {
            Storage::disk('public')->delete($pathLama);
        }

        return redirect()
            ->route('petugas.pengaduan.bukti.index', $pengaduan->idpengaduan)
            ->with('success', 'Dokumentasi berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | Menghapus Dokumentasi
    |--------------------------------------------------------------------------
    */
    public function destroy(string $idpengaduan, string $idbukti)
    {
        $pengaduan = $this->pengaduanPetugas($idpengaduan);

        $bukti = ModelBukti::where(
            'idpengaduan',
            $pengaduan->idpengaduan
        )->findOrFail($idbukti);

        $pathFile = $bukti->pathfile;

        DB::transaction(function () use (
            $bukti,
            $pengaduan
        ) {
            $bukti->delete();

            $this->catatAktivitas(
                'Menghapus dokumentasi penanganan',
                'Petugas menghapus dokumentasi pengaduan '
                    . $pengaduan->nomor_tiket
            );
        });

        if ($pathFile) {
            Storage::disk('public')->delete($pathFile);
        }

        return redirect()
            ->route('petugas.pengaduan.bukti.index', $pengaduan->idpengaduan)
            ->with('success', 'Dokumentasi berhasil dihapus.');
    }
}
