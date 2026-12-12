
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru | PKLConnect</title>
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

        <div class="flex items-center gap-3 mb-10">
            <div class="w-10 h-10 bg-[#172B4D] rounded-xl flex items-center justify-center text-white font-bold text-lg">
                P
            </div>
            <div>
                <h1 class="font-bold text-base">PKLConnect</h1>
                <p class="text-xs text-gray-500">Portal Guru</p>
            </div>
        </div>

        <nav class="space-y-1">

            <a href="{{ route('guru.dashboard') }}"
               class="flex items-center gap-3 bg-[#DCE7F2] text-[#172B4D] font-bold p-3 rounded-lg">
                <span>▦</span> Dashboard
            </a>

            <a href="{{ url('/guru/data-siswa') }}"
               class="flex items-center gap-3 text-gray-600 font-semibold p-3 rounded-lg hover:bg-gray-100">
                <span>▤</span> Data Siswa
            </a>

            <a href="{{ url('/guru/verifikasi-jurnal') }}"
               class="flex items-center justify-between text-gray-600 font-semibold p-3 rounded-lg hover:bg-gray-100">
                <span class="flex items-center gap-3">
                    <span>◷</span> Verifikasi Jurnal
                </span>
                @if(($jurnalMenunggu ?? 0) > 0)
                    <span class="bg-amber-100 text-amber-800 text-xs font-bold px-2 py-1 rounded-full">
                        {{ $jurnalMenunggu }}
                    </span>
                @endif
            </a>

            <a href="{{ url('/guru/rekap-absensi') }}"
               class="flex items-center gap-3 text-gray-600 font-semibold p-3 rounded-lg hover:bg-gray-100">
                <span>◴</span> Rekap Absensi
            </a>

            <a href="{{ url('/guru/rekap-jurnal') }}"
               class="flex items-center gap-3 text-gray-600 font-semibold p-3 rounded-lg hover:bg-gray-100">
                <span>▧</span> Rekap Jurnal
            </a>

            <a href="{{ route('guru.notifikasi') }}"
               class="flex items-center justify-between text-gray-600 font-semibold p-3 rounded-lg hover:bg-gray-100">
                <span class="flex items-center gap-3">
                    <span>♢</span> Notifikasi
                </span>

                @if(($totalBelumDibaca ?? 0) > 0)
                    <span class="bg-red-100 text-red-700 text-xs font-bold px-2 py-1 rounded-full">
                        {{ $totalBelumDibaca }}
                    </span>
                @endif
            </a>

        </nav>

        <div class="mt-auto pt-10">
            <div class="flex items-center gap-3 p-2 mb-3">
                <div class="w-9 h-9 rounded-full bg-[#DCE7F2] flex items-center justify-center font-bold">
                    {{ strtoupper(substr($namaGuru ?? 'G', 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold truncate">{{ $namaGuru }}</p>
                    <p class="text-xs text-gray-500">Guru Pembimbing</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full text-left p-3 text-sm font-bold text-red-800 hover:bg-red-50 rounded-lg">
                    ↪ Logout
                </button>
            </form>
        </div>

    </aside>

    <main class="flex-1 min-w-0">

        <header class="bg-white border-b border-[#DFE2EC] px-5 md:px-8 py-4 flex flex-wrap justify-between items-center gap-3">
            <div>
                <h2 class="text-lg font-bold">Dashboard Guru Pembimbing</h2>
                <p class="text-xs text-gray-500">
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }} • SMK Negeri 2 Kota Mojokerto
                </p>
            </div>

            <a href="{{ url('/guru/verifikasi-jurnal') }}"
               class="bg-[#315B8A] text-white text-xs font-bold px-4 py-3 rounded-lg">
                Periksa Jurnal ({{ $jurnalMenunggu }})
            </a>
        </header>

        <div class="p-5 md:p-8 space-y-6">

            <section class="bg-white border border-[#DFE2EC] rounded-2xl p-6 flex flex-wrap justify-between items-center gap-5">

                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-full bg-[#DCE7F2] flex items-center justify-center text-xl font-bold">
                        {{ strtoupper(substr($namaGuru ?? 'G', 0, 1)) }}
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold">
                            Selamat datang, {{ $namaGuru }}
                        </h1>
                        <p class="text-sm text-gray-500 mt-1">
                            Guru Pembimbing PKL
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ url('/guru/rekap-absensi') }}"
                       class="border border-[#DFE2EC] text-[#172B4D] text-sm font-bold px-4 py-3 rounded-lg">
                        Rekap Absensi
                    </a>
                </div>

            </section>

            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                <div class="bg-white border border-[#DFE2EC] rounded-xl p-6">
                    <p class="text-xs font-bold text-gray-500 mb-5">Total Siswa Bimbingan</p>
                    <h3 class="text-3xl font-bold">{{ $totalSiswa }} Siswa</h3>
                    <p class="text-xs text-gray-500 mt-2">
                        Tersebar di {{ $totalPerusahaan }} perusahaan mitra
                    </p>
                </div>

                <div class="bg-white border border-[#DFE2EC] rounded-xl p-6">
                    <p class="text-xs font-bold text-gray-500 mb-5">Siswa Hadir Hari Ini</p>
                    <h3 class="text-3xl font-bold">
                        {{ $siswaHadir }} / {{ $totalSiswa }}
                    </h3>
                    <p class="text-xs text-gray-500 mt-2">
                        {{ $siswaIzinSakit }} Izin atau Sakit
                    </p>
                </div>

                <div class="bg-white border border-[#DFE2EC] rounded-xl p-6">
                    <p class="text-xs font-bold text-gray-500 mb-5">Jurnal Menunggu Verifikasi</p>
                    <h3 class="text-3xl font-bold">{{ $jurnalMenunggu }}</h3>
                    <a href="{{ url('/guru/verifikasi-jurnal') }}"
                       class="text-xs font-bold text-[#315B8A] mt-3 inline-block">
                        Verifikasi sekarang →
                    </a>
                </div>

                <div class="bg-white border border-[#DFE2EC] rounded-xl p-6">
                    <p class="text-xs font-bold text-gray-500 mb-5">Jurnal Disetujui</p>
                    <h3 class="text-3xl font-bold">{{ $jurnalDisetujui }}</h3>
                    <p class="text-xs text-gray-500 mt-2">
                        {{ $persentasePersetujuan }}% tingkat persetujuan
                    </p>
                </div>

            </section>

            <section class="grid grid-cols-1 xl:grid-cols-[1.5fr_0.8fr] gap-6">

                <div class="bg-white border border-[#DFE2EC] rounded-xl overflow-hidden">

                    <div class="p-6 flex flex-wrap justify-between items-center gap-3">
                        <div>
                            <h3 class="text-lg font-bold">Pemantauan Siswa Hari Ini</h3>
                            <p class="text-xs text-gray-500 mt-1">
                                Ringkasan status absensi dan progres jurnal siswa bimbingan
                            </p>
                        </div>

                        <a href="{{ url('/guru/data-siswa') }}"
                           class="text-xs font-bold text-[#315B8A]">
                            Lihat Semua →
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[650px] text-left">
                            <thead>
                                <tr class="bg-[#EDF1FB] text-xs text-[#172B4D]">
                                    <th class="p-4">Nama Siswa</th>
                                    <th class="p-4">Perusahaan PKL</th>
                                    <th class="p-4">Absensi</th>
                                    <th class="p-4">Total Jurnal</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">
                                @forelse($pemantauanSiswa as $item)
                                    @php
                                        $status = $item->status_absensi ?? 'belum';

                                        $statusClass = match($status) {
                                            'hadir' => 'bg-[#E6F7EF] text-green-800',
                                            'izin', 'sakit' => 'bg-amber-100 text-amber-800',
                                            'alpa' => 'bg-red-100 text-red-800',
                                            default => 'bg-gray-100 text-gray-600'
                                        };

                                        $statusLabel = match($status) {
                                            'hadir' => 'Hadir',
                                            'izin' => 'Izin',
                                            'sakit' => 'Sakit',
                                            'alpa' => 'Tidak Hadir',
                                            default => 'Belum Absen'
                                        };
                                    @endphp

                                    <tr class="text-sm">
                                        <td class="p-4">
                                            <p class="font-semibold">{{ $item->nama }}</p>
                                            <p class="text-xs text-gray-500">{{ $item->kelas }}</p>
                                        </td>

                                        <td class="p-4 text-gray-600">
                                            {{ $item->nama_perusahaan ?? '-' }}
                                        </td>

                                        <td class="p-4">
                                            <span class="text-xs font-bold px-2.5 py-1.5 rounded-full {{ $statusClass }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>

                                        <td class="p-4 font-semibold">
                                            {{ $item->total_jurnal }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="p-10 text-center text-sm text-gray-500">
                                            Belum ada siswa yang ditugaskan kepada kamu.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>

                <div class="bg-white border border-[#DFE2EC] rounded-xl p-6">

                    <h3 class="text-lg font-bold mb-5">Aktivitas Siswa Terbaru</h3>

                    <div class="space-y-5">

                        @forelse($aktivitasTerbaru as $aktivitas)
                            <div class="flex gap-3">
                                <div class="w-2.5 h-2.5 mt-1.5 rounded-full bg-amber-500 shrink-0"></div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold">
                                        {{ $aktivitas->nama }} mengirim jurnal
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $aktivitas->judul }}
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        {{ \Carbon\Carbon::parse($aktivitas->created_at)->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">
                                Belum ada aktivitas jurnal terbaru.
                            </p>
                        @endforelse

                    </div>

                </div>

            </section>

        </div>
    </main>
</div>
</body>
</html>
