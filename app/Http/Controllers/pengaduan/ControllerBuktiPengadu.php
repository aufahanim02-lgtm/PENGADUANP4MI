<?php

namespace App\Http\Controllers\Pengaduan;

use App\Http\Controllers\Controller;
use App\Models\ModelBukti;
use App\Models\ModelPengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ControllerBuktiPengadu extends Controller
{
    /**
     * Memastikan akun Pengadu sudah login dan aktif.
     */
    private function pastikanPengaduAktif(): int
    {
        abort_unless(
            auth('pengadu')->check()
                && auth('pengadu')->user()->aktif,
            403,
            'Akses hanya untuk akun Pengadu yang aktif.'
        );

        return (int) auth('pengadu')->id();
    }

    /**
     * Mengambil pengaduan milik Pengadu yang sedang login.
     */
    private function cariPengaduan(int $idpengaduan): ModelPengaduan
    {
        $idpengadu = $this->pastikanPengaduAktif();

        return ModelPengaduan::where('idpengadu', $idpengadu)
            ->where('idpengaduan', $idpengaduan)
            ->firstOrFail();
    }

    /**
     * Mengambil bukti yang terhubung dengan pengaduan milik Pengadu.
     */
    private function cariBukti(
        int $idpengaduan,
        int $idbukti
    ): ModelBukti {
        $pengaduan = $this->cariPengaduan($idpengaduan);

        return ModelBukti::where('idpengaduan', $pengaduan->idpengaduan)
            ->where('idbukti', $idbukti)
            ->firstOrFail();
    }

    /**
     * Halaman daftar bukti.
     */
    public function index(int $idpengaduan)
    {
        $pengaduan = $this->cariPengaduan($idpengaduan);

        $bukti = ModelBukti::where(
            'idpengaduan',
            $pengaduan->idpengaduan
        )
            ->latest('idbukti')
            ->get();

        return view('pengadu.pengaduan.bukti.index', compact(
            'pengaduan',
            'bukti'
        ));
    }

    /**
     * Form tambah bukti.
     */
    public function create(int $idpengaduan)
    {
        $pengaduan = $this->cariPengaduan($idpengaduan);

        return view('pengadu.pengaduan.bukti.create', compact(
            'pengaduan'
        ));
    }

    /**
     * Menyimpan bukti baru.
     */
    public function store(Request $request, int $idpengaduan)
    {
        $pengaduan = $this->cariPengaduan($idpengaduan);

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
                'max:255',
            ],
        ], [
            'file.required' => 'Silakan pilih file bukti.',
            'file.file' => 'File yang diunggah tidak valid.',
            'file.mimes' => 'Format file harus JPG, JPEG, PNG, PDF, DOC, atau DOCX.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
            'keterangan.max' => 'Keterangan maksimal 255 karakter.',
        ]);

        $file = $request->file('file');

        $path = $file->store('bukti-pengaduan', 'public');

        if (!$path) {
            throw ValidationException::withMessages([
                'file' => 'File gagal disimpan. Silakan coba kembali.',
            ]);
        }

        ModelBukti::create([
            'idpengaduan' => $pengaduan->idpengaduan,
            'iduser' => null,
            'namafile' => $file->getClientOriginalName(),
            'pathfile' => $path,
            'jenisfile' => $file->getClientMimeType(),
            'ukuranfile' => $file->getSize(),
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('pengadu.pengaduan.bukti.index', $idpengaduan)
            ->with('success', 'Bukti pengaduan berhasil diunggah.');
    }

    /**
     * Halaman detail bukti.
     */
    public function show(int $idpengaduan, int $idbukti)
    {
        $pengaduan = $this->cariPengaduan($idpengaduan);
        $bukti = $this->cariBukti($idpengaduan, $idbukti);

        return view('pengadu.pengaduan.bukti.show', compact(
            'pengaduan',
            'bukti'
        ));
    }

    /**
     * Mengunduh file bukti.
     */
    public function download(int $idpengaduan, int $idbukti)
    {
        $bukti = $this->cariBukti($idpengaduan, $idbukti);

        abort_unless(
            Storage::disk('public')->exists($bukti->pathfile),
            404,
            'File bukti tidak ditemukan.'
        );

        return Storage::disk('public')->download(
            $bukti->pathfile,
            $bukti->namafile
        );
    }

    /**
     * Form edit bukti.
     */
    public function edit(int $idpengaduan, int $idbukti)
    {
        $pengaduan = $this->cariPengaduan($idpengaduan);
        $bukti = $this->cariBukti($idpengaduan, $idbukti);

        return view('pengadu.pengaduan.bukti.edit', compact(
            'pengaduan',
            'bukti'
        ));
    }

    /**
     * Memperbarui keterangan atau file bukti.
     */
    public function update(
        Request $request,
        int $idpengaduan,
        int $idbukti
    ) {
        $bukti = $this->cariBukti($idpengaduan, $idbukti);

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
                'max:255',
            ],
        ], [
            'file.file' => 'File yang diunggah tidak valid.',
            'file.mimes' => 'Format file harus JPG, JPEG, PNG, PDF, DOC, atau DOCX.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
            'keterangan.max' => 'Keterangan maksimal 255 karakter.',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');

            $pathBaru = $file->store('bukti-pengaduan', 'public');

            if (!$pathBaru) {
                throw ValidationException::withMessages([
                    'file' => 'File pengganti gagal disimpan.',
                ]);
            }

            $pathLama = $bukti->pathfile;

            $bukti->update([
                'namafile' => $file->getClientOriginalName(),
                'pathfile' => $pathBaru,
                'jenisfile' => $file->getClientMimeType(),
                'ukuranfile' => $file->getSize(),
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            if ($pathLama && Storage::disk('public')->exists($pathLama)) {
                Storage::disk('public')->delete($pathLama);
            }
        } else {
            $bukti->update([
                'keterangan' => $validated['keterangan'] ?? null,
            ]);
        }

        return redirect()
            ->route('pengadu.pengaduan.bukti.index', $idpengaduan)
            ->with('success', 'Bukti pengaduan berhasil diperbarui.');
    }

    /**
     * Menghapus bukti.
     */
    public function destroy(int $idpengaduan, int $idbukti)
    {
        $bukti = $this->cariBukti($idpengaduan, $idbukti);

        $path = $bukti->pathfile;

        $bukti->delete();

        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->route('pengadu.pengaduan.bukti.index', $idpengaduan)
            ->with('success', 'Bukti pengaduan berhasil dihapus.');
    }
}
