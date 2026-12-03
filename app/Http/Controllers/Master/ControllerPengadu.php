<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\ModelPengadu;
use App\Models\ModelWilayah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class ControllerPengadu extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX DATA PENGADU
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = ModelPengadu::with('wilayah')
            ->withCount(['pmi', 'pengaduan']);

        // Pencarian nama, NIK, dan username
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        }

        // Filter status akun
        if (in_array($request->aktif, ['0', '1'], true)) {
            $query->where('aktif', (int) $request->aktif);
        }

        $data = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Statistik seluruh data pengadu
        $totalPengadu = ModelPengadu::count();

        $pengaduAktif = ModelPengadu::where('aktif', true)->count();

        $pengaduNonaktif = ModelPengadu::where('aktif', false)->count();

        return view('admin.pengadu.index', compact(
            'data',
            'totalPengadu',
            'pengaduAktif',
            'pengaduNonaktif'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAH PENGADU
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $wilayah = ModelWilayah::orderBy('provinsi')
            ->orderBy('kabupaten')
            ->orderBy('kecamatan')
            ->get();

        return view('admin.pengadu.create', compact('wilayah'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nik' => ['required', 'string', 'max:30', 'unique:pengadu,nik'],
            'nohp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:1000'],
            'idwilayah' => ['nullable', 'exists:wilayah,idwilayah'],
            'username' => ['required', 'string', 'max:50', 'unique:pengadu,username'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        $validated['aktif'] = $request->boolean('aktif');

        ModelPengadu::create($validated);

        return redirect()
            ->route('admin.pengadu.index')
            ->with('success', 'Data Pengadu berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL PENGADU
    |--------------------------------------------------------------------------
    */

    public function show(string $id)
    {
        $pengadu = ModelPengadu::with([
            'wilayah',
            'pmi',
            'pengaduan'
        ])->withCount([
            'pmi',
            'pengaduan'
        ])->findOrFail($id);

        return view('admin.pengadu.show', compact('pengadu'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT PENGADU
    |--------------------------------------------------------------------------
    */

    public function edit(string $id)
    {
        $pengadu = ModelPengadu::findOrFail($id);

        $wilayah = ModelWilayah::orderBy('provinsi')
            ->orderBy('kabupaten')
            ->orderBy('kecamatan')
            ->get();

        return view('admin.pengadu.edit', compact(
            'pengadu',
            'wilayah'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PENGADU
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, string $id)
    {
        $pengadu = ModelPengadu::findOrFail($id);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],

            'nik' => [
                'required',
                'string',
                'max:30',
                Rule::unique('pengadu', 'nik')
                    ->ignore($pengadu->idpengadu, 'idpengadu'),
            ],

            'nohp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:1000'],
            'idwilayah' => ['nullable', 'exists:wilayah,idwilayah'],

            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pengadu', 'username')
                    ->ignore($pengadu->idpengadu, 'idpengadu'),
            ],

            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $validated['aktif'] = $request->boolean('aktif');

        $pengadu->update($validated);

        return redirect()
            ->route('admin.pengadu.index')
            ->with('success', 'Data Pengadu berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS PENGADU
    |--------------------------------------------------------------------------
    */

    public function destroy(string $id)
    {
        $pengadu = ModelPengadu::findOrFail($id);

        try {
            $pengadu->delete();
        } catch (QueryException $e) {
            return back()->with(
                'error',
                'Data Pengadu tidak dapat dihapus karena masih memiliki data PMI, pengaduan, atau data terkait lainnya.'
            );
        }

        return redirect()
            ->route('admin.pengadu.index')
            ->with('success', 'Data Pengadu berhasil dihapus.');
    }
}
