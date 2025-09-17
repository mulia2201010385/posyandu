<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Pembelian extends Model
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
    'waktu_posyandu',
    'nama_barang',
    'qty',
    'satuan',
    'harga',
    'total',
    ];

    protected $casts = [
    'img' => 'array'
  ];
}