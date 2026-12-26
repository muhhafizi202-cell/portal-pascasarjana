<?php

namespace App\Http\Controllers;

use App\Models\JadwalSeminar;
use Illuminate\Http\Request;

class SeminarController extends Controller
{
    public function index(Request $request)
    {
        $query = JadwalSeminar::query();

        if ($request->filled('jenjang') && $request->jenjang !== 'Semua') {
            $query->where('jenjang', $request->jenjang);
        }

        if ($request->filled('status') && $request->status !== 'Semua') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('narasumber', 'like', "%{$search}%");
            });
        }

        $seminars = $query->orderBy('tanggal', 'desc')->paginate(6)->withQueryString();

        return view('seminar.index', compact('seminars'));
    }

    public function show($slug)
    {
        $seminar = JadwalSeminar::where('slug', $slug)->firstOrFail();

        return view('seminar.show', compact('seminar'));
    }
}