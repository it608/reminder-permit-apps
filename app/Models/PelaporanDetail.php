<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelaporanDetail extends Model
{
    protected $table = 'pelaporan_details';
    
    protected $fillable = [
        'perusahaan_id',
        'jenis_laporan_id',
        'periode',
        'periode_pelaporan',
        'nomor_pelaporan',
        'tanggal_lapor',
        'form_data',
        'status',
        'catatan',
        'file_path',
        'file_name',
    ];
    
    protected $casts = [
        'form_data' => 'array',
        'tanggal_lapor' => 'date',
    ];
    
    public function perusahaan()
    {
        return $this->belongsTo(PerusahaanPelaporan::class, 'perusahaan_id');
    }
    
    public function jenisLaporan()
    {
        return $this->belongsTo(JenisLaporan::class, 'jenis_laporan_id');
    }
}