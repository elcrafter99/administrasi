<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Poli;
use App\Models\JadwalDokter;

class MasterDataSeeder extends Seeder
{
public function run(): void
    {
        // 1. DATA DUMMY POLI
        $poli1 = Poli::create(['kode_poli' => 'POLI-001', 'nama_poli' => 'Poli Penyakit Dalam', 'lokasi' => 'Gedung A Lantai 1']);
        $poli2 = Poli::create(['kode_poli' => 'POLI-002', 'nama_poli' => 'Poli Anak', 'lokasi' => 'Gedung A Lantai 2']);
        $poli3 = Poli::create(['kode_poli' => 'POLI-003', 'nama_poli' => 'Poli Gigi', 'lokasi' => 'Gedung B Lantai 1']);

        // 2. DATA DUMMY DOKTER
        $dr1 = Dokter::create(['kode_dokter' => 'DOK-001', 'nama_dokter' => 'dr. Ahmad Fauzi, Sp.PD', 'spesialis' => 'Penyakit Dalam', 'sip' => 'SIP/2026/00129']);
        $dr2 = Dokter::create(['kode_dokter' => 'DOK-002', 'nama_dokter' => 'dr. Rina Mariana, Sp.A', 'spesialis' => 'Anak', 'sip' => 'SIP/2026/00155']);
        $dr3 = Dokter::create(['kode_dokter' => 'DOK-003', 'nama_dokter' => 'drg. Aris Munandar', 'spesialis' => 'Gigi', 'sip' => 'SIP/2026/00188']);

        // 3. DATA DUMMY JADWAL DOKTER
        JadwalDokter::create(['dokter_id' => $dr1->id, 'poli_id' => $poli1->id, 'hari' => 'Senin', 'jam_mulai' => '08:00', 'jam_selesai' => '12:00']);
        JadwalDokter::create(['dokter_id' => $dr1->id, 'poli_id' => $poli1->id, 'hari' => 'Rabu', 'jam_mulai' => '13:00', 'jam_selesai' => '16:00']);
        JadwalDokter::create(['dokter_id' => $dr2->id, 'poli_id' => $poli2->id, 'hari' => 'Selasa', 'jam_mulai' => '08:00', 'jam_selesai' => '12:00']);
        JadwalDokter::create(['dokter_id' => $dr3->id, 'poli_id' => $poli3->id, 'hari' => 'Kamis', 'jam_mulai' => '09:00', 'jam_selesai' => '14:00']);

        // 4. DATA DUMMY PASIEN (BPJS & NON-BPJS)
        Pasien::create([
            'no_rm' => 'RM-000001',
            'nik' => '3515011212950001',
            'nama_pasien' => 'Eko Prasetyo',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Sidoarjo',
            'tanggal_lahir' => '1995-12-12',
            'alamat' => 'Jl. Raya Gelam No. 12, Sidoarjo',
            'no_hp' => '081234567890',
            'jenis_pasien' => 'BPJS',
            'nomor_bpjs' => '0001234567890'
        ]);

        Pasien::create([
            'no_rm' => 'RM-000002',
            'nik' => '3515012305980002',
            'nama_pasien' => 'Dewi Lestari',
            'jenis_kelamin' => 'P',
            'tempat_lahir' => 'Surabaya',
            'tanggal_lahir' => '1998-05-23',
            'alamat' => 'Jl. Dharmawangsa No. 45, Surabaya',
            'no_hp' => '085712345678',
            'jenis_pasien' => 'NON-BPJS',
            'nomor_bpjs' => null
        ]);
    }
}
