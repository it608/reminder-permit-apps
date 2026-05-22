<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerizinanLampiran extends Model
{
    protected $table = 'perizinan_lampirans';
    
    protected $fillable = [
        'perizinan_id', 
        'nama_file', 
        'path_file', 
        'tipe_file', 
        'ukuran_file'
    ];
    
    public function perizinan(): BelongsTo
    {
        return $this->belongsTo(Perizinan::class);
    }
}