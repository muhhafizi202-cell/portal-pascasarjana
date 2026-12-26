<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\JadwalSeminar;
use App\Models\Pengumuman;
use App\Models\ProgramStudi;

class HomeController extends Controller
{
    public function index()
    {
        $seminars = JadwalSeminar::where('status', 'Mendatang')
            ->orderBy('tanggal', 'asc')
            ->take(3)
            ->get();

        $prodis = ProgramStudi::all();
        $beritas = Berita::where('is_published', true)
            ->orderBy('tanggal_publish', 'desc')
            ->take(3)
            ->get();

        $pengumumans = Pengumuman::orderBy('tanggal_publish', 'desc')
            ->take(3)
            ->get();

        $fasilitas = Fasilitas::all();

        return view('home', compact('seminars', 'prodis', 'beritas', 'pengumumans', 'fasilitas'));
    }
}