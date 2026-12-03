<?php

namespace App\Http\Controllers\Pengaduan;

use App\Http\Controllers\Controller;
use App\Models\ModelPengaduan;
use App\Models\ModelKategori;
use App\Models\ModelWilayah;
use App\Models\ModelPmi;
use App\Models\ModelNotifikasi;
use App\Models\ModelRiwayatstatus;
use App\Models\ModelLogaktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ControllerPengaduan extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PEMERIKSAAN ROLE
    |--------------------------------------------------------------------------
    */

    private function isPengadu(): bool
    {
        return auth('pengadu')->check()
            && (bool) auth('pengadu')->user()->aktif;
    }

    private function isPetugas(): bool
    {
        return auth('user')->check()
            && auth('user')->user()->role === 'petugas'
            && (bool) auth('user')->user()->aktif;
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY PENGADUAN BERDASARKAN ROLE
    |--------------------------------------------------------------------------
    */

    private function queryPengaduan()
    {
        if ($this->isPengadu()) {
            return ModelPengaduan::where(
                'idpengadu',
                auth('pengadu')->id()
            );
        }

        if ($this->isPetugas()) {
            return ModelPengaduan::where(
                'iduser',
                auth('user')->id()
            );
        }

        abort(403, 'Anda tidak memiliki akses ke data pengaduan.');
    }

    /*
    |--------------------------------------------------------------------------
    | LOKASI VIEW
    |--------------------------------------------------------------------------
    */

    private function viewPath(string $view): string
    {
        return $this->isPengadu()
            ? 'pengadu.pengaduan.' . $view
            : 'petugas.pengaduan.' . $view;
    }

    /*
    |--------------------------------------------------------------------------
    | DATA PMI MILIK PENGADU
    |--------------------------------------------------------------------------
    */

    private function dataPmiPengadu()
    {
        return ModelPmi::where(
            'idpengadu',
            auth('pengadu')->id()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MEMASTIKAN PENGADU MEMILIKI PMI
    |--------------------------------------------------------------------------
    */

    private function pastikanPengaduMemilikiPmi(): void
    {
        if (!$this->dataPmiPengadu()->exists()) {
            throw ValidationException::withMessages([
                'idpmi' => 'Anda wajib mengisi data PMI terlebih dahulu sebelum membuat pengaduan.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ATURAN VALIDASI
    |--------------------------------------------------------------------------
    */

    private function aturanValidasi(): array
    {
        return [
            'idpmi' => [
                'required',
                'integer',
                'exists:pmi,idpmi',
            ],

            'idkategori' => [
                'required',
                'integer',
                'exists:kategori,idkategori',
            ],

            'judul' => [
                'required',
                'string',
                'max:200',
            ],

            'isi' => [
                'required',
                'string',
            ],

            'tanggal' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'tanggalkejadian' => [
                'nullable',
                'date',
                'before_or_equal:tanggal',
            ],

            'lokasikejadian' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI KEPEMILIKAN PMI
    |--------------------------------------------------------------------------
    */

    private function pastikanPmiMilikPengadu(int $idpmi): void
    {
        $milikPengadu = $this->dataPmiPengadu()
            ->where('idpmi', $idpmi)
            ->exists();

        if (!$milikPengadu) {
            throw ValidationException::withMessages([
                'idpmi' => 'Data PMI tidak ditemukan atau bukan milik akun Anda.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI KATEGORI AKTIF
    |--------------------------------------------------------------------------
    */

    private function pastikanKategoriAktif(int $idkategori): void
    {
        $aktif = ModelKategori::where('idkategori', $idkategori)
            ->where('aktif', 1)
            ->exists();

        if (!$aktif) {
            throw ValidationException::withMessages([
                'idkategori' => 'Kategori pengaduan tidak aktif atau tidak ditemukan.',
            ]);
        }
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
        ?string $keterangan = null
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
    | BUAT NOMOR TIKET UNIK
    |--------------------------------------------------------------------------
    */

    private function buatNomorTiket(): string
    {
        do {
            $nomorTiket = 'P4MI-'
                . now()->format('Ymd')
                . '-'
                . strtoupper(Str::random(6));
        } while (
            ModelPengaduan::where('nomor_tiket', $nomorTiket)->exists()
        );

        return $nomorTiket;
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX PENGADUAN
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = $this->queryPengaduan();

        if ($request->filled('cari')) {
            $cari = $request->input('cari');

            $query->where(function ($q) use ($cari) {
                $q->where('nomor_tiket', 'like', "%{$cari}%")
                    ->orWhere('judul', 'like', "%{$cari}%");
            });
        }

        $statusValid = [
            'menunggu_verifikasi',
            'diproses',
            'selesai',
            'ditolak',
        ];

        if (
            $request->filled('status')
            && in_array($request->status, $statusValid, true)
        ) {
            $query->where('status', $request->status);
        }

        $pengaduan = (clone $query)
            ->with([
                'pengadu',
                'pmi.negara',
                'kategori',
                'wilayah',
                'petugas',
            ])
            ->orderByDesc('created_at')
            ->orderByDesc('idpengaduan')
            ->paginate(10)
            ->withQueryString();

        $data = $pengaduan;

        $queryStatistik = $this->queryPengaduan();

        $totalPengaduan = (clone $queryStatistik)->count();

        $totalMenunggu = (clone $queryStatistik)
            ->where('status', 'menunggu_verifikasi')
            ->count();

        $totalDiproses = (clone $queryStatistik)
            ->where('status', 'diproses')
            ->count();

        $totalSelesai = (clone $queryStatistik)
            ->where('status', 'selesai')
            ->count();

        $totalDitolak = (clone $queryStatistik)
            ->where('status', 'ditolak')
            ->count();

        $jumlah = $totalPengaduan;
        $menungguVerifikasi = $totalMenunggu;
        $diproses = $totalDiproses;
        $selesai = $totalSelesai;
        $ditolak = $totalDitolak;

        $pengaduanMenunggu = $totalMenunggu;
        $pengaduanDiproses = $totalDiproses;
        $pengaduanSelesai = $totalSelesai;
        $pengaduanDitolak = $totalDitolak;

        return view($this->viewPath('index'), compact(
            'pengaduan',
            'data',
            'jumlah',
            'totalPengaduan',
            'totalMenunggu',
            'totalDiproses',
            'totalSelesai',
            'totalDitolak',
            'menungguVerifikasi',
            'diproses',
            'selesai',
            'ditolak',
            'pengaduanMenunggu',
            'pengaduanDiproses',
            'pengaduanSelesai',
            'pengaduanDitolak'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH PENGADUAN
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        abort_unless($this->isPengadu(), 403);

        $pmi = $this->dataPmiPengadu()
            ->orderBy('nama')
            ->get();

        if ($pmi->isEmpty()) {
            return redirect()
                ->route('pengadu.pmi.create')
                ->with(
                    'warning',
                    'Silakan lengkapi data PMI terlebih dahulu sebelum membuat pengaduan.'
                );
        }

        // Mengambil kategori aktif berdasarkan kolom namakategori.
        $kategori = ModelKategori::query()
            ->where('aktif', 1)
            ->orderBy('namakategori', 'asc')
            ->get();

        $wilayah = ModelWilayah::query()
            ->orderBy('provinsi')
            ->orderBy('kabupaten')
            ->orderBy('kecamatan')
            ->get();

        return view('pengadu.pengaduan.create', [
            'pmi' => $pmi,
            'kategori' => $kategori,
            'wilayah' => $wilayah,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PENGADUAN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        abort_unless($this->isPengadu(), 403);

        $this->pastikanPengaduMemilikiPmi();

        $validated = $request->validate(
            $this->aturanValidasi()
        );

        $this->pastikanPmiMilikPengadu(
            (int) $validated['idpmi']
        );

        $this->pastikanKategoriAktif(
            (int) $validated['idkategori']
        );

        $pengaduan = DB::transaction(function () use ($validated) {

            $pengaduan = ModelPengaduan::create([
                ...$validated,

                'idpengadu' => auth('pengadu')->id(),
                'iduser' => null,

                'nomor_tiket' => $this->buatNomorTiket(),

                'status' => 'menunggu_verifikasi',
            ]);

            $this->catatRiwayat(
                $pengaduan,
                null,
                'menunggu_verifikasi',
                'Pengadu mengirimkan pengaduan.'
            );

            ModelNotifikasi::create([
                'idpengadu' => $pengaduan->idpengadu,
                'idpengaduan' => $pengaduan->idpengaduan,
                'judul' => 'Pengaduan berhasil dikirim',
                'pesan' => 'Pengaduan Anda dengan nomor tiket '
                    . $pengaduan->nomor_tiket
                    . ' berhasil dikirim dan menunggu verifikasi.',
                'dibaca' => false,
            ]);

            return $pengaduan;
        });

        return redirect()
            ->route('pengadu.pengaduan.show', $pengaduan->idpengaduan)
            ->with('success', 'Pengaduan berhasil dikirim.');
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL PENGADUAN
    |--------------------------------------------------------------------------
    */

    public function show(string $id)
    {
        $pengaduan = $this->queryPengaduan()
            ->with([
                'pengadu',
                'pmi.negara',
                'kategori',
                'wilayah',
                'petugas',
                'bukti',
                'tindaklanjut.petugas',
                'riwayatstatus.petugas',
                'penugasan.petugas',
                'penugasan.pemberi',
            ])
            ->findOrFail($id);

        return view(
            $this->viewPath('show'),
            compact('pengaduan')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT PENGADUAN
    |--------------------------------------------------------------------------
    */

    public function edit(string $id)
    {
        abort_unless($this->isPengadu(), 403);

        $pengaduan = $this->queryPengaduan()
            ->findOrFail($id);

        if ($pengaduan->status !== 'menunggu_verifikasi') {
            return redirect()
                ->route('pengadu.pengaduan.show', $id)
                ->with(
                    'error',
                    'Pengaduan tidak dapat diubah karena sudah diverifikasi.'
                );
        }

        $pmi = $this->dataPmiPengadu()
            ->orderBy('nama')
            ->get();

        if ($pmi->isEmpty()) {
            return redirect()
                ->route('pengadu.pmi.create')
                ->with(
                    'warning',
                    'Silakan lengkapi data PMI terlebih dahulu.'
                );
        }

        $kategori = ModelKategori::query()
            ->where('aktif', 1)
            ->orderBy('namakategori', 'asc')
            ->get();

        $wilayah = ModelWilayah::query()
            ->orderBy('provinsi')
            ->orderBy('kabupaten')
            ->orderBy('kecamatan')
            ->get();

        return view('pengadu.pengaduan.edit', compact(
            'pengaduan',
            'pmi',
            'kategori',
            'wilayah'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PENGADUAN
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, string $id)
    {
        abort_unless($this->isPengadu(), 403);

        $this->pastikanPengaduMemilikiPmi();

        $validated = $request->validate(
            $this->aturanValidasi()
        );

        $this->pastikanPmiMilikPengadu(
            (int) $validated['idpmi']
        );

        $this->pastikanKategoriAktif(
            (int) $validated['idkategori']
        );

        DB::transaction(function () use ($id, $validated) {

            $pengaduan = $this->queryPengaduan()
                ->lockForUpdate()
                ->findOrFail($id);

            if ($pengaduan->status !== 'menunggu_verifikasi') {
                throw ValidationException::withMessages([
                    'status' => 'Pengaduan tidak dapat diubah karena sudah diverifikasi.',
                ]);
            }

            $pengaduan->update($validated);
        });

        return redirect()
            ->route('pengadu.pengaduan.show', $id)
            ->with('success', 'Pengaduan berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS PENGADUAN
    |--------------------------------------------------------------------------
    */

    public function destroy(string $id)
    {
        abort_unless($this->isPetugas(), 403);

        $this->queryPengaduan()->findOrFail($id);

        return back()->with(
            'error',
            'Pengaduan tidak boleh dihapus oleh Petugas.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFIKASI PENGADUAN
    |--------------------------------------------------------------------------
    */

    public function verifikasi(Request $request, string $id)
    {
        abort_unless($this->isPetugas(), 403);

        $validated = $request->validate([
            'status' => [
                'required',
                'in:diproses,ditolak',
            ],

            'catatanpenolakan' => [
                'required_if:status,ditolak',
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($id, $validated) {

            $pengaduan = $this->queryPengaduan()
                ->lockForUpdate()
                ->findOrFail($id);

            if ($pengaduan->status !== 'menunggu_verifikasi') {
                throw ValidationException::withMessages([
                    'status' => 'Pengaduan ini sudah pernah diverifikasi.',
                ]);
            }

            $statusLama = $pengaduan->status;
            $statusBaru = $validated['status'];

            $keterangan = $statusBaru === 'ditolak'
                ? $validated['catatanpenolakan']
                : 'Pengaduan telah diverifikasi dan sedang diproses.';

            $pengaduan->update([
                'status' => $statusBaru,
                'iduser' => auth('user')->id(),

                'catatanpenolakan' => $statusBaru === 'ditolak'
                    ? $validated['catatanpenolakan']
                    : null,
            ]);

            $this->catatRiwayat(
                $pengaduan,
                $statusLama,
                $statusBaru,
                $keterangan
            );

            ModelNotifikasi::create([
                'idpengadu' => $pengaduan->idpengadu,
                'idpengaduan' => $pengaduan->idpengaduan,
                'judul' => 'Pembaruan status pengaduan',

                'pesan' => $statusBaru === 'ditolak'
                    ? 'Pengaduan Anda ditolak. Catatan: '
                    . $validated['catatanpenolakan']
                    : 'Pengaduan Anda telah diverifikasi dan sedang diproses.',

                'dibaca' => false,
            ]);

            $this->catatAktivitas(
                'verifikasi_pengaduan',
                'Petugas mengubah status pengaduan '
                    . $pengaduan->nomor_tiket
                    . ' menjadi ' . $statusBaru
            );
        });

        return back()->with(
            'success',
            'Status pengaduan berhasil diperbarui.'
        );
    }
}
