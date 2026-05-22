<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisLaporan extends Model
{
    protected $fillable = [
        'kategori',
        'nama_laporan', 
        'frekuensi',
        'periode_format',
        'form_fields',
    ];
    
    protected $casts = [
        'form_fields' => 'array',
    ];
    
    public function pelaporanDetails()
    {
        return $this->hasMany(PelaporanDetail::class, 'jenis_laporan_id');
    }
}