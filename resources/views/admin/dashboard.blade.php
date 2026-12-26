<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sekolah Pascasarjana</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">
    <nav class="bg-blue-900 text-white px-6 py-4 flex items-center justify-between shadow">
        <div class="flex items-center gap-3">
            <span class="bg-amber-400 text-slate-900 font-bold px-2.5 py-1 rounded text-sm">SPs</span>
            <span class="font-semibold">Panel Admin Pascasarjana</span>
        </div>
        <div class="flex items-center gap-4 text-sm">
            <span>{{ auth()->user()->name }} ({{ strtoupper(auth()->user()->role) }})</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-red-600 hover:bg-red-700 px-3 py-1.5 rounded text-white font-medium">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto p-6">
        <h1 class="text-2xl font-bold text-slate-800 mb-2">Selamat datang, {{ auth()->user()->name }}!</h1>
        <p class="text-slate-600 mb-6">Anda login sebagai <strong class="uppercase">{{ auth()->user()->role }}</strong>.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="{{ route('admin.users.index') }}" class="block bg-white p-5 rounded-xl shadow hover:shadow-md transition border-l-4 border-blue-900">
                <h2 class="font-bold text-slate-800">Manajemen User</h2>
                <p class="text-sm text-slate-500 mt-1">Hanya dapat diakses oleh role <strong>Admin</strong> (Editor akan mendapat 403 Forbidden).</p>
            </a>

            <a href="{{ route('admin.seminar.index') }}" class="block bg-white p-5 rounded-xl shadow hover:shadow-md transition border-l-4 border-amber-400">
                <h2 class="font-bold text-slate-800">Kelola Jadwal Seminar</h2>
                <p class="text-sm text-slate-500 mt-1">Tambah, edit, dan hapus data jadwal seminar pascasarjana.</p>
            </a>
        </div>
    </main>
</body>
</html>