<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poli extends Model
{
    use HasFactory;

    protected $table = 'polis';

    protected $fillable = [
        'kode_poli',
        'nama_poli',
        'lokasi',
    ];

    /**
     * Relasi ke tabel jadwal_dokter (One to Many)
     */
    public function jadwalDokter(): HasMany
    {
        return $this->hasMany(JadwalDokter::class, 'poli_id', 'id');
    }

    /**
     * Relasi ke tabel pendaftaran (One to Many)
     */
    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'poli_id', 'id');
    }
}
