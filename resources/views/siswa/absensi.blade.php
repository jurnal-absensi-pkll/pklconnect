
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Harian - PKLConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F5F7FB] text-[#172B4D] font-sans">
    <div class="min-h-screen flex flex-col md:flex-row">
        <aside class="w-full md:w-64 bg-white border-r p-5 flex flex-col">
            <h1 class="text-xl font-bold mb-8">PKLConnect</h1>

            <nav class="space-y-2">
                <a href="{{ route('siswa.dashboard') }}" class="block p-3 rounded-lg hover:bg-gray-100">Dashboard</a>
                <a href="{{ route('siswa.absensi') }}" class="block p-3 rounded-lg bg-[#DCE7F2] font-bold">Absensi</a>
                <a href="{{ url('/siswa/jurnal') }}" class="block p-3 rounded-lg hover:bg-gray-100">Jurnal Harian</a>
                <a href="{{ url('/siswa/riwayat-jurnal') }}" class="block p-3 rounded-lg hover:bg-gray-100">Riwayat Jurnal</a>
                <a href="{{ url('/siswa/profil') }}" class="block p-3 rounded-lg hover:bg-gray-100">Profil</a>
            </nav>

            <form action="{{ route('logout') }}" method="POST" class="mt-auto pt-8">
                @csrf
                <button class="w-full text-left p-3 text-red-600">Logout</button>
            </form>
        </aside>

        <main class="flex-1 min-w-0">
            <header class="bg-white border-b px-6 py-5">
                <h2 class="text-xl font-bold">Absensi Harian</h2>
                <p class="text-sm text-gray-500">Catat kehadiran PKL harian kamu.</p>
            </header>

            <div class="p-5 md:p-8 space-y-6">
                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-4 rounded-lg">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 text-red-800 p-4 rounded-lg">{{ session('error') }}</div>
                @endif

                <section class="bg-white rounded-2xl border p-6">
                    <p class="text-sm text-gray-500">Tanggal Hari Ini</p>
                    <h3 class="text-2xl font-bold mt-1">{{ now()->translatedFormat('l, d F Y') }}</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                        <div class="bg-[#F5F7FB] rounded-xl p-5">
                            <p class="text-sm text-gray-500">Jam Masuk</p>
                            <h3 class="text-2xl font-bold mt-2">
                                {{ $absensiHariIni?->jam_masuk ? substr($absensiHariIni->jam_masuk, 0, 5) . ' WIB' : '--:--' }}
                            </h3>
                            <span class="text-xs text-gray-500">Waktu check-in</span>
                        </div>

                        <div class="bg-[#F5F7FB] rounded-xl p-5">
                            <p class="text-sm text-gray-500">Jam Pulang</p>
                            <h3 class="text-2xl font-bold mt-2">
                                {{ $absensiHariIni?->jam_pulang ? substr($absensiHariIni->jam_pulang, 0, 5) . ' WIB' : '--:--' }}
                            </h3>
                            <span class="text-xs text-gray-500">Waktu check-out</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 mt-6">
                        @if(!$absensiHariIni)
                            <form action="{{ route('siswa.absensi.masuk') }}" method="POST">
                                @csrf
                                <button class="bg-[#315B8A] text-white px-6 py-3 rounded-lg font-bold">
                                    Check-in Sekarang
                                </button>
                            </form>
                        @elseif(!$absensiHariIni->jam_pulang)
                            <form action="{{ route('siswa.absensi.pulang') }}" method="POST">
                                @csrf
                                <button class="bg-green-700 text-white px-6 py-3 rounded-lg font-bold">
                                    Check-out Sekarang
                                </button>
                            </form>
                        @else
                            <span class="bg-green-100 text-green-800 px-5 py-3 rounded-lg font-bold">
                                Absensi Hari Ini Selesai
                            </span>
                        @endif
                    </div>
                </section>

                <section class="bg-white rounded-2xl border p-6">
                    <h3 class="text-lg font-bold mb-5">Riwayat Absensi</h3>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-[#F5F7FB]">
                                <tr>
                                    <th class="p-3">Tanggal</th>
                                    <th class="p-3">Jam Masuk</th>
                                    <th class="p-3">Jam Pulang</th>
                                    <th class="p-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayat as $item)
                                    <tr class="border-b">
                                        <td class="p-3">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                                        <td class="p-3">{{ $item->jam_masuk ? substr($item->jam_masuk, 0, 5) : '-' }}</td>
                                        <td class="p-3">{{ $item->jam_pulang ? substr($item->jam_pulang, 0, 5) : '-' }}</td>
                                        <td class="p-3">
                                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-bold">
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="p-5 text-center text-gray-500">Belum ada riwayat absensi.</td>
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
