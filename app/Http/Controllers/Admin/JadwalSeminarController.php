<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalSeminar;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JadwalSeminarController extends Controller
{
    public function index()
    {
        $seminars = JadwalSeminar::latest()->paginate(10);
        return view('admin.seminar.index', compact('seminars'));
    }

    public function create()
    {
        return view('admin.seminar.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'lokasi' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'jenjang' => ['nullable', 'string', 'max:50'],
            'narasumber' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:50'],
            'waktu_mulai' => ['nullable', 'string', 'max:20'],
            'waktu_selesai' => ['nullable', 'string', 'max:20'],
        ]);

        $data['jenjang'] = $data['jenjang'] ?? 'S2 & S3';
        $data['narasumber'] = $data['narasumber'] ?? 'Akan diumumkan';
        $data['status'] = $data['status'] ?? 'Mendatang';
        $data['waktu_mulai'] = $data['waktu_mulai'] ?? '09:00';
        $data['waktu_selesai'] = $data['waktu_selesai'] ?? '11:00';
        $data['slug'] = Str::slug($data['judul']) . '-' . Str::random(5);

        JadwalSeminar::create($data);

        return redirect()->route('admin.seminar.index')
            ->with('success', 'Jadwal seminar berhasil ditambahkan.');
    }

    public function edit(JadwalSeminar $seminar)
    {
        return view('admin.seminar.edit', compact('seminar'));
    }

    public function update(Request $request, JadwalSeminar $seminar)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'lokasi' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'jenjang' => ['nullable', 'string', 'max:50'],
            'narasumber' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:50'],
            'waktu_mulai' => ['nullable', 'string', 'max:20'],
            'waktu_selesai' => ['nullable', 'string', 'max:20'],
        ]);

        $data['jenjang'] = $data['jenjang'] ?? $seminar->jenjang ?? 'S2 & S3';
        $data['narasumber'] = $data['narasumber'] ?? $seminar->narasumber ?? 'Akan diumumkan';
        $data['status'] = $data['status'] ?? $seminar->status ?? 'Mendatang';
        $data['waktu_mulai'] = $data['waktu_mulai'] ?? $seminar->waktu_mulai ?? '09:00';
        $data['waktu_selesai'] = $data['waktu_selesai'] ?? $seminar->waktu_selesai ?? '11:00';

        $seminar->update($data);

        return redirect()->route('admin.seminar.index')
            ->with('success', 'Jadwal seminar berhasil diperbarui.');
    }

    public function destroy(JadwalSeminar $seminar)
    {
        $seminar->delete();

        return redirect()->route('admin.seminar.index')
            ->with('success', 'Jadwal seminar berhasil dihapus.');
    }
}