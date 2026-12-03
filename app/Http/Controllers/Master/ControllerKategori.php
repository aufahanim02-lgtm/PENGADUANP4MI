<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\ModelKategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class ControllerKategori extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX DATA KATEGORI
    |--------------------------------------------------------------------------
    */


    public function index(Request $request)
    {
        $query = ModelKategori::withCount('pengaduan');

        // Pencarian kategori
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('namakategori', 'like', "%{$cari}%")
                    ->orWhere('keterangan', 'like', "%{$cari}%");
            });
        }

        // Filter status
        if ($request->filled('aktif') && in_array($request->aktif, ['0', '1'])) {
            $query->where('aktif', $request->aktif);
        }

        // Data kategori
        $data = $query->orderBy('namakategori')
            ->paginate(10)
            ->withQueryString();

        // Statistik keseluruhan, tidak terpengaruh filter pencarian
        $totalKategori = ModelKategori::count();

        $kategoriAktif = ModelKategori::where('aktif', true)->count();

        $kategoriNonaktif = ModelKategori::where('aktif', false)->count();

        return view('admin.kategori.index', compact(
            'data',
            'totalKategori',
            'kategoriAktif',
            'kategoriNonaktif'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH KATEGORI
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('admin.kategori.create');
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN KATEGORI
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'namakategori' => [
                'required',
                'string',
                'max:100',
                'unique:kategori,namakategori',
            ],
            'keterangan' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'aktif' => [
                'nullable',
                'boolean',
            ],
        ]);

        $validated['aktif'] = $request->boolean('aktif');

        ModelKategori::create($validated);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL KATEGORI
    |--------------------------------------------------------------------------
    */

    public function show(string $id)
    {
        $kategori = ModelKategori::with([
            'pengaduan.pengadu',
            'pengaduan.pmi',
        ])
            ->withCount('pengaduan')
            ->findOrFail($id);

        return view('admin.kategori.show', compact('kategori'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT KATEGORI
    |--------------------------------------------------------------------------
    */

    public function edit(string $id)
    {
        $kategori = ModelKategori::findOrFail($id);

        return view('admin.kategori.edit', compact('kategori'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE KATEGORI
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, string $id)
    {
        $kategori = ModelKategori::findOrFail($id);

        $validated = $request->validate([
            'namakategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategori', 'namakategori')
                    ->ignore($kategori->idkategori, 'idkategori'),
            ],
            'keterangan' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'aktif' => [
                'nullable',
                'boolean',
            ],
        ]);

        $validated['aktif'] = $request->boolean('aktif');

        $kategori->update($validated);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS KATEGORI
    |--------------------------------------------------------------------------
    */

    public function destroy(string $id)
    {
        $kategori = ModelKategori::findOrFail($id);

        try {
            $kategori->delete();
        } catch (QueryException $e) {
            return back()->with(
                'error',
                'Kategori tidak dapat dihapus karena sudah digunakan pada data pengaduan.'
            );
        }

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
