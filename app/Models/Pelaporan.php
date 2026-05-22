<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelaporan extends Model
{
    protected $table = 'pelaporans';
    
    protected $fillable = [
        'judul', 
        'deskripsi', 
        'tanggal_pelaporan', 
        'jenis', 
        'file', 
        'created_by'
    ];
}