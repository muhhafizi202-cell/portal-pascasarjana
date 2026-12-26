<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Jadwal Seminar - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen p-6">
    <div class="max-w-5xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Kelola Jadwal Seminar</h1>
                <a href="{{ route('admin.dashboard') }}" class="text-sm text-blue-700 hover:underline">← Kembali ke Dashboard</a>
            </div>
            <a href="{{ route('admin.seminar.create') }}" class="bg-blue-900 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-800">
                + Tambah Seminar
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Judul</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Lokasi</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($seminars as $item)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $item->judul }}</td>
                            <td class="px-4 py-3">{{ $item->tanggal }}</td>
                            <td class="px-4 py-3">{{ $item->lokasi }}</td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('admin.seminar.edit', $item) }}" class="text-blue-700 hover:underline">Edit</a>
                                <form action="{{ route('admin.seminar.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada jadwal seminar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $seminars->links() }}</div>
    </div>
</body>
</html>