<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DokterController extends Controller
{
    public function index(): View
    {
        $dokters = Dokter::latest()->paginate(10);
        return view('admin.dokter.index', compact('dokters'));
    }

    public function create(): View
    {
        return view('admin.dokter.create');
    }

    public function store(Request $request)
    {
        // Pastikan hanya Super Admin yang bisa mengeksekusi
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Hanya Super Admin yang dapat menambah data dokter baru.');
        }

        $validated = $request->validate([
            'kode_dokter' => 'required|string|unique:dokters,kode_dokter',
            'nama_dokter' => 'required|string|max:255',
            'spesialis'   => 'required|string|max:100',
            'sip'         => 'required|string|unique:dokters,sip',
            'email'       => 'required|email|unique:users,email',
            'password'    => 'required|string|min:8',
        ]);

        // 1. Buat user baru dengan Role 'Dokter'
        $user = \App\Models\User::create([
            'name'     => $validated['nama_dokter'],
            'email'    => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);
        $user->assignRole('Dokter');

        // 2. Buat data master Dokter dan sambungkan dengan user_id
        Dokter::create([
            'user_id'     => $user->id,
            'kode_dokter' => $validated['kode_dokter'],
            'nama_dokter' => $validated['nama_dokter'],
            'spesialis'   => $validated['spesialis'],
            'sip'         => $validated['sip'],
        ]);

        return redirect()->back()->with('success', 'Master data dokter dan akun akses berhasil dibuat.');
    }

    public function edit(Dokter $dokter): View
    {
        return view('admin.dokter.edit', compact('dokter'));
    }

    public function update(Request $request, Dokter $dokter): RedirectResponse
    {
        $validated = $request->validate([
            'kode_dokter' => 'required|string|max:10|unique:dokters,kode_dokter,' . $dokter->id,
            'nama_dokter' => 'required|string|max:100',
            'spesialis'   => 'required|string|max:50',
            'sip'         => 'required|string|max:50',
        ]);

        $dokter->update($validated);

        return redirect()->route('dokter.index')->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Dokter $dokter): RedirectResponse
    {
        $dokter->delete();
        return redirect()->route('dokter.index')->with('success', 'Data dokter berhasil dihapus.');
    }
}
