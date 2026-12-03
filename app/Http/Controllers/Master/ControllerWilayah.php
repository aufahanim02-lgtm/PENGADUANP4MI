<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\ModelWilayah;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class ControllerWilayah extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX WILAYAH
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = ModelWilayah::query();

        // Pencarian wilayah
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('provinsi', 'like', "%{$cari}%")
                    ->orWhere('kabupaten', 'like', "%{$cari}%")
                    ->orWhere('kecamatan', 'like', "%{$cari}%");
            });
        }

        // Data wilayah
        $data = $query
            ->orderBy('provinsi')
            ->orderBy('kabupaten')
            ->orderBy('kecamatan')
            ->paginate(10)
            ->withQueryString();

        // Statistik seluruh wilayah
        $totalWilayah = ModelWilayah::count();

        return view('admin.wilayah.index', compact(
            'data',
            'totalWilayah'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('admin.wilayah.create');
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN WILAYAH
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'provinsi' => ['required', 'string', 'max:100'],
            'kabupaten' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
        ]);

        // Cek kombinasi wilayah
        $sudahAda = ModelWilayah::where(
            'provinsi',
            $validated['provinsi']
        )
            ->where('kabupaten', $validated['kabupaten'])
            ->where('kecamatan', $validated['kecamatan'])
            ->exists();

        if ($sudahAda) {
            return back()
                ->withErrors([
                    'kecamatan' => 'Kombinasi provinsi, kabupaten, dan kecamatan sudah terdaftar.',
                ])
                ->withInput();
        }

        ModelWilayah::create($validated);

        return redirect()
            ->route('admin.wilayah.index')
            ->with('success', 'Data wilayah berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL WILAYAH
    |--------------------------------------------------------------------------
    */

    public function show(string $id)
    {
        $wilayah = ModelWilayah::withCount([
            'pengadu',
            'pengaduan',
        ])->findOrFail($id);

        return view('admin.wilayah.show', compact('wilayah'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(string $id)
    {
        $wilayah = ModelWilayah::findOrFail($id);

        return view('admin.wilayah.edit', compact('wilayah'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE WILAYAH
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, string $id)
    {
        $wilayah = ModelWilayah::findOrFail($id);

        $validated = $request->validate([
            'provinsi' => ['required', 'string', 'max:100'],
            'kabupaten' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
        ]);

        $sudahAda = ModelWilayah::where(
            'provinsi',
            $validated['provinsi']
        )
            ->where('kabupaten', $validated['kabupaten'])
            ->where('kecamatan', $validated['kecamatan'])
            ->where('idwilayah', '!=', $wilayah->idwilayah)
            ->exists();

        if ($sudahAda) {
            return back()
                ->withErrors([
                    'kecamatan' => 'Kombinasi provinsi, kabupaten, dan kecamatan sudah terdaftar.',
                ])
                ->withInput();
        }

        $wilayah->update($validated);

        return redirect()
            ->route('admin.wilayah.index')
            ->with('success', 'Data wilayah berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS WILAYAH
    |--------------------------------------------------------------------------
    */

    public function destroy(string $id)
    {
        $wilayah = ModelWilayah::findOrFail($id);

        try {
            $wilayah->delete();
        } catch (QueryException $e) {
            return back()->with(
                'error',
                'Wilayah tidak dapat dihapus karena masih digunakan oleh data Pengadu atau Pengaduan.'
            );
        }

        return redirect()
            ->route('admin.wilayah.index')
            ->with('success', 'Data wilayah berhasil dihapus.');
    }
}
