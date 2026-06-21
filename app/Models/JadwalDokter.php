<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalDokter extends Model
{
    use HasFactory;

    protected $table = 'jadwal_dokters';

    protected $fillable = [
        'dokter_id',
        'poli_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
    ];

    /**
     * Relasi balik ke Dokter (Belongs To)
     */
    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'dokter_id', 'id');
    }

    /**
     * Relasi balik ke Poli (Belongs To)
     */
    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class, 'poli_id', 'id');
    }
}
