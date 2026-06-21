<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Poli;
use App\Models\Pendaftaran; // Sesuaikan dengan nama model Antrian/Pendaftaran Anda
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // 1. Hitung total data master
        $totalPasien = Pasien::count();
        $totalDokter = Dokter::count();

        // 2. Hitung data antrian khusus HARI INI
        // (Asumsi: Anda memiliki model Pendaftaran/Antrian yang mencatat kunjungan dengan kolom status)
        $hariIni = Carbon::today();
        
        // Jika Anda belum membuat sistem pendaftaran/antrian, Anda bisa mengeset nilai ini ke 0 sementara waktu
        $antrianHariIni = Pendaftaran::whereDate('created_at', $hariIni)->count();
        $antrianSelesai = Pendaftaran::whereDate('created_at', $hariIni)->where('status', 'Selesai')->count();

        // 3. Hitung rasio jenis pasien berdasarkan keseluruhan data di tabel pasiens
        $kunjunganBpjs = Pasien::where('jenis_pasien', 'BPJS')->count();
        $kunjunganNonBpjs = Pasien::where('jenis_pasien', 'NON-BPJS')->count();

        // 4. Ambil data Poliklinik beserta jumlah antrian pasiennya hari ini (Eager Loading Count)
        $dataPoli = Poli::withCount(['pendaftaran' => function ($query) use ($hariIni) {
            $query->whereDate('created_at', $hariIni);
        }])->get();

        // 5. Lempar semua variabel ke dalam view dashboard
        return view('admin.dashboard', compact(
            'totalPasien',
            'totalDokter',
            'antrianHariIni',
            'antrianSelesai',
            'kunjunganBpjs',
            'kunjunganNonBpjs',
            'dataPoli'
        ));
    }
}