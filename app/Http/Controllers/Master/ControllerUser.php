<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\ModelUser;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ControllerUser extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX USER
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = ModelUser::query();

        // Pencarian nama dan username
        if ($request->filled('cari')) {
            $cari = trim($request->cari);

            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('username', 'like', "%{$cari}%");
            });
        }

        // Filter role
        if (in_array($request->role, ['admin', 'petugas'], true)) {
            $query->where('role', $request->role);
        }

        // Filter status akun
        if (in_array($request->aktif, ['0', '1'], true)) {
            $query->where('aktif', (int) $request->aktif);
        }

        // Data pengguna
        $data = $query
            ->orderByDesc('created_at')
            ->orderByDesc('iduser')
            ->paginate(10)
            ->withQueryString();

        // Statistik seluruh pengguna
        $totalUser = ModelUser::count();

        $totalAdmin = ModelUser::where('role', 'admin')->count();

        $totalPetugas = ModelUser::where('role', 'petugas')->count();

        $totalAktif = ModelUser::where('aktif', true)->count();

        $totalNonaktif = ModelUser::where('aktif', false)->count();

        return view('admin.user.index', compact(
            'data',
            'totalUser',
            'totalAdmin',
            'totalPetugas',
            'totalAktif',
            'totalNonaktif'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE USER
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('admin.user.create');
    }

    /*
    |--------------------------------------------------------------------------
    | STORE USER
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
            ],

            'username' => [
                'required',
                'string',
                'max:50',
                'unique:user,username',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'role' => [
                'required',
                Rule::in(['admin', 'petugas']),
            ],

            'aktif' => [
                'required',
                'boolean',
            ],
        ]);

        ModelUser::create([
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'aktif' => (bool) $validated['aktif'],
        ]);

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW USER
    |--------------------------------------------------------------------------
    */

    public function show(string $id)
    {
        $user = ModelUser::findOrFail($id);

        return view('admin.user.show', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT USER
    |--------------------------------------------------------------------------
    */

    public function edit(string $id)
    {
        $user = ModelUser::findOrFail($id);

        return view('admin.user.edit', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE USER
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, string $id)
    {
        $user = ModelUser::findOrFail($id);

        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
            ],

            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('user', 'username')
                    ->ignore($user->iduser, 'iduser'),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],

            'role' => [
                'required',
                Rule::in(['admin', 'petugas']),
            ],

            'aktif' => [
                'required',
                'boolean',
            ],
        ]);

        // Jangan mengganti password jika kolom kosong
        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        // Perlindungan akun yang sedang digunakan
        if ((int) auth('user')->id() === (int) $user->iduser) {
            $validated['role'] = $user->role;
            $validated['aktif'] = true;
        } else {
            $validated['aktif'] = (bool) $validated['aktif'];
        }

        $user->update($validated);

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | NONAKTIFKAN USER
    |--------------------------------------------------------------------------
    */

    public function destroy(string $id)
    {
        $user = ModelUser::findOrFail($id);

        // Tidak boleh menonaktifkan akun sendiri
        if ((int) auth('user')->id() === (int) $user->iduser) {
            return redirect()
                ->route('admin.user.index')
                ->with('error', 'Akun yang sedang digunakan tidak dapat dinonaktifkan.');
        }

        // Cegah proses berulang jika akun sudah nonaktif
        if (!$user->aktif) {
            return redirect()
                ->route('admin.user.index')
                ->with('error', 'Akun pengguna tersebut sudah nonaktif.');
        }

        // Nonaktifkan akun tanpa menghapus riwayat
        $user->update([
            'aktif' => false,
        ]);

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'Akun pengguna berhasil dinonaktifkan.');
    }
}
