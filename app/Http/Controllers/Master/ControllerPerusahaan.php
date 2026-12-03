<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\ModelPerusahaan;
use App\Models\ModelNegara;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class ControllerPerusahaan extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX PERUSAHAAN
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = ModelPerusahaan::with('negara')
            ->withCount('pmi');

        // Pencarian perusahaan, nomor HP, email, dan negara
        if ($request->filled('cari')) {
            $cari = trim($request->cari);

            $query->where(function ($q) use ($cari) {
                $q->where('namaperusahaan', 'like', "%{$cari}%")
                    ->orWhere('nohp', 'like', "%{$cari}%")
                    ->orWhere('email', 'like', "%{$cari}%")
                    ->orWhereHas('negara', function ($negara) use ($cari) {
                        $negara->where('namnegara', 'like', "%{$cari}%");
                    });
            });
        }

        $perusahaan = $query
            ->orderBy('namaperusahaan')
            ->paginate(10)
            ->withQueryString();

        // Alias untuk kompatibilitas jika Blade menggunakan $data
        $data = $perusahaan;

        // Statistik seluruh perusahaan
        $jumlahPerusahaan = ModelPerusahaan::count();

        $jumlahAktif = ModelPerusahaan::where('aktif', true)
            ->count();

        $jumlahNonaktif = ModelPerusahaan::where('aktif', false)
            ->count();

        return view('admin.perusahaan.index', compact(
            'perusahaan',
            'data',
            'jumlahPerusahaan',
            'jumlahAktif',
            'jumlahNonaktif'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH PERUSAHAAN
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        // Hanya negara aktif yang dapat dipilih
        $negara = ModelNegara::where('aktif', true)
            ->orderBy('namnegara')
            ->get();

        return view('admin.perusahaan.create', compact('negara'));
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN PERUSAHAAN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'idnegara' => [
                'required',
                'integer',
                'exists:negara,idnegara',
            ],

            'namaperusahaan' => [
                'required',
                'string',
                'max:150',
            ],

            'alamat' => [
                'nullable',
                'string',
            ],

            'nohp' => [
                'nullable',
                'string',
                'max:30',
            ],

            'email' => [
                'nullable',
                'email',
                'max:150',
            ],

            'aktif' => [
                'required',
                'boolean',
            ],
        ], [
            'idnegara.required' => 'Negara wajib dipilih.',
            'idnegara.exists' => 'Negara yang dipilih tidak ditemukan.',
            'namaperusahaan.required' => 'Nama perusahaan wajib diisi.',
            'namaperusahaan.max' => 'Nama perusahaan maksimal 150 karakter.',
            'nohp.max' => 'Nomor HP maksimal 30 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 150 karakter.',
            'aktif.required' => 'Status perusahaan wajib dipilih.',
        ]);

        // Pastikan negara yang dipilih masih aktif
        $negaraAktif = ModelNegara::where('idnegara', $validated['idnegara'])
            ->where('aktif', true)
            ->exists();

        if (!$negaraAktif) {
            return back()
                ->withInput()
                ->withErrors([
                    'idnegara' => 'Negara yang dipilih sedang tidak aktif.',
                ]);
        }

        // Cegah nama perusahaan duplikat pada negara yang sama
        $sudahAda = ModelPerusahaan::where(
            'idnegara',
            $validated['idnegara']
        )
            ->whereRaw(
                'LOWER(namaperusahaan) = ?',
                [mb_strtolower(trim($validated['namaperusahaan']))]
            )
            ->exists();

        if ($sudahAda) {
            return back()
                ->withInput()
                ->withErrors([
                    'namaperusahaan' => 'Perusahaan tersebut sudah terdaftar pada negara yang dipilih.',
                ]);
        }

        // Rapikan nama perusahaan
        $validated['namaperusahaan'] = trim($validated['namaperusahaan']);

        ModelPerusahaan::create($validated);

        return redirect()
            ->route('admin.perusahaan.index')
            ->with('success', 'Data perusahaan berhasil ditambahkan.');
    }


    /*
    |--------------------------------------------------------------------------
    | DETAIL PERUSAHAAN
    |--------------------------------------------------------------------------
    */

    public function show(string $id)
    {
        $perusahaan = ModelPerusahaan::with([
            'negara',
            'pmi',
        ])->findOrFail($id);

        return view('admin.perusahaan.show', compact('perusahaan'));
    }


    /*
    |--------------------------------------------------------------------------
    | FORM EDIT PERUSAHAAN
    |--------------------------------------------------------------------------
    */

    public function edit(string $id)
    {
        $perusahaan = ModelPerusahaan::findOrFail($id);

        // Tampilkan negara aktif dan negara lama perusahaan
        $negara = ModelNegara::where(function ($query) use ($perusahaan) {
            $query->where('aktif', true)
                ->orWhere('idnegara', $perusahaan->idnegara);
        })
            ->orderBy('namnegara')
            ->get();

        return view('admin.perusahaan.edit', compact(
            'perusahaan',
            'negara'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE PERUSAHAAN
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, string $id)
    {
        $perusahaan = ModelPerusahaan::findOrFail($id);

        $validated = $request->validate([
            'idnegara' => [
                'required',
                'integer',
                'exists:negara,idnegara',
            ],

            'namaperusahaan' => [
                'required',
                'string',
                'max:150',
            ],

            'alamat' => [
                'nullable',
                'string',
            ],

            'nohp' => [
                'nullable',
                'string',
                'max:30',
            ],

            'email' => [
                'nullable',
                'email',
                'max:150',
            ],

            'aktif' => [
                'required',
                'boolean',
            ],
        ], [
            'idnegara.required' => 'Negara wajib dipilih.',
            'idnegara.exists' => 'Negara yang dipilih tidak ditemukan.',
            'namaperusahaan.required' => 'Nama perusahaan wajib diisi.',
            'namaperusahaan.max' => 'Nama perusahaan maksimal 150 karakter.',
            'nohp.max' => 'Nomor HP maksimal 30 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 150 karakter.',
            'aktif.required' => 'Status perusahaan wajib dipilih.',
        ]);

        // Periksa status negara yang dipilih
        $negaraAktif = ModelNegara::where('idnegara', $validated['idnegara'])
            ->where('aktif', true)
            ->exists();

        // Negara nonaktif boleh dipertahankan jika merupakan negara lama
        $negaraLama = (int) $validated['idnegara'] === (int) $perusahaan->idnegara;

        if (!$negaraAktif && !$negaraLama) {
            return back()
                ->withInput()
                ->withErrors([
                    'idnegara' => 'Negara yang dipilih sedang tidak aktif.',
                ]);
        }

        $validated['namaperusahaan'] = trim($validated['namaperusahaan']);

        // Cegah nama perusahaan duplikat pada negara yang sama
        $sudahAda = ModelPerusahaan::where(
            'idnegara',
            $validated['idnegara']
        )
            ->whereRaw(
                'LOWER(namaperusahaan) = ?',
                [mb_strtolower($validated['namaperusahaan'])]
            )
            ->where('idperusahaan', '!=', $perusahaan->idperusahaan)
            ->exists();

        if ($sudahAda) {
            return back()
                ->withInput()
                ->withErrors([
                    'namaperusahaan' => 'Perusahaan tersebut sudah terdaftar pada negara yang dipilih.',
                ]);
        }

        $perusahaan->update($validated);

        return redirect()
            ->route('admin.perusahaan.index')
            ->with('success', 'Data perusahaan berhasil diperbarui.');
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS PERUSAHAAN
    |--------------------------------------------------------------------------
    */

    public function destroy(string $id)
    {
        $perusahaan = ModelPerusahaan::findOrFail($id);

        // Perusahaan tidak boleh dihapus jika masih digunakan oleh PMI
        if ($perusahaan->pmi()->exists()) {
            return redirect()
                ->route('admin.perusahaan.index')
                ->with(
                    'error',
                    'Perusahaan tidak dapat dihapus karena masih digunakan oleh data PMI.'
                );
        }

        try {
            $perusahaan->delete();

            return redirect()
                ->route('admin.perusahaan.index')
                ->with('success', 'Data perusahaan berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.perusahaan.index')
                ->with(
                    'error',
                    'Data perusahaan gagal dihapus karena masih memiliki data terkait.'
                );
        }
    }
}
