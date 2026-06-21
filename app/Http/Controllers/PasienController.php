<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PasienController extends Controller
{
public function index(): View
    {
        $pasiens = Pasien::latest()->paginate(10);
        return view('admin.pasien.index', compact('pasiens'));
    }

    public function create(): View
    {
        // LOGIK AUTO-GENERATE NO RM: RM-000001
        $lastPasien = Pasien::latest('id')->first();
        if (!$lastPasien) {
            $nextNoRm = 'RM-000001';
        } else {
            $lastNumber = (int) substr($lastPasien->no_rm, 3);
            $nextNoRm = 'RM-' . str_pad($lastNumber + 1, 6, '0', STR_PAD_LEFT);
        }

        return view('admin.pasien.create', compact('nextNoRm'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_rm'         => 'required|string|unique:pasiens,no_rm',
            'nik'           => 'required|string|size:16|unique:pasiens,nik',
            'nama_pasien'   => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir'  => 'required|string|max:50',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required|string',
            'no_hp'         => 'required|string|max:15',
            'jenis_pasien'  => 'required|in:BPJS,NON-BPJS',
            'nomor_bpjs'    => 'required_if:jenis_pasien,BPJS|nullable|string|max:20',
        ]);

        Pasien::create($validated);

        return redirect()->route('pasien.index')->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function edit(Pasien $pasien): View
    {
        return view('admin.pasien.edit', compact('pasien'));
    }

    public function update(Request $request, Pasien $pasien): RedirectResponse
    {
        $validated = $request->validate([
            'nik'           => 'required|string|size:16|unique:pasiens,nik,' . $pasien->id,
            'nama_pasien'   => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir'  => 'required|string|max:50',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required|string',
            'no_hp'         => 'required|string|max:15',
            'jenis_pasien'  => 'required|in:BPJS,NON-BPJS',
            'nomor_bpjs'    => 'required_if:jenis_pasien,BPJS|nullable|string|max:20',
        ]);

        $pasien->update($validated);

        return redirect()->route('pasien.index')->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Pasien $pasien): RedirectResponse
    {
        $pasien->delete();
        return redirect()->route('pasien.index')->with('success', 'Data pasien berhasil dihapus.');
    }
}
