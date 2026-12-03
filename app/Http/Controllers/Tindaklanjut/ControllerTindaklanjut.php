<?php

namespace App\Http\Controllers\Tindaklanjut;

use App\Http\Controllers\Controller;
use App\Models\ModelPengaduan;
use App\Models\ModelTindaklanjut;
use App\Models\ModelRiwayatstatus;
use App\Models\ModelNotifikasi;
use App\Models\ModelLogaktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ControllerTindaklanjut extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PEMERIKSAAN AKSES PETUGAS
    |--------------------------------------------------------------------------
    */

    private function pengaduanPetugas(string $idpengaduan): ModelPengaduan
    {
        abort_unless(
            auth('user')->check()
                && auth('user')->user()->role === 'petugas'
                && (bool) auth('user')->user()->aktif,
            403,
            'Anda tidak memiliki akses sebagai Petugas.'
        );

        return ModelPengaduan::where(
            'iduser',
            auth('user')->id()
        )->findOrFail($idpengaduan);
    }

    /*
    |--------------------------------------------------------------------------
    | KUNCI PENGADUAN DI DALAM TRANSAKSI
    |--------------------------------------------------------------------------
    */

    private function kunciPengaduanPetugas(
        string $idpengaduan
    ): ModelPengaduan {
        // Pastikan Petugas masih memiliki akses.
        $this->pengaduanPetugas($idpengaduan);

        // Kunci baris dan periksa kembali kepemilikan pengaduan.
        return ModelPengaduan::where(
            'iduser',
            auth('user')->id()
        )
            ->lockForUpdate()
            ->findOrFail($idpengaduan);
    }

    /*
    |--------------------------------------------------------------------------
    | PEMERIKSAAN STATUS PENGADUAN
    |--------------------------------------------------------------------------
    */

    private function pastikanBisaDitindaklanjuti(
        ModelPengaduan $pengaduan
    ): void {
        abort_unless(
            $pengaduan->status === 'diproses',
            403,
            'Tindak lanjut hanya dapat dilakukan pada pengaduan yang sedang diproses.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY TINDAK LANJUT
    |--------------------------------------------------------------------------
    */

    private function queryTindaklanjut(string $idpengaduan)
    {
        return ModelTindaklanjut::where(
            'idpengaduan',
            $idpengaduan
        );
    }

    /*
    |--------------------------------------------------------------------------
    | AMBIL TINDAK LANJUT TERBARU
    |--------------------------------------------------------------------------
    */

    private function tindaklanjutTerbaru(
        int $idpengaduan,
        ?int $kecualiId = null
    ): ?ModelTindaklanjut {
        $query = ModelTindaklanjut::where(
            'idpengaduan',
            $idpengaduan
        );

        if ($kecualiId !== null) {
            $query->where(
                'idtindaklanjut',
                '!=',
                $kecualiId
            );
        }

        return $query
            ->orderByDesc('tanggal')
            ->orderByDesc('idtindaklanjut')
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | CATAT RIWAYAT STATUS
    |--------------------------------------------------------------------------
    */

    private function catatRiwayat(
        ModelPengaduan $pengaduan,
        ?string $statusLama,
        string $statusBaru,
        string $keterangan
    ): void {
        ModelRiwayatstatus::create([
            'idpengaduan' => $pengaduan->idpengaduan,
            'iduser' => auth('user')->id(),
            'statuslama' => $statusLama,
            'statusbaru' => $statusBaru,
            'keterangan' => $keterangan,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | CATAT NOTIFIKASI
    |--------------------------------------------------------------------------
    */

    private function catatNotifikasi(
        ModelPengaduan $pengaduan,
        string $judul,
        string $pesan
    ): void {
        ModelNotifikasi::create([
            'idpengadu' => $pengaduan->idpengadu,
            'idpengaduan' => $pengaduan->idpengaduan,
            'judul' => $judul,
            'pesan' => $pesan,
            'dibaca' => false,
        ]);
    }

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
            'modul' => 'tindaklanjut',
            'deskripsi' => $deskripsi,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX TINDAK LANJUT
    |--------------------------------------------------------------------------
    */

    public function index(string $idpengaduan)
    {
        $pengaduan = $this->pengaduanPetugas($idpengaduan);

        $tindaklanjut = $this->queryTindaklanjut(
            $pengaduan->idpengaduan
        )
            ->with('petugas')
            ->orderByDesc('tanggal')
            ->orderByDesc('idtindaklanjut')
            ->paginate(10);

        $data = $tindaklanjut;

        return view(
            'petugas.tindaklanjut.index',
            compact('pengaduan', 'tindaklanjut', 'data')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH TINDAK LANJUT
    |--------------------------------------------------------------------------
    */

    public function create(string $idpengaduan)
    {
        $pengaduan = $this->pengaduanPetugas($idpengaduan);

        if ($pengaduan->status !== 'diproses') {
            return redirect()
                ->route(
                    'petugas.pengaduan.tindaklanjut.index',
                    $idpengaduan
                )
                ->with(
                    'error',
                    'Tindak lanjut hanya dapat ditambahkan pada pengaduan yang sedang diproses.'
                );
        }

        return view(
            'petugas.tindaklanjut.create',
            compact('pengaduan')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN TINDAK LANJUT
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request,
        string $idpengaduan
    ) {
        $validated = $request->validate([
            'keterangan' => [
                'required',
                'string',
                'max:5000',
            ],
            'tanggal' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'status' => [
                'required',
                'in:diproses,selesai',
            ],
        ]);

        DB::transaction(function () use (
            $idpengaduan,
            $validated
        ) {
            $pengaduan = $this->kunciPengaduanPetugas(
                $idpengaduan
            );

            $this->pastikanBisaDitindaklanjuti($pengaduan);

            $statusLama = $pengaduan->status;
            $statusBaru = $validated['status'];

            ModelTindaklanjut::create([
                'idpengaduan' => $pengaduan->idpengaduan,
                'iduser' => auth('user')->id(),
                'keterangan' => $validated['keterangan'],
                'tanggal' => $validated['tanggal'],
                'status' => $statusBaru,
            ]);

            $pengaduan->update([
                'status' => $statusBaru,
            ]);

            if ($statusLama !== $statusBaru) {
                $this->catatRiwayat(
                    $pengaduan,
                    $statusLama,
                    $statusBaru,
                    $validated['keterangan']
                );
            }

            $this->catatNotifikasi(
                $pengaduan,
                'Pembaruan tindak lanjut pengaduan',
                'Tindak lanjut pengaduan ' .
                    $pengaduan->nomor_tiket .
                    ' telah diperbarui. Status saat ini: ' .
                    $statusBaru . '.'
            );

            $this->catatAktivitas(
                'tambah_tindaklanjut',
                'Petugas menambahkan tindak lanjut untuk ' .
                    $pengaduan->nomor_tiket .
                    ' dengan status ' . $statusBaru
            );
        });

        return redirect()
            ->route(
                'petugas.pengaduan.tindaklanjut.index',
                $idpengaduan
            )
            ->with(
                'success',
                'Tindak lanjut berhasil ditambahkan.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL TINDAK LANJUT
    |--------------------------------------------------------------------------
    */

    public function show(
        string $idpengaduan,
        string $idtindaklanjut
    ) {
        $pengaduan = $this->pengaduanPetugas($idpengaduan);

        $tindaklanjut = $this->queryTindaklanjut(
            $pengaduan->idpengaduan
        )
            ->with('petugas')
            ->findOrFail($idtindaklanjut);

        return view(
            'petugas.tindaklanjut.show',
            compact('pengaduan', 'tindaklanjut')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT TINDAK LANJUT
    |--------------------------------------------------------------------------
    */

    public function edit(
        string $idpengaduan,
        string $idtindaklanjut
    ) {
        $pengaduan = $this->pengaduanPetugas($idpengaduan);

        if ($pengaduan->status !== 'diproses') {
            return redirect()
                ->route(
                    'petugas.pengaduan.tindaklanjut.index',
                    $idpengaduan
                )
                ->with(
                    'error',
                    'Tindak lanjut tidak dapat diubah karena pengaduan tidak sedang diproses.'
                );
        }

        $tindaklanjut = $this->queryTindaklanjut(
            $pengaduan->idpengaduan
        )->findOrFail($idtindaklanjut);

        return view(
            'petugas.tindaklanjut.edit',
            compact('pengaduan', 'tindaklanjut')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE TINDAK LANJUT
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        string $idpengaduan,
        string $idtindaklanjut
    ) {
        $validated = $request->validate([
            'keterangan' => [
                'required',
                'string',
                'max:5000',
            ],
            'tanggal' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'status' => [
                'required',
                'in:diproses,selesai',
            ],
        ]);

        DB::transaction(function () use (
            $idpengaduan,
            $idtindaklanjut,
            $validated
        ) {
            $pengaduan = $this->kunciPengaduanPetugas(
                $idpengaduan
            );

            $this->pastikanBisaDitindaklanjuti($pengaduan);

            $tindaklanjut = $this->queryTindaklanjut(
                $pengaduan->idpengaduan
            )
                ->lockForUpdate()
                ->findOrFail($idtindaklanjut);

            $statusLama = $pengaduan->status;

            $tindaklanjut->update([
                'keterangan' => $validated['keterangan'],
                'tanggal' => $validated['tanggal'],
                'status' => $validated['status'],
                'iduser' => auth('user')->id(),
            ]);

            // Status pengaduan mengikuti tindak lanjut terbaru.
            $terbaru = $this->tindaklanjutTerbaru(
                $pengaduan->idpengaduan
            );

            $statusBaru = $terbaru
                ? $terbaru->status
                : 'diproses';

            $pengaduan->update([
                'status' => $statusBaru,
            ]);

            if ($statusLama !== $statusBaru) {
                $this->catatRiwayat(
                    $pengaduan,
                    $statusLama,
                    $statusBaru,
                    'Status diperbarui melalui perubahan tindak lanjut: ' .
                        $validated['keterangan']
                );
            }

            $this->catatNotifikasi(
                $pengaduan,
                'Tindak lanjut diperbarui',
                'Tindak lanjut pengaduan ' .
                    $pengaduan->nomor_tiket .
                    ' telah diperbarui. Status saat ini: ' .
                    $statusBaru . '.'
            );

            $this->catatAktivitas(
                'ubah_tindaklanjut',
                'Petugas memperbarui tindak lanjut pengaduan ' .
                    $pengaduan->nomor_tiket
            );
        });

        return redirect()
            ->route(
                'petugas.pengaduan.tindaklanjut.index',
                $idpengaduan
            )
            ->with(
                'success',
                'Tindak lanjut berhasil diperbarui.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS TINDAK LANJUT
    |--------------------------------------------------------------------------
    */

    public function destroy(
        string $idpengaduan,
        string $idtindaklanjut
    ) {
        DB::transaction(function () use (
            $idpengaduan,
            $idtindaklanjut
        ) {
            $pengaduan = $this->kunciPengaduanPetugas(
                $idpengaduan
            );

            $this->pastikanBisaDitindaklanjuti($pengaduan);

            $tindaklanjut = $this->queryTindaklanjut(
                $pengaduan->idpengaduan
            )
                ->lockForUpdate()
                ->findOrFail($idtindaklanjut);

            $statusLama = $pengaduan->status;

            $tindaklanjut->delete();

            // Hitung kembali status berdasarkan catatan terbaru.
            $terbaru = $this->tindaklanjutTerbaru(
                $pengaduan->idpengaduan
            );

            $statusBaru = $terbaru
                ? $terbaru->status
                : 'diproses';

            $pengaduan->update([
                'status' => $statusBaru,
            ]);

            if ($statusLama !== $statusBaru) {
                $this->catatRiwayat(
                    $pengaduan,
                    $statusLama,
                    $statusBaru,
                    'Status diperbarui setelah tindak lanjut dihapus.'
                );
            }

            $this->catatNotifikasi(
                $pengaduan,
                'Tindak lanjut dihapus',
                'Salah satu catatan tindak lanjut pengaduan ' .
                    $pengaduan->nomor_tiket .
                    ' telah dihapus. Status saat ini: ' .
                    $statusBaru . '.'
            );

            $this->catatAktivitas(
                'hapus_tindaklanjut',
                'Petugas menghapus tindak lanjut pengaduan ' .
                    $pengaduan->nomor_tiket
            );
        });

        return redirect()
            ->route(
                'petugas.pengaduan.tindaklanjut.index',
                $idpengaduan
            )
            ->with(
                'success',
                'Tindak lanjut berhasil dihapus.'
            );
    }
}
