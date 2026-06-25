<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Carbon\Carbon;

class PendaftaranController extends Controller
{
    public function index(): View
    {
        // 1. Kita siapkan query dasarnya dulu (belum ditarik dari database)
        $query = Pendaftaran::with(['pasien', 'dokter', 'poli']);

        // 2. Cek kondisinya: Apakah yang login saat ini adalah seorang Dokter?
        if (auth()->user()->hasRole('Dokter')) {
            $dokterId = auth()->user()->dokter?->id;

            // Jika ya, filter datanya agar hanya memuat pasien miliknya sendiri
            $query->where('dokter_id', $dokterId);
        }

        // 3. BARU DI SINI kita eksekusi datanya ke variabel $pendaftarans + pagination
        $pendaftarans = $query->latest()->paginate(10);
        return view('admin.pendaftaran.index', compact('pendaftarans'));
    }

    public function create(): View
    {
        $pasiens = Pasien::all();
        $dokters = Dokter::all();
        $polis = Poli::all();

        return view('admin.pendaftaran.create', compact('pasiens', 'dokters', 'polis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pasien_id'      => 'required|exists:pasiens,id',
            'dokter_id'      => 'required|exists:dokters,id',
            'poli_id'        => 'required|exists:polis,id',
            'tanggal_daftar' => 'required|date',
            'keluhan'        => 'required|string',
            'jenis_pembayaran' => 'required|in:Tunai,BPJS',
        ]);

        $tanggal = Carbon::parse($validated['tanggal_daftar'])->format('Y-m-d');
        $tanggalFormatReg = Carbon::parse($validated['tanggal_daftar'])->format('Ymd');

        // 1. LOGIK AUTO-GENERATE NOMOR REGISTRASI (REG-YYYYMMDD-XXXX)
        $lastReg = Pendaftaran::whereDate('tanggal_daftar', $tanggal)->latest('id')->first();
        if (!$lastReg) {
            $nomorRegistrasi = "REG-{$tanggalFormatReg}-0001";
        } else {
            $lastRegNumber = (int) substr($lastReg->nomor_registrasi, -4);
            $nextRegNumber = str_pad($lastRegNumber + 1, 4, '0', STR_PAD_LEFT);
            $nomorRegistrasi = "REG-{$tanggalFormatReg}-{$nextRegNumber}";
        }

        // 2. LOGIK AUTO-GENERATE NOMOR ANTRIAN (Sequential per Poli per Hari)
        $lastAntrian = Pendaftaran::where('poli_id', $validated['poli_id'])
            ->whereDate('tanggal_daftar', $tanggal)
            ->max('nomor_antrian');

        $nomorAntrian = $lastAntrian ? $lastAntrian + 1 : 1;

        // 3. SIMPAN KE DATABASE
        Pendaftaran::create([
            'nomor_registrasi' => $nomorRegistrasi,
            'pasien_id'        => $validated['pasien_id'],
            'dokter_id'        => $validated['dokter_id'],
            'poli_id'          => $validated['poli_id'],
            'tanggal_daftar'   => $validated['tanggal_daftar'],
            'keluhan'          => $validated['keluhan'],
            'nomor_antrian'    => $nomorAntrian,
            'status'           => 'Menunggu',
            'jenis_pembayaran' => $validated['jenis_pembayaran'],
        ]);

        return redirect()->route('pendaftaran.index')->with('success', 'Pendaftaran rawat jalan berhasil diproses.');
    }

    public function updateStatus(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        $user = auth()->user();

        // Validasi jika dokter mencoba mengubah pendaftaran milik dokter lain
        if ($user->hasRole('Dokter') && $pendaftaran->dokter_id !== $user->dokter?->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses mengubah status pasien dokter lain.');
        }

        $validated = $request->validate([
            'status' => 'required|in:Menunggu,Diperiksa,Selesai,Batal'
        ]);

        $pendaftaran->update(['status' => $validated['status']]);

        return redirect()->back()->with('success', 'Status pendaftaran berhasil diubah.');
    }

    public function cetakKarcis($id): View
    {
        $pendaftaran = Pendaftaran::with(['pasien', 'poli', 'dokter'])->findOrFail($id);
        return view('admin.pendaftaran.karcis', compact('pendaftaran'));
    }

    public function cetakBukti($id): View
    {
        $pendaftaran = Pendaftaran::with(['pasien', 'poli', 'dokter'])->findOrFail($id);
        return view('admin.pendaftaran.bukti', compact('pendaftaran'));
    }
}
