<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hasil extends Model
{
    protected $table = 'hasils';
    protected $fillable = [
        'id_remaja', 
        'tgl_posyandu',
        'bb', 
        'tb', 
        'ttd', 
        'lila', 
        'lp', 
        'imt',
    ];
    public function remaja()
    {
        return $this->belongsTo(Remaja::class, 'id_remaja');
    }
}