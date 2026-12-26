<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $fillable = [
        'judul',
        'slug',
        'isi',
        'file_lampiran',
        'tanggal_publish',
    ];
}