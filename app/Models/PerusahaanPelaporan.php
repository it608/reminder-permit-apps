<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerusahaanPelaporan extends Model
{
    protected $table = 'perusahaan_pelaporans';
    
    protected $fillable = [
        'nama_perusahaan',
        'kbli',
        'alamat',
        'kontak',
        'is_active',
    ];
    
    // Relasi ke pelaporan details
    public function pelaporanDetails()
    {
        return $this->hasMany(PelaporanDetail::class, 'perusahaan_id');
    }
}