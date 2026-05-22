<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerjanjianLampiran extends Model
{
    protected $table = 'perjanjian_lampirans';
    
    protected $fillable = [
        'perjanjian_id',
        'nama_file',
        'path_file',
        'tipe_file',
        'ukuran_file',
    ];
    
    public function perjanjian(): BelongsTo
    {
        return $this->belongsTo(Perjanjian::class);
    }
}