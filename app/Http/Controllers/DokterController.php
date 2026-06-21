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

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_dokter' => 'required|string|max:10|unique:dokters,kode_dokter',
            'nama_dokter' => 'required|string|max:100',
            'spesialis'   => 'required|string|max:50',
            'sip'         => 'required|string|max:50',
        ]);

        Dokter::create($validated);

        return redirect()->route('dokter.index')->with('success', 'Data dokter berhasil ditambahkan.');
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
