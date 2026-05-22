<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'nama'
    ];

    public function kblis()
    {
        return $this->hasMany(MasterKbli::class);
    }
}