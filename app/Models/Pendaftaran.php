<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftarans';

    protected $fillable = [
        'nomor_registrasi',
        'pasien_id',
        'dokter_id',
        'poli_id',
        'tanggal_daftar',
        'keluhan',
        'nomor_antrian',
        'status',
        'jenis_pembayaran',
    ];

    /**
     * Relasi balik ke Pasien
     */
    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'pasien_id', 'id');
    }

    /**
     * Relasi balik ke Dokter
     */
    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'dokter_id', 'id');
    }

    /**
     * Relasi balik ke Poli
     */
    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class, 'poli_id', 'id');
    }
}
