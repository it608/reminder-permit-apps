<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perjanjian extends Model
{
    protected $table = 'perjanjians';
    
    // INI YANG PENTING - harus ada!
    protected $fillable = [
        'pihak_pertama',
        'pihak_kedua',
        'obyek_perjanjian',
        'tgl_perjanjian',
        'jangka_waktu',
        'deadline_perpanjangan',
        'keterangan',
    ];
    
    public function lampirans()
    {
        return $this->hasMany(PerjanjianLampiran::class, 'perjanjian_id');
    }
}