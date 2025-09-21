<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hasil extends Model
{
    protected $table = 'hasils';
    protected $fillable = [
        'id_remaja', 
        'banjar', 
        'nik', 
        'nama_remaja', 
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

    public function hasilBulan($bulan)
    {
        return $this->hasOne(Hasil::class, 'id_remaja')
            ->whereMonth('tgl_posyandu', $bulan->month)
            ->whereYear('tgl_posyandu', $bulan->year)
            ->latest('tgl_posyandu');
    }
}