
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - PKLConnect</title>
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

        <!-- SIDEBAR -->
        <aside class="w-full md:w-[260px] bg-white border-r border-[#DFE2EC] p-5 flex flex-col md:min-h-screen">

            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 bg-[#172B4D] rounded-xl flex items-center justify-center text-white font-bold">P</div>
                <div>
                    <h1 class="font-bold text-base">PKLConnect</h1>
                    <p class="text-xs text-gray-500">Portal Siswa</p>
                </div>
            </div>

            <nav class="space-y-2">

                <a href="{{ route('siswa.dashboard') }}"
                   class="flex items-center gap-3 bg-[#DCE7F2] text-[#172B4D] font-bold p-3 rounded-lg">
                    <span>▦</span> Dashboard
                </a>

                <a href="{{ route('siswa.absensi') }}"
                   class="flex items-center gap-3 text-gray-600 p-3 rounded-lg hover:bg-gray-100">
                    <span>◷</span> Absensi
                </a>

                <a href="{{ route('siswa.jurnal') }}"
                   class="flex items-center gap-3 text-gray-600 p-3 rounded-lg hover:bg-gray-100">
                    <span>▤</span> Jurnal Harian
                </a>

                <a href="{{ route('siswa.riwayat-jurnal') }}"
                   class="flex items-center gap-3 text-gray-600 p-3 rounded-lg hover:bg-gray-100">
                    <span>◴</span> Riwayat Jurnal
                </a>

                <!-- NOTIFIKASI -->
                <a href="{{ route('siswa.notifikasi') }}"
                   class="flex items-center justify-between text-gray-600 p-3 rounded-lg hover:bg-gray-100">

                    <span class="flex items-center gap-3">
                        <span>♧</span> Notifikasi
                    </span>

                    @if(isset($totalBelumDibaca) && $totalBelumDibaca > 0)
                        <span class="rounded-full bg-[#315B8A] text-white text-[11px] font-bold px-2 py-0.5">
                            {{ $totalBelumDibaca }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('siswa.profil') }}"
                   class="flex items-center gap-3 text-gray-600 p-3 rounded-lg hover:bg-gray-100">
                    <span>◎</span> Profil
                </a>

            </nav>

            <div class="mt-auto pt-8">

                <div class="flex items-center gap-3 p-2 mb-3">
                    <div class="w-10 h-10 rounded-full bg-[#DCE7F2] flex items-center justify-center font-bold">
                        {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                    </div>

                    <div class="min-w-0">
                        <p class="text-sm font-bold truncate">{{ Auth::user()->nama }}</p>
                        <p class="text-xs text-gray-500">{{ $siswa->kelas }}</p>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full text-left p-3 text-sm font-bold text-red-700 hover:bg-red-50 rounded-lg">
                        ↪ Logout
                    </button>
                </form>

            </div>
        </aside>

        <!-- KONTEN DASHBOARD -->
        <main class="flex-1 min-w-0">

            <header class="bg-white border-b border-[#DFE2EC] px-5 md:px-8 py-4 flex flex-wrap justify-between items-center gap-3">
                <div>
                    <h2 class="text-lg font-bold">Dashboard Siswa</h2>
                    <p class="text-xs text-gray-500">Rabu, 9 Desember 2026</p>
                </div>

                <div class="flex items-center gap-3">
                    <span class="bg-[#E6F7EF] text-green-800 text-xs font-bold px-3 py-2 rounded-full">
                        ● PKL Aktif • Minggu ke-10
                    </span>

                    <a href="{{ url('/siswa/jurnal') }}"
                       class="bg-[#315B8A] text-white text-sm font-bold px-4 py-2.5 rounded-lg">
                        + Tulis Jurnal
                    </a>
                </div>
            </header>

            <div class="p-5 md:p-8 space-y-6">

                <section class="bg-white border border-[#DFE2EC] rounded-2xl p-6 flex flex-wrap justify-between items-center gap-5">
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold mb-2">
                            Selamat datang kembali, Raka Pratama
                        </h1>
                        <p class="text-sm text-gray-500">
                            NISN: 0074829104 • Kelas XII RPL 1 • SMKN 2 Bandung
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <a href="{{ url('/siswa/absensi') }}"
                           class="bg-[#315B8A] text-white text-sm font-bold px-4 py-3 rounded-lg">
                            Absensi Hari Ini
                        </a>

                        <a href="{{ url('/siswa/riwayat-jurnal') }}"
                           class="border border-[#DFE2EC] text-sm font-bold px-4 py-3 rounded-lg">
                            Riwayat Jurnal
                        </a>
                    </div>
                </section>

                <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                    <div class="bg-white border border-[#DFE2EC] rounded-xl p-6">
                        <p class="text-xs font-bold text-gray-500 mb-5">Status Absensi Hari Ini</p>
                        <span class="bg-[#E6F7EF] text-green-800 text-xs font-bold px-3 py-1.5 rounded-full">
                            Sudah Check-in
                        </span>
                        <h3 class="text-xl font-bold mt-4">07:55 WIB</h3>
                        <p class="text-xs text-gray-500 mt-1">Check-out tersedia mulai 16:30 WIB</p>
                    </div>

                    <div class="bg-white border border-[#DFE2EC] rounded-xl p-6">
                        <p class="text-xs font-bold text-gray-500 mb-5">Rekap Kehadiran</p>
                        <h3 class="text-3xl font-bold">96.7%</h3>
                        <p class="text-xs text-gray-500 mt-2">46 Hadir • 1 Terlambat • 0 Alfa</p>
                    </div>

                    <div class="bg-white border border-[#DFE2EC] rounded-xl p-6">
                        <p class="text-xs font-bold text-gray-500 mb-5">Total Jurnal Terkirim</p>
                        <h3 class="text-3xl font-bold">28</h3>
                        <p class="text-xs text-gray-500 mt-2">25 Disetujui • 2 Menunggu • 1 Revisi</p>
                    </div>

                    <div class="bg-white border border-[#DFE2EC] rounded-xl p-6">
                        <p class="text-xs font-bold text-gray-500 mb-5">Perlu Perhatian</p>
                        <h3 class="text-xl font-bold">1 Jurnal Perlu Revisi</h3>
                        <a href="{{ url('/siswa/riwayat-jurnal') }}"
                           class="text-xs font-bold text-[#315B8A] mt-3 inline-block">
                            Lihat catatan pembimbing →
                        </a>
                    </div>

                </section>

                <section class="grid grid-cols-1 xl:grid-cols-[0.9fr_1.4fr] gap-6">

                    <div class="space-y-4">

                        <div class="bg-white border border-[#DFE2EC] rounded-xl p-6">
                            <p class="text-xs font-bold text-[#315B8A] mb-2">
                                Tempat Praktik Kerja Lapangan
                            </p>

                            <h3 class="text-lg font-bold">PT Nusantara Digital Media</h3>
                            <p class="text-xs text-gray-500">Divisi Pengembangan Aplikasi Web</p>

                            <div class="border-t border-gray-100 mt-5 pt-4 space-y-3 text-xs">

                                <div class="flex justify-between gap-3">
                                    <span class="text-gray-500">Alamat</span>
                                    <span class="text-right">Jl. Diponegoro No. 48, Bandung</span>
                                </div>

                                <div class="flex justify-between gap-3">
                                    <span class="text-gray-500">Pembimbing Lapangan</span>
                                    <span class="text-right">Budi Santoso, S.Kom</span>
                                </div>

                                <div class="flex justify-between gap-3">
                                    <span class="text-gray-500">Guru Pembimbing</span>
                                    <span class="text-right">Siti Rahmawati, M.Pd</span>
                                </div>

                                <div class="flex justify-between gap-3">
                                    <span class="text-gray-500">Periode PKL</span>
                                    <span class="text-right">1 Okt 2026 – 31 Mar 2027</span>
                                </div>

                            </div>
                        </div>

                        <div class="bg-white border border-[#DFE2EC] rounded-xl p-6">
                            <h3 class="font-bold mb-4">Aksi Cepat</h3>

                            <div class="grid grid-cols-2 gap-3">

                                <a href="{{ url('/siswa/absensi') }}"
                                   class="bg-[#F5F7FB] border border-[#DFE2EC] rounded-lg p-4">
                                    <span class="text-xl">◷</span>
                                    <p class="text-xs font-bold mt-2">Check-out Sore</p>
                                </a>

                                <a href="{{ url('/siswa/jurnal') }}"
                                   class="bg-[#F5F7FB] border border-[#DFE2EC] rounded-lg p-4">
                                    <span class="text-xl">▤</span>
                                    <p class="text-xs font-bold mt-2">Unggah Jurnal Baru</p>
                                </a>

                            </div>
                        </div>

                    </div>

                    <div class="bg-white border border-[#DFE2EC] rounded-xl p-6">

                        <div class="mb-5">
                            <h3 class="text-lg font-bold">Aktivitas Jurnal Terbaru</h3>
                            <p class="text-xs text-gray-500">
                                Pantau status verifikasi dari Ibu Siti Rahmawati, M.Pd
                            </p>
                        </div>

                        <div class="divide-y divide-gray-100">

                            <div class="py-4 flex flex-wrap justify-between items-center gap-3">
                                <div>
                                    <h4 class="text-sm font-bold">Integrasi API Autentikasi Login Siswa</h4>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Selasa, 8 Desember 2026 • Dokumentasi terlampir
                                    </p>
                                </div>
                                <span class="bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1.5 rounded-full">
                                    Menunggu
                                </span>
                            </div>

                            <div class="py-4 flex flex-wrap justify-between items-center gap-3">
                                <div>
                                    <h4 class="text-sm font-bold">Perancangan Skema Database Absensi PKL</h4>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Senin, 7 Desember 2026 • Catatan: Tambahkan relasi tabel kelas
                                    </p>
                                </div>
                                <span class="bg-red-100 text-red-800 text-xs font-bold px-3 py-1.5 rounded-full">
                                    Revisi
                                </span>
                            </div>

                            <div class="py-4 flex flex-wrap justify-between items-center gap-3">
                                <div>
                                    <h4 class="text-sm font-bold">Pembuatan Komponen Tabel Responsif Tailwind</h4>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Jumat, 4 Desember 2026 • Disetujui guru pembimbing
                                    </p>
                                </div>
                                <span class="bg-[#E6F7EF] text-green-800 text-xs font-bold px-3 py-1.5 rounded-full">
                                    Disetujui
                                </span>
                            </div>

                            <div class="py-4 flex flex-wrap justify-between items-center gap-3">
                                <div>
                                    <h4 class="text-sm font-bold">Pengujian Endpoint REST API dengan Postman</h4>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Kamis, 3 Desember 2026 • Disetujui guru pembimbing
                                    </p>
                                </div>
                                <span class="bg-[#E6F7EF] text-green-800 text-xs font-bold px-3 py-1.5 rounded-full">
                                    Disetujui
                                </span>
                            </div>

                        </div>

                        <a href="{{ url('/siswa/riwayat-jurnal') }}"
                           class="text-sm font-bold text-[#315B8A] mt-4 inline-block">
                            Lihat Semua →
                        </a>

                    </div>

                </section>

            </div>
        </main>
    </div>
</body>
</html>
