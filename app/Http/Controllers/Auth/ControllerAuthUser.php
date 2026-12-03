<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ControllerAuthUser extends Controller
{
    public function edit()
    {
        $pengadu = auth('pengadu')->user();

        abort_unless($pengadu, 403);

        return view('pengadu.profil.edit', compact('pengadu'));
    }

    public function update(Request $request)
    {
        $pengadu = auth('pengadu')->user();

        abort_unless($pengadu, 403);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nik' => [
                'required',
                'string',
                'max:30',
                Rule::unique('pengadu', 'nik')->ignore($pengadu->idpengadu, 'idpengadu'),
            ],
            'nohp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:1000'],
            'idwilayah' => ['nullable', 'exists:wilayah,idwilayah'],
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pengadu', 'username')->ignore($pengadu->idpengadu, 'idpengadu'),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        unset($validated['password_confirmation']);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $pengadu->update($validated);

        return redirect()
            ->route('pengadu.profil.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
