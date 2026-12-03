<?php

namespace App\Http\Controllers\PMI;

use App\Http\Controllers\Controller;
use App\Models\ModelPmi;
use App\Models\ModelPengadu;
use App\Models\ModelNegara;
use App\Models\ModelPerusahaan;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class ControllerPmi extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX DATA PMI
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = ModelPmi::with([
            'pengadu',
            'negara',
            'perusahaan',
        ]);

        // Pencarian data PMI
        if ($request->filled('cari')) {
            $cari = trim($request->cari);

            $query->where(function ($q) use ($cari) {

                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('nik', 'like', "%{$cari}%")
                    ->orWhere('nohp', 'like', "%{$cari}%")

                    ->orWhereHas('pengadu', function ($sub) use ($cari) {
                        $sub->where('nama', 'like', "%{$cari}%");
                    })

                    ->orWhereHas('negara', function ($sub) use ($cari) {
                        $sub->where('namnegara', 'like', "%{$cari}%");
                    })

                    ->orWhereHas('perusahaan', function ($sub) use ($cari) {
                        $sub->where('namaperusahaan', 'like', "%{$cari}%");
                    });
            });
        }

        // Data PMI dengan pagination
        $data = $query
            ->orderByDesc('idpmi')
            ->paginate(10)
            ->withQueryString();

        // Statistik PMI
        $totalPmi = ModelPmi::count();

        $totalLakiLaki = ModelPmi::where(
            'jeniskelamin',
            'Laki-laki'
        )->count();

        $totalPerempuan = ModelPmi::where(
            'jeniskelamin',
            'Perempuan'
        )->count();

        // Statistik tambahan
        $jumlahAktif = ModelPmi::where(
            'statuspmi',
            'aktif'
        )->count();

        $jumlahNonaktif = ModelPmi::where(
            'statuspmi',
            'nonaktif'
        )->count();

        // Alias untuk kompatibilitas dengan Blade sebelumnya
        $pmi = $data;
        $jumlahPmi = $totalPmi;

        return view('admin.pmi.index', compact(
            'data',
            'pmi',
            'totalPmi',
            'jumlahPmi',
            'totalLakiLaki',
            'totalPerempuan',
            'jumlahAktif',
            'jumlahNonaktif'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH PMI
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $pengadu = ModelPengadu::where('aktif', true)
            ->orderBy('nama')
            ->get();

        $negara = ModelNegara::where('aktif', true)
            ->orderBy('namnegara')
            ->get();

        $perusahaan = ModelPerusahaan::where('aktif', true)
            ->orderBy('namaperusahaan')
            ->get();

        return view('admin.pmi.create', compact(
            'pengadu',
            'negara',
            'perusahaan'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN DATA PMI
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'idpengadu' => [
                'required',
                'integer',
                'exists:pengadu,idpengadu',
            ],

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
                'in:Laki-laki,Perempuan',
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
        ]);

        // Periksa kesesuaian perusahaan dengan negara
        if (!empty($validated['idperusahaan'])) {

            $sesuaiNegara = ModelPerusahaan::where(
                'idperusahaan',
                $validated['idperusahaan']
            )
                ->where('idnegara', $validated['idnegara'])
                ->exists();

            if (!$sesuaiNegara) {
                return back()
                    ->withErrors([
                        'idperusahaan' => 'Perusahaan tidak sesuai dengan negara yang dipilih.',
                    ])
                    ->withInput();
            }
        }

        ModelPmi::create($validated);

        return redirect()
            ->route('admin.pmi.index')
            ->with('success', 'Data PMI berhasil ditambahkan.');
    }


    /*
    |--------------------------------------------------------------------------
    | DETAIL DATA PMI
    |--------------------------------------------------------------------------
    */

    public function show(string $id)
    {
        $pmi = ModelPmi::with([
            'pengadu',
            'negara',
            'perusahaan',
            'pengaduan',
        ])->findOrFail($id);

        return view('admin.pmi.show', compact('pmi'));
    }


    /*
    |--------------------------------------------------------------------------
    | FORM EDIT PMI
    |--------------------------------------------------------------------------
    */

    public function edit(string $id)
    {
        $pmi = ModelPmi::findOrFail($id);

        // Pengadu aktif dan pengadu yang sedang digunakan
        $pengadu = ModelPengadu::where('aktif', true)
            ->orWhere('idpengadu', $pmi->idpengadu)
            ->orderBy('nama')
            ->get();

        // Negara aktif dan negara yang sedang digunakan
        $negara = ModelNegara::where('aktif', true)
            ->orWhere('idnegara', $pmi->idnegara)
            ->orderBy('namnegara')
            ->get();

        // Perusahaan aktif dan perusahaan yang sedang digunakan
        $perusahaan = ModelPerusahaan::where('aktif', true)
            ->orWhere('idperusahaan', $pmi->idperusahaan)
            ->orderBy('namaperusahaan')
            ->get();

        return view('admin.pmi.edit', compact(
            'pmi',
            'pengadu',
            'negara',
            'perusahaan'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE DATA PMI
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, string $id)
    {
        $pmi = ModelPmi::findOrFail($id);

        $validated = $request->validate([
            'idpengadu' => [
                'required',
                'integer',
                'exists:pengadu,idpengadu',
            ],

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
                'in:Laki-laki,Perempuan',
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
        ]);

        // Periksa kesesuaian perusahaan dengan negara
        if (!empty($validated['idperusahaan'])) {

            $sesuaiNegara = ModelPerusahaan::where(
                'idperusahaan',
                $validated['idperusahaan']
            )
                ->where('idnegara', $validated['idnegara'])
                ->exists();

            if (!$sesuaiNegara) {
                return back()
                    ->withErrors([
                        'idperusahaan' => 'Perusahaan tidak sesuai dengan negara yang dipilih.',
                    ])
                    ->withInput();
            }
        }

        $pmi->update($validated);

        return redirect()
            ->route('admin.pmi.index')
            ->with('success', 'Data PMI berhasil diperbarui.');
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS DATA PMI
    |--------------------------------------------------------------------------
    */

    public function destroy(string $id)
    {
        $pmi = ModelPmi::findOrFail($id);

        try {

            // Hapus data PMI
            $pmi->delete();
        } catch (QueryException $e) {

            return back()->with(
                'error',
                'Data PMI tidak dapat dihapus karena masih digunakan pada data pengaduan.'
            );
        }

        return redirect()
            ->route('admin.pmi.index')
            ->with('success', 'Data PMI berhasil dihapus.');
    }
}
