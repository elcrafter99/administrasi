<?php

namespace App\Http\Controllers;

use App\Models\JadwalDokter;
use Illuminate\Http\Request;
use App\Models\Poli;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Dokter;

class JadwalDokterController extends Controller
{
    public function index(): View
    {
        $jadwals = JadwalDokter::with(['dokter', 'poli'])->latest()->paginate(10);
        return view('admin.jadwal.index', compact('jadwals'));
    }

    public function create(): View
    {
        $dokters = Dokter::all();
        $polis = Poli::all();
        return view('admin.jadwal.create', compact('dokters', 'polis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'dokter_id'   => 'required|exists:dokters,id',
            'poli_id'     => 'required|exists:polis,id',
            'hari'        => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);

        JadwalDokter::create($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal dokter berhasil ditambahkan.');
    }

    // ... kode atas tetap sama ...

    public function edit(JadwalDokter $jadwal): View
    {
        $dokters = Dokter::all();
        $polis = Poli::all();

        // Ubah compact agar mengirim variabel $jadwal dengan nama alias 'jadwalDokter'
        return view('admin.jadwal.edit', [
            'jadwalDokter' => $jadwal,
            'dokters'      => $dokters,
            'polis'        => $polis
        ]);
    }

    public function update(Request $request, JadwalDokter $jadwal): RedirectResponse
    {
        $validated = $request->validate([
            'dokter_id'   => 'required|exists:dokters,id',
            'poli_id'     => 'required|exists:polis,id',
            'hari'        => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);

        $jadwal->update($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal dokter berhasil diperbarui.');
    }

    // ... fungsi destroy sesuaikan parameter jika diperlukan ($jadwal) ...

    public function destroy(JadwalDokter $jadwal): RedirectResponse
    {
        // Sekarang Laravel tahu data mana yang harus dihapus berdasarkan ID di URL
        $jadwal->delete();

        return redirect()->route('jadwal.index')->with('success', 'Jadwal dokter berhasil dihapus.');
    }
}
