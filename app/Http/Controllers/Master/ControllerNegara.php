<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\ModelNegara;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class ControllerNegara extends Controller
{
    /**
     * Menampilkan seluruh data negara.
     */


    public function index(Request $request)
    {
        $query = ModelNegara::withCount([
            'pmi',
            'perusahaan',
        ]);

        if ($request->filled('cari')) {
            $cari = trim($request->cari);

            $query->where(function ($q) use ($cari) {
                $q->where('namnegara', 'like', "%{$cari}%")
                    ->orWhere('kodeiso2', 'like', "%{$cari}%");
            });
        }

        $negara = $query
            ->orderBy('namnegara')
            ->paginate(10)
            ->withQueryString();

        $data = $negara;

        $jumlahNegara = ModelNegara::count();
        $jumlahAktif = ModelNegara::where('aktif', true)->count();
        $jumlahNonaktif = ModelNegara::where('aktif', false)->count();

        return view('admin.negara.index', compact(
            'negara',
            'data',
            'jumlahNegara',
            'jumlahAktif',
            'jumlahNonaktif'
        ));
    }


    /**
     * Form tambah negara.
     */
    public function create()
    {
        return view('admin.negara.create');
    }

    /**
     * Menyimpan negara baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'namnegara' => [
                'required',
                'string',
                'max:100',
                'unique:negara,namnegara',
            ],
            'kodeiso2' => [
                'nullable',
                'string',
                'size:2',
                'alpha',
                'unique:negara,kodeiso2',
            ],
            'aktif' => [
                'required',
                'boolean',
            ],
        ], [
            'namnegara.required' => 'Nama negara wajib diisi.',
            'namnegara.unique' => 'Nama negara sudah terdaftar.',
            'kodeiso2.size' => 'Kode ISO harus terdiri dari 2 huruf.',
            'kodeiso2.alpha' => 'Kode ISO hanya boleh berisi huruf.',
            'kodeiso2.unique' => 'Kode ISO sudah digunakan.',
            'aktif.required' => 'Status negara wajib dipilih.',
        ]);

        $validated['kodeiso2'] = isset($validated['kodeiso2'])
            ? strtoupper($validated['kodeiso2'])
            : null;

        ModelNegara::create($validated);

        return redirect()
            ->route('admin.negara.index')
            ->with('success', 'Data negara berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail negara.
     */
    public function show(string $id)
    {
        $negara = ModelNegara::with([
            'pmi',
            'perusahaan',
        ])->findOrFail($id);

        return view('admin.negara.show', compact('negara'));
    }

    /**
     * Form edit negara.
     */
    public function edit(string $id)
    {
        $negara = ModelNegara::findOrFail($id);

        return view('admin.negara.edit', compact('negara'));
    }

    /**
     * Memperbarui data negara.
     */
    public function update(Request $request, string $id)
    {
        $negara = ModelNegara::findOrFail($id);

        $validated = $request->validate([
            'namnegara' => [
                'required',
                'string',
                'max:100',
                Rule::unique('negara', 'namnegara')
                    ->ignore($negara->idnegara, 'idnegara'),
            ],
            'kodeiso2' => [
                'nullable',
                'string',
                'size:2',
                'alpha',
                Rule::unique('negara', 'kodeiso2')
                    ->ignore($negara->idnegara, 'idnegara'),
            ],
            'aktif' => [
                'required',
                'boolean',
            ],
        ], [
            'namnegara.required' => 'Nama negara wajib diisi.',
            'namnegara.unique' => 'Nama negara sudah digunakan.',
            'kodeiso2.size' => 'Kode ISO harus terdiri dari 2 huruf.',
            'kodeiso2.alpha' => 'Kode ISO hanya boleh berisi huruf.',
            'kodeiso2.unique' => 'Kode ISO sudah digunakan.',
        ]);

        $validated['kodeiso2'] = isset($validated['kodeiso2'])
            ? strtoupper($validated['kodeiso2'])
            : null;

        $negara->update($validated);

        return redirect()
            ->route('admin.negara.index')
            ->with('success', 'Data negara berhasil diperbarui.');
    }

    /**
     * Menghapus negara.
     */
    public function destroy(string $id)
    {
        $negara = ModelNegara::findOrFail($id);

        if (
            $negara->pmi()->exists() ||
            $negara->perusahaan()->exists()
        ) {
            return redirect()
                ->route('admin.negara.index')
                ->with(
                    'error',
                    'Negara tidak dapat dihapus karena masih digunakan oleh data PMI atau perusahaan.'
                );
        }

        try {
            $negara->delete();

            return redirect()
                ->route('admin.negara.index')
                ->with('success', 'Data negara berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.negara.index')
                ->with('error', 'Data negara gagal dihapus karena masih memiliki data terkait.');
        }
    }
}
