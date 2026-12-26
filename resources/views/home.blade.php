@extends('layouts.app')

@section('title', 'Beranda - Portal Sekolah Pascasarjana')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-950 via-blue-900 to-indigo-900 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-block bg-amber-500/20 text-amber-300 text-xs font-semibold px-3 py-1 rounded-full mb-4">
                Penerimaan Mahasiswa Baru & Informasi Akademik
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4">
                Portal Informasi Sekolah Pascasarjana
            </h1>
            <p class="text-slate-200 max-w-2xl mx-auto text-base sm:text-lg mb-8">
                Temukan informasi Program Studi S2 & S3, Berita terbaru, Pengumuman akademik, Fasilitas kampus, serta Jadwal Seminar mendatang.
            </p>
            <div class="flex justify-center gap-3 flex-wrap">
                <a href="{{ route('seminar.index') }}" class="bg-amber-500 hover:bg-amber-400 text-blue-950 font-bold px-6 py-2.5 rounded-lg transition">
                    Lihat Jadwal Seminar
                </a>
                <a href="#prodi" class="bg-white/10 hover:bg-white/20 text-white font-semibold px-6 py-2.5 rounded-lg border border-white/20 transition">
                    Jelajahi Program Studi
                </a>
            </div>
        </div>
    </section>

    <!-- Jadwal Seminar Mendatang (Modul Khusus) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-2xl font-bold text-blue-950">Jadwal Seminar Mendatang</h2>
                <p class="text-slate-500 text-sm mt-1">Agenda seminar proposal, kuliah umum, dan ujian terbuka terbaru.</p>
            </div>
            <a href="{{ route('seminar.index') }}" class="text-sm font-semibold text-blue-700 hover:underline">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse ($seminars as $seminar)
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $seminar->jenjang === 'S2' ? 'bg-blue-100 text-blue-800' : ($seminar->jenjang === 'S3' ? 'bg-purple-100 text-purple-800' : 'bg-emerald-100 text-emerald-800') }}">
                                {{ $seminar->jenjang }}
                            </span>
                            <span class="text-xs font-medium text-amber-700 bg-amber-100 px-2 py-0.5 rounded">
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
                <p class="text-slate-500 col-span-3">Belum ada jadwal seminar mendatang.</p>
            @endforelse
        </div>
    </section>

    <!-- Program Studi S2 & S3 -->
    <section id="prodi" class="bg-white border-y border-slate-200 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-blue-950 mb-2">Program Studi S2 & S3</h2>
            <p class="text-slate-500 text-sm mb-8">Pilihan program Magister dan Doktor dengan kurikulum berbasis riset.</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($prodis as $prodi)
                    <div class="border border-slate-200 rounded-xl p-6 hover:border-blue-300 transition bg-slate-50/50">
                        <div class="flex items-center justify-between mb-3">
                            <span class="bg-blue-950 text-white text-xs font-bold px-2.5 py-1 rounded">
                                {{ $prodi->jenjang }}
                            </span>
                            @if ($prodi->akreditasi)
                                <span class="bg-emerald-100 text-emerald-800 text-xs font-semibold px-2.5 py-1 rounded-full">
                                    Akreditasi: {{ $prodi->akreditasi }}
                                </span>
                            @endif
                        </div>
                        <h3 class="font-bold text-lg text-slate-900 mb-2">{{ $prodi->nama }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $prodi->deskripsi }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Berita Terbaru & Pengumuman -->
    <section id="berita" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- Berita -->
            <div class="lg:col-span-2">
                <h2 class="text-2xl font-bold text-blue-950 mb-6">Berita Terbaru</h2>
                <div class="space-y-4">
                    @foreach ($beritas as $berita)
                        <div class="bg-white border border-slate-200 rounded-xl p-5 hover:shadow-sm transition">
                            <span class="text-xs text-slate-400">
                                {{ \Carbon\Carbon::parse($berita->tanggal_publish)->format('d M Y') }}
                            </span>
                            <h3 class="font-bold text-lg text-slate-900 mt-1 mb-2">{{ $berita->judul }}</h3>
                            <p class="text-sm text-slate-600">{{ $berita->isi }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Pengumuman -->
            <div>
                <h2 class="text-2xl font-bold text-blue-950 mb-6">Pengumuman</h2>
                <div class="space-y-4">
                    @foreach ($pengumumans as $pengumuman)
                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-5">
                            <span class="text-xs font-semibold text-amber-800">
                                {{ \Carbon\Carbon::parse($pengumuman->tanggal_publish)->format('d M Y') }}
                            </span>
                            <h3 class="font-bold text-slate-900 mt-1 mb-2">{{ $pengumuman->judul }}</h3>
                            <p class="text-sm text-slate-700">{{ $pengumuman->isi }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Fasilitas Kampus -->
    <section id="fasilitas" class="bg-white border-t border-slate-200 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-blue-950 mb-2">Fasilitas Kampus</h2>
            <p class="text-slate-500 text-sm mb-8">Sarana penunjang kegiatan akademik dan riset mahasiswa.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($fasilitas as $item)
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-6">
                        <h3 class="font-bold text-lg text-slate-900 mb-2">{{ $item->nama }}</h3>
                        <p class="text-sm text-slate-600">{{ $item->deskripsi }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection