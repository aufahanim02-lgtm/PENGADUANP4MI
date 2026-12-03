<?php

namespace App\Http\Controllers\PMI;

use App\Http\Controllers\Controller;
use App\Models\ModelPmi;
use App\Models\ModelNegara;
use App\Models\ModelPerusahaan;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class ControllerPmiPengadu extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | VALIDASI AKUN DAN QUERY PMI MILIK PENGADU
    |--------------------------------------------------------------------------
    */

    private function queryPmi()
    {
        abort_unless(
            auth('pengadu')->check()
                && auth('pengadu')->user()->aktif,
            403,
            'Anda tidak memiliki akses.'
        );

        return ModelPmi::where(
            'idpengadu',
            auth('pengadu')->id()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DATA NEGARA DAN PERUSAHAAN UNTUK FORM
    |--------------------------------------------------------------------------
    */

    private function dataForm()
    {
        $negara = ModelNegara::where('aktif', true)
            ->orderBy('namnegara')
            ->get();

        $perusahaan = ModelPerusahaan::where('aktif', true)
            ->orderBy('namaperusahaan')
            ->get();

        return compact('negara', 'perusahaan');
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI DATA PMI
    |--------------------------------------------------------------------------
    */

    private function aturanValidasi(): array
    {
        return [
            'idnegara' => [
                'required',
                'integer',
                'exists:negara,idnegara',
            ],

            'idperusahaan' => [
                'nullable',
                'integer',
                'exists:perusahaan,idperusahaan',
            ],

            'nama' => [
                'required',
                'string',
                'max:100',
            ],

            'nik' => [
                'nullable',
                'string',
                'max:16',
            ],

            'jeniskelamin' => [
                'nullable',
                'string',
                'max:20',
            ],

            'tanggallahir' => [
                'nullable',
                'date',
                'before:today',
            ],

            'nohp' => [
                'nullable',
                'string',
                'max:20',
            ],

            'alamat' => [
                'nullable',
                'string',
            ],

            'alamatkerja' => [
                'nullable',
                'string',
            ],

            'statuspmi' => [
                'required',
                'string',
                'max:50',
                'in:aktif,nonaktif',
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI KESESUAIAN NEGARA DAN PERUSAHAAN
    |--------------------------------------------------------------------------
    */

    private function validasiPerusahaan(array $validated)
    {
        if (empty($validated['idperusahaan'])) {
            return;
        }

        $sesuaiNegara = ModelPerusahaan::where(
            'idperusahaan',
            $validated['idperusahaan']
        )
            ->where('idnegara', $validated['idnegara'])
            ->where('aktif', true)
            ->exists();

        if (!$sesuaiNegara) {
            abort(
                response()->json([
                    'message' => 'Perusahaan tidak sesuai dengan negara yang dipilih atau perusahaan sudah tidak aktif.',
                    'errors' => [
                        'idperusahaan' => [
                            'Silakan pilih perusahaan yang sesuai dengan negara.',
                        ],
                    ],
                ], 422)
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX DATA PMI
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = $this->queryPmi()
            ->with(['negara', 'perusahaan']);

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('nik', 'like', "%{$cari}%")
                    ->orWhere('nohp', 'like', "%{$cari}%")

                    ->orWhereHas('negara', function ($negara) use ($cari) {
                        $negara->where(
                            'namnegara',
                            'like',
                            "%{$cari}%"
                        );
                    })

                    ->orWhereHas('perusahaan', function ($perusahaan) use ($cari) {
                        $perusahaan->where(
                            'namaperusahaan',
                            'like',
                            "%{$cari}%"
                        );
                    });
            });
        }

        $data = $query
            ->orderByDesc('created_at')
            ->orderByDesc('idpmi')
            ->paginate(10)
            ->withQueryString();

        $jumlahPmi = $this->queryPmi()->count();

        $jumlahAktif = $this->queryPmi()
            ->where('statuspmi', 'aktif')
            ->count();

        $jumlahNonaktif = $this->queryPmi()
            ->where('statuspmi', 'nonaktif')
            ->count();

        return view('pengadu.pmi.index', compact(
            'data',
            'jumlahPmi',
            'jumlahAktif',
            'jumlahNonaktif'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE DATA PMI
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $form = $this->dataForm();

        return view('pengadu.pmi.create', $form);
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN DATA PMI
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->aturanValidasi()
        );

        $this->validasiPerusahaan($validated);

        $validated['idpengadu'] = auth('pengadu')->id();

        ModelPmi::create($validated);

        return redirect()
            ->route('pengadu.pmi.index')
            ->with('success', 'Data PMI berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW TIDAK DIGUNAKAN
    |--------------------------------------------------------------------------
    */

    public function show(string $id)
    {
        abort(404);
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT DATA PMI
    |--------------------------------------------------------------------------
    */

    public function edit(string $id)
    {
        $pmi = $this->queryPmi()
            ->with(['negara', 'perusahaan'])
            ->findOrFail($id);

        $form = $this->dataForm();

        return view('pengadu.pmi.edit', array_merge(
            ['pmi' => $pmi],
            $form
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE DATA PMI
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, string $id)
    {
        $pmi = $this->queryPmi()->findOrFail($id);

        $validated = $request->validate(
            $this->aturanValidasi()
        );

        $this->validasiPerusahaan($validated);

        $pmi->update($validated);

        return redirect()
            ->route('pengadu.pmi.index')
            ->with('success', 'Data PMI berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS DATA PMI
    |--------------------------------------------------------------------------
    */

    public function destroy(string $id)
    {
        $pmi = $this->queryPmi()->findOrFail($id);

        try {
            $pmi->delete();
        } catch (QueryException $e) {
            return back()->with(
                'error',
                'Data PMI tidak dapat dihapus karena sudah digunakan pada pengaduan.'
            );
        }

        return redirect()
            ->route('pengadu.pmi.index')
            ->with('success', 'Data PMI berhasil dihapus.');
    }
}
