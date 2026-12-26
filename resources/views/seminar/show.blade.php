@extends('layouts.app')

@section('title', $seminar->judul . ' - Portal Sekolah Pascasarjana')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <a href="{{ route('seminar.index') }}" class="inline-flex items-center text-sm text-blue-700 hover:underline mb-6">
        &larr; Kembali ke Jadwal Seminar
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <div class="flex items-center gap-3 mb-4">
            <span class="text-xs font-bold px-3 py-1 rounded-full {{ $seminar->jenjang === 'S2' ? 'bg-blue-100 text-blue-800' : ($seminar->jenjang === 'S3' ? 'bg-purple-100 text-purple-800' : 'bg-emerald-100 text-emerald-800') }}">
                Jenjang: {{ $seminar->jenjang }}
            </span>
            <span class="text-xs font-semibold px-3 py-1 rounded-full {{ $seminar->status === 'Mendatang' ? 'text-amber-800 bg-amber-100' : 'text-slate-600 bg-slate-200' }}">
                {{ $seminar->status }}
            </span>
        </div>

        <h1 class="text-2xl sm:text-3xl font-extrabold text-blue-950 leading-tight mb-6">
            {{ $seminar->judul }}
        </h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 border border-slate-200 rounded-xl p-5 mb-8 text-sm">
            <div>
                <p class="text-slate-500 text-xs font-semibold uppercase">Narasumber / Pembicara</p>
                <p class="font-bold text-slate-900 mt-0.5">{{ $seminar->narasumber }}</p>
            </div>
            <div>
                <p class="text-slate-500 text-xs font-semibold uppercase">Tanggal & Waktu</p>
                <p class="font-bold text-slate-900 mt-0.5">
                    {{ \Carbon\Carbon::parse($seminar->tanggal)->format('d M Y') }} |
                    {{ substr($seminar->waktu_mulai, 0, 5) }}
                    @if ($seminar->waktu_selesai)
                        - {{ substr($seminar->waktu_selesai, 0, 5) }}
                    @endif
                    WIB
                </p>
            </div>
            <div class="sm:col-span-2">
                <p class="text-slate-500 text-xs font-semibold uppercase">Lokasi / Tautan</p>
                <p class="font-bold text-slate-900 mt-0.5">{{ $seminar->lokasi }}</p>
            </div>
        </div>

        <div>
            <h2 class="text-lg font-bold text-slate-900 mb-2">Deskripsi Kegiatan</h2>
            <p class="text-slate-700 leading-relaxed whitespace-pre-line">
                {{ $seminar->deskripsi ?? 'Tidak ada deskripsi tambahan.' }}
            </p>
        </div>
    </div>
</div>
@endsection