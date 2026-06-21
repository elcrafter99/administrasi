<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings; // Tambahkan ini agar ada judul kolomnya

class LaporanExport implements FromCollection, WithHeadings
{
    protected $laporans;

    // 1. Terima data dari controller melalui constructor
    public function __construct($laporans)
    {
        $this->laporans = $laporans;
    }

    // 2. Format data menjadi koleksi yang rapi untuk Excel
    public function collection()
    {
        return $this->laporans->map(function ($lap, $index) {
            return [
                'No' => $index + 1,
                'No. Registrasi' => $lap->nomor_registrasi,
                'Tanggal' => \Carbon\Carbon::parse($lap->tanggal_daftar)->format('d-m-Y'),
                'No. RM' => $lap->pasien->no_rm,
                'Nama Pasien' => $lap->pasien->nama_pasien,
                'Penjamin' => $lap->pasien->jenis_pasien,
                'Poliklinik' => $lap->poli->nama_poli,
                'Dokter' => $lap->dokter->nama_dokter,
            ];
        });
    }

    // 3. Tambahkan Judul Kolom (Header)
    public function headings(): array
    {
        return [
            'No',
            'No. Registrasi',
            'Tanggal',
            'No. RM',
            'Nama Pasien',
            'Penjamin',
            'Poliklinik',
            'Dokter',
        ];
    }
}
