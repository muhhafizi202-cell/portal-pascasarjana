<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalSeminar extends Model
{
    protected $fillable = [
        'judul',
        'slug',
        'jenjang',
        'narasumber',
        'tanggal',
        'waktu_mulai',
        'waktu_selesai',
        'lokasi',
        'status',
        'deskripsi',
        'poster',
    ];
}