<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;


class Hasil extends Model
{
    protected $table = 'hasils';
    protected $fillable = [
        'id_remaja',
        'nik',
        'banjar',
        'nama',
        'tgl_lahir',
        'tgl_posyandu',
        'bb', 
        'tb', 
        'ttd1', 
        'ttd2', 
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