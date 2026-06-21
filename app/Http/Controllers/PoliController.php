<?php

namespace App\Http\Controllers;

use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PoliController extends Controller
{
    public function index(): View
    {
        $polis = Poli::latest()->paginate(10);
        return view('admin.poli.index', compact('polis'));
    }

    public function create()
    {
        return redirect()->route('poli.index');
    }

    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi input (tanpa kode_poli karena di-generate otomatis)
        $validated = $request->validate([
            'nama_poli' => 'required|string|max:50',
            'lokasi'    => 'required|string|max:50',
        ]);

        // 2. LOGIKA AUTO-GENERATE KODE POLI (Format: POLI-001)
        $lastPoli = Poli::latest('id')->first();
        if (!$lastPoli) {
            $nextKodePoli = 'POLI-001';
        } else {
            // Ambil angka setelah 'POLI-', konversi ke int, lalu tambah 1
            $lastNumber = (int) substr($lastPoli->kode_poli, 5);
            $nextKodePoli = 'POLI-' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        }

        // Gabungkan kode otomatis ke data validasi
        $validated['kode_poli'] = $nextKodePoli;

        Poli::create($validated);

        return redirect()->route('poli.index')->with('success', 'Data poli baru (' . $nextKodePoli . ') berhasil ditambahkan.');
    }

    public function edit(Poli $poli)
    {
        return redirect()->route('poli.index');
    }

    public function update(Request $request, Poli $poli): RedirectResponse
    {
        // Validasi edit (kode_poli dilewatkan karena bersifat readonly)
        $validated = $request->validate([
            'nama_poli' => 'required|string|max:50',
            'lokasi'    => 'required|string|max:50',
        ]);

        $poli->update($validated);

        return redirect()->route('poli.index')->with('success', 'Data poli ' . $poli->kode_poli . ' berhasil diperbarui.');
    }

    public function destroy(Poli $poli): RedirectResponse
    {
        $kodeTerhapus = $poli->kode_poli;
        $poli->delete();
        
        return redirect()->route('poli.index')->with('success', 'Data poli ' . $kodeTerhapus . ' berhasil dihapus.');
    }
}