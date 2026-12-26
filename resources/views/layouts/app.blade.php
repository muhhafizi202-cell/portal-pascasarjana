<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Sekolah Pascasarjana')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen">

    <!-- Navbar -->
    <header x-data="{ open: false }" class="bg-blue-950 text-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('home') }}" class="flex items-center space-x-2 font-bold text-lg tracking-wide">
                    <span class="bg-amber-500 text-blue-950 px-2 py-0.5 rounded font-extrabold">SPs</span>
                    <span>Sekolah Pascasarjana</span>
                </a>

                <!-- Desktop Menu -->
                <nav class="hidden md:flex space-x-6 text-sm font-medium">
                    <a href="{{ route('home') }}" class="hover:text-amber-400 transition {{ request()->routeIs('home') ? 'text-amber-400' : '' }}">Beranda</a>
                    <a href="{{ route('seminar.index') }}" class="hover:text-amber-400 transition {{ request()->routeIs('seminar.*') ? 'text-amber-400' : '' }}">Jadwal Seminar</a>
                    <a href="{{ route('home') }}#prodi" class="hover:text-amber-400 transition">Program Studi</a>
                    <a href="{{ route('home') }}#berita" class="hover:text-amber-400 transition">Berita & Pengumuman</a>
                    <a href="{{ route('home') }}#fasilitas" class="hover:text-amber-400 transition">Fasilitas</a>
                </nav>

                <!-- Mobile Button -->
                <button @click="open = !open" class="md:hidden p-2 rounded hover:bg-blue-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div x-show="open" @click.away="open = false" class="md:hidden pb-4 space-y-2 text-sm">
                <a href="{{ route('home') }}" class="block py-1 hover:text-amber-400">Beranda</a>
                <a href="{{ route('seminar.index') }}" class="block py-1 hover:text-amber-400">Jadwal Seminar</a>
                <a href="{{ route('home') }}#prodi" class="block py-1 hover:text-amber-400">Program Studi</a>
                <a href="{{ route('home') }}#berita" class="block py-1 hover:text-amber-400">Berita & Pengumuman</a>
                <a href="{{ route('home') }}#fasilitas" class="block py-1 hover:text-amber-400">Fasilitas</a>
            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-blue-950 text-slate-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">
            <div>
                <h3 class="text-white font-bold text-base mb-3">Sekolah Pascasarjana</h3>
                <p class="text-slate-400">Pusat pendidikan tinggi program Magister (S2) dan Doktor (S3) yang unggul dalam riset dan inovasi.</p>
            </div>
            <div>
                <h3 class="text-white font-bold text-base mb-3">Tautan Cepat</h3>
                <ul class="space-y-1.5 text-slate-400">
                    <li><a href="{{ route('home') }}" class="hover:text-amber-400">Beranda</a></li>
                    <li><a href="{{ route('seminar.index') }}" class="hover:text-amber-400">Jadwal Seminar</a></li>
                    <li><a href="{{ route('home') }}#prodi" class="hover:text-amber-400">Program Studi</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-bold text-base mb-3">Kontak</h3>
                <p class="text-slate-400">Jl. Kampus Pascasarjana No. 1, Indonesia</p>
                <p class="text-slate-400 mt-1">Email: pascasarjana@kampus.ac.id</p>
            </div>
        </div>
        <div class="border-t border-blue-900 py-4 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} Portal Sekolah Pascasarjana. Hak Cipta Dilindungi.
        </div>
    </footer>

</body>
</html>