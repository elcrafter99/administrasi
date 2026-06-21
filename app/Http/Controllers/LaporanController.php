<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanExport;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        // Default tanggal jika kosong (awal bulan - hari ini)
        $tanggalMulai = $request->input('tanggal_mulai', date('Y-m-01'));
        $tanggalSelesai = $request->input('tanggal_selesai', date('Y-m-d'));
        $jenisPasien = $request->input('jenis_pasien', 'SEMUA');

        // Query Data dengan Filter
        $query = Pendaftaran::with(['pasien', 'poli', 'dokter'])
            ->whereBetween('tanggal_daftar', [$tanggalMulai, $tanggalSelesai]);

        if ($jenisPasien !== 'SEMUA') {
            $query->whereHas('pasien', function ($q) use ($jenisPasien) {
                $q->where('jenis_pasien', $jenisPasien);
            });
        }

        $laporans = $query->latest()->get();

        return view('admin.laporan.index', compact('laporans', 'tanggalMulai', 'tanggalSelesai', 'jenisPasien'));
    }

    public function exportPdf(Request $request)
    {
        $data = $this->getDataLaporan($request);

        $pdf = Pdf::loadView('admin.laporan.pdf', [
            'laporans' => $data['data'],
            'filter' => $data['filter']
        ])->setPaper('a4', 'landscape'); // <--- Tambahkan ini untuk kertas lebar

        return $pdf->stream('laporan-administrasi-' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        // Mengambil data yang sudah terfilter melalui helper
        $data = $this->getDataLaporan($request);

        // PENYESUAIAN: Kirim $data['data'] ke class LaporanExport
        // $data['data'] adalah koleksi model Pendaftaran yang sudah difilter
        return Excel::download(new LaporanExport($data['data']), 'laporan-administrasi.xlsx');
    }

    // Helper untuk menghindari duplikasi kode filter
    private function getDataLaporan(Request $request)
    {
        // Gunakan nilai default jika tanggal tidak ada di URL
        $tanggalMulai = $request->tanggal_mulai ?? date('Y-m-01');
        $tanggalSelesai = $request->tanggal_selesai ?? date('Y-m-d');
        $jenisPasien = $request->jenis_pasien ?? 'SEMUA';

        $query = Pendaftaran::with(['pasien', 'poli', 'dokter'])
            ->whereBetween('tanggal_daftar', [$tanggalMulai, $tanggalSelesai]);

        if ($jenisPasien !== 'SEMUA') {
            $query->whereHas('pasien', function ($q) use ($jenisPasien) {
                $q->where('jenis_pasien', $jenisPasien);
            });
        }

        return [
            'data' => $query->get(),
            'filter' => [
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
                'jenis_pasien' => $jenisPasien
            ]
        ];
    }
}
