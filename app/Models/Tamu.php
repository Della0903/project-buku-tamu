<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    protected $fillable = [
    'tanggal',
    'nama',
    'jabatan',
    'instansi',
    'no_hp',
    'tujuan',
    'jumlah',
];
}
