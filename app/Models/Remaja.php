<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Remaja extends Model
{
     /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
            'banjar',
            'nik',
            'nama',
            'tgl_lahir',
            'jenis_kelamin',
            'status',
        ];

        public function hasils()
    {
        return $this->hasMany(Hasil::class, 'id_remaja');
    }
        }

        