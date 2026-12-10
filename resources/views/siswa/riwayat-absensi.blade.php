
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Absensi PKL | PKLConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: system-ui, sans-serif;
            background: #F5F7FB;
        }
    </style>
</head>
<body class="text-[#172B4D]">
<div class="min-h-screen flex flex-col md:flex-row">

    <aside class="w-full md:w-[260px] bg-white border-r border-[#DFE2EC] p-5 flex flex-col md:min-h-screen">
        <div class="flex items-center gap-3 mb-8">
            <div class="w-10 h-10 bg-[#172B4D] rounded-xl flex items-center justify-center text-white font-bold">P</div>
            <div>
                <h1 class="font-bold text-base">PKLConnect</h1>
                <p class="text-xs text-gray-500">Portal Siswa</p>
            </div>
        </div>

        <nav class="space-y-2">
            <a href="{{ route('siswa.dashboard') }}" class="flex items-center gap-3 text-gray-600 p-3 rounded-lg hover:bg-gray-100">
                <span>▦</span> Dashboard
            </a>

            <a href="{{ route('siswa.absensi') }}" class="flex items-center gap-3 bg-[#DCE7F2] text-[#172B4D] font-bold p-3 rounded-lg">
                <span>◷</span> Absensi
            </a>

            <a href="{{ route('siswa.jurnal') }}" class="flex items-center gap-3 text-gray-600 p-3 rounded-lg hover:bg-gray-100">
                <span>▤</span> Jurnal Harian
            </a>

            <a href="{{ route('siswa.riwayat-jurnal') }}" class="flex items-center gap-3 text-gray-600 p-3 rounded-lg hover:bg-gray-100">
                <span>◴</span> Riwayat Jurnal
            </a>

            <a href="{{ route('siswa.profil') }}" class="flex items-center gap-3 text-gray-600 p-3 rounded-lg hover:bg-gray-100">
                <span>◎</span> Profil
            </a>
        </nav>

        <div class="mt-auto pt-8">
            <div class="flex items-center gap-3 p-2 mb-3">
                <div class="w-10 h-10 rounded-full bg-[#DCE7F2] flex items-center justify-center font-bold">
                    {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                </div>
                <div>
                    <p class="text-sm font-bold">{{ auth()->user()->nama }}</p>
                    <p class="text-xs text-gray-500">
                        {{ auth()->user()->siswa->kelas ?? 'Siswa PKL' }}
                    </p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left p-3 text-sm font-bold text-red-700 hover:bg-red-50 rounded-lg">
                    ↪ Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 min-w-0">
        <header class="bg-white border-b border-[#DFE2EC] px-5 md:px-8 py-4 flex flex-wrap justify-between items-center gap-3">
            <div>
                <h2 class="text-lg font-bold">Riwayat Absensi PKL</h2>
                <p class="text-xs text-gray-500">Rincian catatan kehadiran siswa</p>
            </div>

            <a href="{{ route('siswa.absensi') }}" class="bg-[#315B8A] text-white text-sm font-bold px-4 py-2.5 rounded-lg">
                Kembali ke Absensi
            </a>
        </header>

        <div class="p-5 md:p-8 space-y-6">

            <section class="bg-white border border-[#DFE2EC] rounded-2xl p-6">
                <p class="text-xs font-bold text-[#315B8A] mb-2">REKAP KEHADIRAN</p>
                <h1 class="text-xl md:text-2xl font-bold mb-2">Riwayat Absensi PKL · Rincian</h1>
                <p class="text-sm text-gray-500">
                    Berikut merupakan catatan absensi PKL kamu.
                </p>
            </section>

            <section class="bg-white border border-[#DFE2EC] rounded-xl p-6">
                <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
                    <div>
                        <h3 class="text-lg font-bold">Riwayat Kehadiran</h3>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $absensis->count() }} data absensi terbaru
                        </p>
                    </div>
                    <div class="bg-[#DCE7F2] text-[#315B8A] text-xs font-bold px-4 py-2 rounded-lg">
                        {{ $perusahaan ?? 'Belum ada penempatan' }}
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[700px] text-left">
                        <thead>
                            <tr class="bg-[#F5F7FB] text-xs text-gray-500">
                                <th class="p-4 rounded-l-lg">Tanggal</th>
                                <th class="p-4">Check-in</th>
                                <th class="p-4">Check-out</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 rounded-r-lg">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($absensis as $absensi)
                                @php
                                    $status = strtolower($absensi->status ?? '');
                                    $statusClass = match ($status) {
                                        'hadir' => 'bg-[#E6F7EF] text-green-800',
                                        'izin', 'sakit' => 'bg-amber-100 text-amber-800',
                                        'alpa' => 'bg-red-100 text-red-800',
                                        default => 'bg-gray-100 text-gray-700'
                                    };
                                @endphp

                                <tr class="text-sm">
                                    <td class="p-4 font-semibold">
                                        {{ \Carbon\Carbon::parse($absensi->tanggal)->locale('id')->translatedFormat('d F Y') }}
                                    </td>
                                    <td class="p-4">
                                        {{ $absensi->jam_masuk ? substr($absensi->jam_masuk, 0, 5).' WIB' : '-' }}
                                    </td>
                                    <td class="p-4">
                                        {{ $absensi->jam_pulang ? substr($absensi->jam_pulang, 0, 5).' WIB' : '-' }}
                                    </td>
                                    <td class="p-4">
                                        <span class="px-3 py-1.5 rounded-full text-xs font-bold {{ $statusClass }}">
                                            {{ ucfirst($status ?: 'Belum ada') }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-gray-500">
                                        {{ $absensi->keterangan ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-10 text-center">
                                        <p class="font-bold text-[#172B4D]">Belum ada riwayat absensi</p>
                                        <p class="text-sm text-gray-500 mt-2">Data akan muncul setelah kamu melakukan absensi.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

        </div>
    </main>
</div>
</body>
</html>
