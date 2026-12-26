@extends('layouts.app')

@section('title', 'Jadwal Seminar - Portal Sekolah Pascasarjana')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-blue-950 mb-2">Jadwal Seminar Pascasarjana</h1>
    <p class="text-slate-500 mb-8">Cari dan filter agenda seminar berdasarkan jenjang atau status kegiatan.</p>

    <!-- Filter & Pencarian -->
    <form method="GET" action="{{ route('seminar.index') }}" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm mb-8 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Judul / Narasumber</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik kata kunci..." class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Jenjang</label>
            <select name="jenjang" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                <option value="Semua" {{ request('jenjang') === 'Semua' ? 'selected' : '' }}>Semua</option>
                <option value="S2" {{ request('jenjang') === 'S2' ? 'selected' : '' }}>S2</option>
                <option value="S3" {{ request('jenjang') === 'S3' ? 'selected' : '' }}>S3</option>
                <option value="Umum" {{ request('jenjang') === 'Umum' ? 'selected' : '' }}>Umum</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
            <select name="status" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                <option value="Semua" {{ request('status') === 'Semua' ? 'selected' : '' }}>Semua</option>
                <option value="Mendatang" {{ request('status') === 'Mendatang' ? 'selected' : '' }}>Mendatang</option>
                <option value="Selesai" {{ request('status') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="w-full bg-blue-950 hover:bg-blue-900 text-white text-sm font-semibold py-2 rounded-lg transition">
                Terapkan Filter
            </button>
            <a href="{{ route('seminar.index') }}" class="px-4 py-2 border border-slate-300 rounded-lg text-sm text-slate-600 hover:bg-slate-100">
                Reset
            </a>
        </div>
    </form>

    <!-- Grid Seminar -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse ($seminars as $seminar)
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 flex flex-col justify-between hover:shadow-md transition">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $seminar->jenjang === 'S2' ? 'bg-blue-100 text-blue-800' : ($seminar->jenjang === 'S3' ? 'bg-purple-100 text-purple-800' : 'bg-emerald-100 text-emerald-800') }}">
                            {{ $seminar->jenjang }}
                        </span>
                        <span class="text-xs font-medium px-2 py-0.5 rounded {{ $seminar->status === 'Mendatang' ? 'text-amber-700 bg-amber-100' : 'text-slate-600 bg-slate-200' }}">
                            {{ $seminar->status }}
                        </span>
                    </div>
                    <h3 class="font-bold text-slate-900 text-base leading-snug mb-2">
                        {{ $seminar->judul }}
                    </h3>
                    <p class="text-sm text-slate-600 mb-3">
                        <strong>Pembicara:</strong> {{ $seminar->narasumber }}
                    </p>
                    <div class="text-xs text-slate-500 space-y-1">
                        <p>📅 {{ \Carbon\Carbon::parse($seminar->tanggal)->format('d M Y') }} ({{ substr($seminar->waktu_mulai, 0, 5) }} WIB)</p>
                        <p>📍 {{ $seminar->lokasi }}</p>
                    </div>
                </div>
                <a href="{{ route('seminar.show', $seminar->slug) }}" class="mt-5 inline-block text-center bg-blue-950 hover:bg-blue-900 text-white text-sm font-medium py-2 rounded-lg transition">
                    Lihat Detail
                </a>
            </div>
        @empty
            <div class="col-span-3 text-center py-12 bg-white rounded-xl border border-slate-200">
                <p class="text-slate-500">Tidak ada jadwal seminar yang sesuai dengan filter.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $seminars->links() }}
    </div>
</div>
@endsection