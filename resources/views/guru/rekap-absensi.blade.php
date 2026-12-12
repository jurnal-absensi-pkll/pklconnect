
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absensi | PKLConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3 { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media print {
            aside, .no-print, header { display: none !important; }
            main { padding: 0 !important; }
            body { background: white !important; }
        }
    </style>
</head>

<body class="bg-[#F5F7FB] text-[#172B4D]">

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="w-[260px] bg-white border-r border-[#DFE2EC] min-h-screen flex flex-col justify-between shrink-0 no-print">

        <div>
            <div class="flex items-center gap-3 p-6">
                <div class="w-10 h-10 rounded-xl bg-[#172B4D] text-white flex items-center justify-center font-bold">P</div>
                <div>
                    <h2 class="font-extrabold">PKLConnect</h2>
                    <p class="text-xs text-gray-500">Portal Guru</p>
                </div>
            </div>

            <nav class="px-4 space-y-2">
                <a href="{{ route('guru.dashboard') }}" class="block px-4 py-3 rounded-lg text-sm font-semibold text-gray-600 hover:bg-[#F5F7FB]">
                    ▦ Dashboard
                </a>

                <a href="{{ route('guru.data-siswa') }}" class="block px-4 py-3 rounded-lg text-sm font-semibold text-gray-600 hover:bg-[#F5F7FB]">
                    ♧ Data Siswa
                </a>

                <a href="{{ route('guru.verifikasi-jurnal') }}" class="block px-4 py-3 rounded-lg text-sm font-semibold text-gray-600 hover:bg-[#F5F7FB]">
                    ▤ Verifikasi Jurnal
                </a>

                <a href="{{ route('guru.rekap-absensi') }}" class="block px-4 py-3 rounded-lg text-sm font-bold bg-[#DCE7F2] text-[#172B4D]">
                    ◷ Rekap Absensi
                </a>

                <a href="{{ url('/guru/rekap-jurnal') }}" class="block px-4 py-3 rounded-lg text-sm font-semibold text-gray-600 hover:bg-[#F5F7FB]">
                    ▧ Rekap Jurnal
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-[#DFE2EC]">
            <div class="flex items-center gap-3 px-2 py-3">
                <div class="w-10 h-10 rounded-full bg-[#DCE7F2] flex items-center justify-center font-bold">
                    {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold truncate">{{ Auth::user()->nama }}</p>
                    <p class="text-xs text-gray-500">Guru Pembimbing</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full text-left px-3 py-3 text-sm font-bold text-red-700 hover:bg-red-50 rounded-lg">
                    ↪ Logout
                </button>
            </form>
        </div>
    </aside>


    <!-- MAIN -->
    <main class="flex-1 min-w-0">

        <header class="bg-white border-b border-[#DFE2EC] px-8 py-5">
            <h1 class="text-xl font-extrabold">Rekap Absensi Siswa</h1>
            <p class="text-xs text-gray-500 mt-1">
                Statistik kehadiran dan ekspor laporan bulanan
            </p>
        </header>

        <div class="p-8">

            <!-- JUDUL DAN TOMBOL -->
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="font-extrabold text-lg">Ringkasan Kehadiran</h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Data berdasarkan periode yang dipilih
                    </p>
                </div>

                <div class="flex gap-2 no-print">
                    <button onclick="window.print()"
                        class="px-4 py-2.5 rounded-lg border border-[#DFE2EC] bg-white text-sm font-bold hover:bg-gray-50">
                        Cetak Laporan
                    </button>

                    <button onclick="window.print()"
                        class="px-4 py-2.5 rounded-lg bg-[#315B8A] text-white text-sm font-bold hover:bg-[#172B4D]">
                        Unduh PDF
                    </button>
                </div>
            </div>


            <!-- STATISTIK -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-7">

                <div class="bg-white rounded-xl border border-[#DFE2EC] p-5 shadow-sm">
                    <p class="text-xs text-gray-500 font-semibold">Rata-rata Kehadiran</p>
                    <h3 class="text-3xl font-extrabold text-[#315B8A] mt-3">
                        {{ $rataKehadiran }}%
                    </h3>
                    <p class="text-xs text-gray-500 mt-2">
                        Dari seluruh absensi tercatat
                    </p>
                </div>

                <div class="bg-white rounded-xl border border-[#DFE2EC] p-5 shadow-sm">
                    <p class="text-xs text-gray-500 font-semibold">Total Hadir</p>
                    <h3 class="text-3xl font-extrabold text-green-600 mt-3">
                        {{ $totalHadir }}
                    </h3>
                    <p class="text-xs text-gray-500 mt-2">
                        Hari siswa tercatat
                    </p>
                </div>

                <div class="bg-white rounded-xl border border-[#DFE2EC] p-5 shadow-sm">
                    <p class="text-xs text-gray-500 font-semibold">Terlambat</p>
                    <h3 class="text-3xl font-extrabold text-amber-500 mt-3">
                        {{ $totalTerlambat }}
                    </h3>
                    <p class="text-xs text-gray-500 mt-2">
                        Status terlambat belum tersedia
                    </p>
                </div>

                <div class="bg-white rounded-xl border border-[#DFE2EC] p-5 shadow-sm">
                    <p class="text-xs text-gray-500 font-semibold">Izin / Tidak Hadir</p>
                    <h3 class="text-3xl font-extrabold text-red-500 mt-3">
                        {{ $totalTidakHadir }}
                    </h3>
                    <p class="text-xs text-gray-500 mt-2">
                        Izin, sakit, dan alpa
                    </p>
                </div>

            </div>


            <!-- FILTER -->
            <form action="{{ route('guru.rekap-absensi') }}" method="GET"
                class="bg-white rounded-xl border border-[#DFE2EC] p-5 shadow-sm mb-6 no-print">

                <h3 class="font-bold mb-4">Filter Data Absensi</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <div>
                        <label class="text-xs font-bold text-gray-600 block mb-2">
                            Pilih Siswa
                        </label>

                        <select name="siswa"
                            class="w-full border border-[#DFE2EC] rounded-lg px-3 py-3 text-sm bg-white">
                            <option value="">Semua Siswa ({{ $daftarSiswa->count() }})</option>

                            @foreach($daftarSiswa as $siswa)
                                <option value="{{ $siswa->id }}"
                                    {{ (string)$siswaTerpilih === (string)$siswa->id ? 'selected' : '' }}>
                                    {{ $siswa->nama }} - {{ $siswa->kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-gray-600 block mb-2">
                            Dari Tanggal
                        </label>
                        <input type="date" name="dari_tanggal"
                            value="{{ $tanggalMulai }}"
                            class="w-full border border-[#DFE2EC] rounded-lg px-3 py-3 text-sm">
                    </div>

                    <div>
                        <label class="text-xs font-bold text-gray-600 block mb-2">
                            Sampai Tanggal
                        </label>
                        <input type="date" name="sampai_tanggal"
                            value="{{ $tanggalSelesai }}"
                            class="w-full border border-[#DFE2EC] rounded-lg px-3 py-3 text-sm">
                    </div>

                </div>

                <div class="flex justify-end gap-2 mt-4">
                    <a href="{{ route('guru.rekap-absensi') }}"
                        class="px-4 py-2.5 rounded-lg border border-[#DFE2EC] text-sm font-bold">
                        Reset
                    </a>

                    <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-[#315B8A] text-white text-sm font-bold">
                        Terapkan Filter
                    </button>
                </div>
            </form>


            <!-- TABEL -->
            <section class="bg-white rounded-xl border border-[#DFE2EC] shadow-sm overflow-hidden">

                <div class="p-5 border-b border-[#DFE2EC]">
                    <h3 class="font-extrabold">Rekapitulasi Kehadiran per Siswa</h3>
                    <p class="text-xs text-gray-500 mt-1">
                        Periode {{ \Carbon\Carbon::parse($tanggalMulai)->translatedFormat('d F Y') }}
                        sampai {{ \Carbon\Carbon::parse($tanggalSelesai)->translatedFormat('d F Y') }}
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-[#F5F7FB] text-xs text-gray-600">
                            <tr>
                                <th class="px-5 py-4">Nama Siswa</th>
                                <th class="px-5 py-4">Kelas</th>
                                <th class="px-5 py-4 text-center">Hadir</th>
                                <th class="px-5 py-4 text-center">Terlambat</th>
                                <th class="px-5 py-4 text-center">Tidak Hadir</th>
                                <th class="px-5 py-4 text-center">Persentase</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#DFE2EC]">

                            @forelse($rekap as $item)

                                @php
                                    $persentase = $item->total_absensi > 0
                                        ? round(($item->total_hadir / $item->total_absensi) * 100, 1)
                                        : 0;
                                @endphp

                                <tr class="hover:bg-[#F5F7FB]">
                                    <td class="px-5 py-4 font-bold">
                                        {{ $item->nama }}
                                    </td>

                                    <td class="px-5 py-4 text-gray-600">
                                        {{ $item->kelas }}
                                    </td>

                                    <td class="px-5 py-4 text-center text-green-700 font-bold">
                                        {{ $item->total_hadir }} hari
                                    </td>

                                    <td class="px-5 py-4 text-center text-amber-600 font-bold">
                                        {{ $item->total_terlambat }} hari
                                    </td>

                                    <td class="px-5 py-4 text-center text-red-600 font-bold">
                                        {{ $item->total_tidak_hadir }} hari
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        <div class="font-extrabold text-[#315B8A]">
                                            {{ $persentase }}%
                                        </div>

                                        <div class="w-24 h-1.5 bg-gray-200 rounded-full mt-2 mx-auto overflow-hidden">
                                            <div class="h-full bg-[#6C9BCF] rounded-full"
                                                style="width: {{ $persentase }}%">
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="px-5 py-12 text-center text-gray-500">
                                        Belum ada data absensi pada periode ini.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                <div class="p-5 border-t border-[#DFE2EC] text-xs text-gray-500">
                    Total {{ $jumlahSiswa }} siswa dalam rekapitulasi.
                </div>

            </section>

        </div>
    </main>

</div>

</body>
</html>
