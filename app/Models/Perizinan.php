<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Perizinan extends Model
{
    protected $table = 'perizinans';
    
    protected $fillable = [
        'kbli', 
        'perusahaan',
        'nama_perizinan',
        'no_perizinan', 
        'tgl_perizinan',
        'masa_berlaku_sampai', 
        'instansi_penerbit', 
        'deadline_perpanjangan', 
        'keterangan'
    ];
    
    public function lampirans(): HasMany
    {
        return $this->hasMany(PerizinanLampiran::class);
    }
}