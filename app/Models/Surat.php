<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Surat extends Model
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
    // 'nomor_surat',
    // 'tahun_surat',
    // 'kasi',
    // 'nama_pihak2',
    'banjar',
    'tgl',
    'waktu',
    'petugas',
    'keterangan',
    ];
}
