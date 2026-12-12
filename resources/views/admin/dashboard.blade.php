
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | PKLConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F5F7FB] text-[#172B4D]">

<div class="min-h-screen flex flex-col md:flex-row">

    <!-- SIDEBAR -->
    <aside class="w-full md:w-[255px] bg-white border-r border-[#E2E8F0] p-5 flex flex-col md:min-h-screen">

        <div class="flex items-center gap-3 mb-10">
            <div class="w-11 h-11 rounded-xl bg-[#172B4D] text-white flex items-center justify-center font-bold text-xl">P</div>
            <div>
                <h1 class="font-extrabold text-lg">PKLConnect</h1>
                <p class="text-xs text-gray-400">Admin Sekolah</p>
            </div>
        </div>

        <p class="text-[10px] font-bold tracking-widest text-gray-400 mb-3 px-3">MENU UTAMA</p>

        <nav class="space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[#172B4D] text-white font-semibold text-sm">
                <span>▦</span> Dashboard
            </a>

            <a href="{{ route('admin.siswa') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-100 text-sm font-semibold">
                <span>♙</span> Data Siswa
            </a>

            <a href="{{ route('admin.guru') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-100 text-sm font-semibold">
                <span>♧</span> Data Guru
            </a>

            <a href="{{ route('admin.dudi') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-100 text-sm font-semibold">
                <span>▣</span> Perusahaan PKL
            </a>

            <a href="{{ route('admin.penempatan') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-100 text-sm font-semibold">
                <span>⌖</span> Penempatan PKL
            </a>

            <a href="{{ route('admin.laporan') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-100 text-sm font-semibold">
                <span>▤</span> Laporan Sekolah
            </a>

            <a href="{{ route('admin.pengaturan') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-100 text-sm font-semibold">
                <span>⚙</span> Pengaturan
            </a>
        </nav>

        <div class="mt-auto pt-10">
            <div class="border-t border-gray-100 pt-5 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-[#DCE7F2] flex items-center justify-center font-bold">A</div>
                <div>
                    <p class="text-sm font-bold">Administrator</p>
                    <p class="text-xs text-gray-400">Admin Sekolah</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="mt-4">
                @csrf
                <button class="w-full text-left px-4 py-3 rounded-xl text-red-600 hover:bg-red-50 text-sm font-semibold">
                    ↪ Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0">

        <header class="bg-white border-b border-[#E2E8F0] px-6 md:px-8 py-5 flex justify-between items-center">
            <div>
                <h2 class="font-bold text-lg">Dashboard Admin</h2>
                <p class="text-xs text-gray-400 mt-1">SMK Negeri 2 Kota Mojokerto</p>
            </div>
            <div class="text-right">
                <p class="text-sm font-bold">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
                <p class="text-xs text-gray-400">Panel Administrasi</p>
            </div>
        </header>

        <div class="p-6 md:p-8 space-y-7">

            <div>
                <h1 class="text-2xl font-extrabold">Selamat Datang, Admin!</h1>
                <p class="text-sm text-gray-500 mt-1">Berikut ringkasan aktivitas PKL sekolah.</p>
            </div>

            <!-- STATISTIK -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-center">
                        <p class="text-sm text-gray-500 font-semibold">Total Siswa PKL</p>
                        <span class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center">♙</span>
                    </div>
                    <h2 class="text-3xl font-extrabold mt-5">{{ number_format($totalSiswa) }}</h2>
                    <p class="text-xs text-gray-400 mt-2">{{ number_format($siswaAktif) }} siswa aktif ditempatkan</p>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-center">
                        <p class="text-sm text-gray-500 font-semibold">Guru Pembimbing</p>
                        <span class="w-10 h-10 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center">♧</span>
                    </div>
                    <h2 class="text-3xl font-extrabold mt-5">{{ number_format($totalGuru) }}</h2>
                    <p class="text-xs text-gray-400 mt-2">Guru terdaftar</p>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-center">
                        <p class="text-sm text-gray-500 font-semibold">Perusahaan Mitra</p>
                        <span class="w-10 h-10 rounded-xl bg-orange-50 text-orange-700 flex items-center justify-center">▣</span>
                    </div>
                    <h2 class="text-3xl font-extrabold mt-5">{{ number_format($totalDudi) }}</h2>
                    <p class="text-xs text-gray-400 mt-2">Mitra terdaftar</p>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-center">
                        <p class="text-sm text-gray-500 font-semibold">Kehadiran Sekolah</p>
                        <span class="w-10 h-10 rounded-xl bg-green-50 text-green-700 flex items-center justify-center">✓</span>
                    </div>
                    <h2 class="text-3xl font-extrabold mt-5">{{ $persentaseKehadiran }}%</h2>
                    <p class="text-xs text-gray-400 mt-2">{{ $totalHadir }} siswa hadir hari ini</p>
                </div>

            </section>

            <!-- JURNAL -->
            <section class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm">
                <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
                    <div>
                        <h3 class="font-bold text-lg">Statistik Verifikasi Jurnal</h3>
                        <p class="text-xs text-gray-400 mt-1">Ringkasan jurnal seluruh jurusan</p>
                    </div>
                    <span class="text-xs bg-blue-50 text-blue-700 px-3 py-2 rounded-full font-bold">
                        {{ $totalJurnalStatistik }} Total Jurnal
                    </span>
                </div>

                <div class="space-y-5">
                    <div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="font-semibold">Disetujui</span>
                            <span class="font-bold">{{ $jurnalDisetujui }} ({{ $persenDisetujui }}%)</span>
                        </div>
                        <div class="h-3 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-green-500 rounded-full" style="width: {{ $persenDisetujui }}%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="font-semibold">Menunggu Verifikasi</span>
                            <span class="font-bold">{{ $jurnalMenunggu }} ({{ $persenMenunggu }}%)</span>
                        </div>
                        <div class="h-3 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-blue-500 rounded-full" style="width: {{ $persenMenunggu }}%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="font-semibold">Perlu Revisi</span>
                            <span class="font-bold">{{ $jurnalRevisi }} ({{ $persenRevisi }}%)</span>
                        </div>
                        <div class="h-3 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-orange-400 rounded-full" style="width: {{ $persenRevisi }}%"></div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- AKTIVITAS -->
            <section class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm">
                <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
                    <div>
                        <h3 class="font-bold text-lg">Aktivitas Sistem Terbaru</h3>
                        <p class="text-xs text-gray-400 mt-1">Aktivitas terbaru dalam sistem PKLConnect</p>
                    </div>
                    <a href="{{ route('admin.penempatan') }}" class="text-sm text-blue-700 font-bold hover:underline">
                        Atur Penempatan →
                    </a>
                </div>

                <div class="divide-y divide-gray-100">
                    @forelse($aktivitas as $item)
                        <div class="py-4 flex gap-4 items-start">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">●</div>
                            <div class="flex-1">
                                <h4 class="text-sm font-bold">{{ $item->judul }}</h4>
                                <p class="text-xs text-gray-500 mt-1">{{ $item->deskripsi }}</p>
                                <p class="text-[11px] text-gray-400 mt-2">
                                    {{ $item->waktu ? \Carbon\Carbon::parse($item->waktu)->diffForHumans() : '-' }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center">
                            <p class="text-sm font-semibold text-gray-500">Belum ada aktivitas sistem.</p>
                        </div>
                    @endforelse
                </div>
            </section>

        </div>
    </main>
</div>
</body>
</html>
