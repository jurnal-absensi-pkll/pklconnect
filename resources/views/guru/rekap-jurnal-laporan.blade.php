
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Jurnal & Laporan | PKLConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3 { font-family: 'Plus Jakarta Sans', sans-serif; }

        @media print {
            body { background: white !important; }
            aside, header, .no-print { display: none !important; }
            main { padding: 0 !important; }
            .print-area { border: 1px solid #ddd !important; }
        }
    </style>
</head>

<body class="bg-[#F5F7FB] text-[#172B4D]">

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="w-[260px] bg-white border-r border-[#DFE2EC] min-h-screen flex flex-col justify-between shrink-0 no-print">

        <div>
            <div class="flex items-center gap-3 p-6">
                <div class="w-10 h-10 rounded-xl bg-[#172B4D] text-white flex items-center justify-center font-bold">
                    P
                </div>
                <div>
                    <h2 class="font-extrabold">PKLConnect</h2>
                    <p class="text-xs text-gray-500">Portal Guru</p>
                </div>
            </div>

            <nav class="px-4 space-y-2">

                <a href="{{ route('guru.dashboard') }}"
                    class="block px-4 py-3 rounded-lg text-sm font-semibold text-gray-600 hover:bg-[#F5F7FB]">
                    ▦ Dashboard
                </a>

                <a href="{{ route('guru.data-siswa') }}"
                    class="block px-4 py-3 rounded-lg text-sm font-semibold text-gray-600 hover:bg-[#F5F7FB]">
                    ♧ Data Siswa
                </a>

                <a href="{{ route('guru.verifikasi-jurnal') }}"
                    class="block px-4 py-3 rounded-lg text-sm font-semibold text-gray-600 hover:bg-[#F5F7FB]">
                    ▤ Verifikasi Jurnal
                </a>

                <a href="{{ route('guru.rekap-absensi') }}"
                    class="block px-4 py-3 rounded-lg text-sm font-semibold text-gray-600 hover:bg-[#F5F7FB]">
                    ◷ Rekap Absensi
                </a>

                <a href="{{ route('guru.rekap-jurnal') }}"
                    class="block px-4 py-3 rounded-lg text-sm font-bold bg-[#DCE7F2] text-[#172B4D]">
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
                <button type="submit"
                    class="w-full text-left px-3 py-3 text-sm font-bold text-red-700 hover:bg-red-50 rounded-lg">
                    ↪ Logout
                </button>
            </form>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0">

        <header class="bg-white border-b border-[#DFE2EC] px-8 py-5 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-extrabold">Rekap Jurnal & Laporan PKL</h1>
                <p class="text-xs text-gray-500 mt-1">
                    Ringkasan capaian jurnal dan pratinjau laporan resmi
                </p>
            </div>

            <button onclick="window.print()"
                class="no-print px-4 py-2.5 rounded-lg bg-[#315B8A] text-white text-sm font-bold hover:bg-[#172B4D]">
                ↓ Ekspor PDF
            </button>
        </header>


        <div class="p-8">

            <!-- STATISTIK -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">

                <div class="bg-white p-6 rounded-xl border border-[#DFE2EC] shadow-sm">
                    <p class="text-xs text-gray-500 font-bold">Total Jurnal Terkirim</p>
                    <h2 class="text-3xl font-extrabold mt-2">
                        {{ $totalJurnalTerkirim }}
                    </h2>
                    <p class="text-xs text-gray-500 mt-2">
                        Seluruh jurnal yang sudah dikirim siswa
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl border border-[#DFE2EC] shadow-sm">
                    <p class="text-xs text-gray-500 font-bold">Jurnal Disetujui</p>
                    <h2 class="text-3xl font-extrabold text-green-700 mt-2">
                        {{ $totalJurnalDisetujui }}
                    </h2>
                    <p class="text-xs text-green-700 mt-2">
                        {{ $persentasePersetujuan }}% terverifikasi
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl border border-[#DFE2EC] shadow-sm">
                    <p class="text-xs text-gray-500 font-bold">Menunggu & Revisi</p>
                    <h2 class="text-3xl font-extrabold text-amber-600 mt-2">
                        {{ $totalMenungguRevisi }}
                    </h2>
                    <p class="text-xs text-amber-700 mt-2">
                        Jurnal yang masih perlu ditindaklanjuti
                    </p>
                </div>

            </div>


            <!-- REKAP PER SISWA -->
            <section class="bg-white rounded-xl border border-[#DFE2EC] shadow-sm overflow-hidden mb-6">

                <div class="p-6">
                    <h2 class="text-lg font-extrabold">
                        Rekapitulasi Jurnal per Siswa
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Ringkasan pengiriman dan persetujuan jurnal setiap siswa
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">

                        <thead class="bg-[#EDF1FB] text-[#172B4D]">
                            <tr>
                                <th class="px-5 py-4 text-xs font-bold">Nama Siswa</th>
                                <th class="px-5 py-4 text-xs font-bold text-center">Total Terkirim</th>
                                <th class="px-5 py-4 text-xs font-bold text-center">Disetujui</th>
                                <th class="px-5 py-4 text-xs font-bold text-center">Menunggu / Revisi</th>
                                <th class="px-5 py-4 text-xs font-bold">Ringkasan Aktivitas Utama</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#DFE2EC]">

                            @forelse($rekap as $item)

                                <tr class="hover:bg-[#F5F7FB]">

                                    <td class="px-5 py-4">
                                        <p class="font-bold">{{ $item->nama }}</p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ $item->kelas }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4 text-center font-semibold">
                                        {{ $item->total_terkirim }}
                                    </td>

                                    <td class="px-5 py-4 text-center font-semibold text-green-700">
                                        {{ $item->total_disetujui }}
                                    </td>

                                    <td class="px-5 py-4 text-center font-semibold text-amber-700">
                                        {{ $item->total_menunggu_revisi }}
                                    </td>

                                    <td class="px-5 py-4 text-xs text-gray-600 min-w-[250px]">
                                        {{ $item->aktivitas_utama ?? 'Belum ada aktivitas jurnal' }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center text-gray-500">
                                        Belum ada data jurnal siswa.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

                <div class="px-6 py-4 border-t border-[#DFE2EC] text-xs text-gray-500">
                    Total {{ $jumlahSiswa }} siswa dalam rekapitulasi.
                </div>

            </section>


            <!-- PRATINJAU LAPORAN RESMI -->
            <section class="bg-white p-6 md:p-8 rounded-2xl border border-[#DFE2EC] shadow-sm print-area">

                <div class="flex flex-wrap justify-between items-start gap-4 pb-5 border-b border-[#DFE2EC]">
                    <div>
                        <h2 class="text-lg font-extrabold">
                            Pratinjau Dokumen Laporan Resmi
                        </h2>
                        <p class="text-xs text-gray-500 mt-1">
                            Format ringkasan rekapitulasi kegiatan PKL
                        </p>
                    </div>

                    <button onclick="window.print()"
                        class="no-print px-4 py-2 rounded-lg bg-[#315B8A] text-white text-xs font-bold">
                        ↓ Ekspor PDF
                    </button>
                </div>


                <div class="bg-[#F5F7FB] p-5 md:p-8 rounded-xl border border-[#DFE2EC] mt-5">

                    <div class="text-center mb-7">
                        <h3 class="text-base md:text-lg font-extrabold">
                            LAPORAN REKAPITULASI PRAKTIK KERJA LAPANGAN (PKL)
                        </h3>

                        <p class="text-xs text-gray-600 mt-2">
                            PKLCONNECT • REKAPITULASI KEGIATAN PRAKTIK KERJA LAPANGAN
                        </p>

                        <p class="text-xs text-gray-600 mt-1">
                            Guru Pembimbing: {{ Auth::user()->nama }}
                        </p>

                        <p class="text-xs text-gray-600 mt-1">
                            Tanggal laporan: {{ now()->translatedFormat('d F Y') }}
                        </p>
                    </div>


                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        <div class="bg-white p-4 rounded-lg border border-[#DFE2EC] text-center">
                            <p class="text-xs text-gray-500">Jumlah Siswa</p>
                            <h3 class="text-xl font-extrabold mt-2">
                                {{ $jumlahSiswa }} Siswa
                            </h3>
                        </div>

                        <div class="bg-white p-4 rounded-lg border border-[#DFE2EC] text-center">
                            <p class="text-xs text-gray-500">Rata-rata Kehadiran</p>
                            <h3 class="text-xl font-extrabold mt-2">
                                {{ $rataKehadiran }}%
                            </h3>
                        </div>

                        <div class="bg-white p-4 rounded-lg border border-[#DFE2EC] text-center">
                            <p class="text-xs text-gray-500">Ketuntasan Jurnal</p>
                            <h3 class="text-xl font-extrabold mt-2">
                                {{ $persentasePersetujuan }}%
                            </h3>
                        </div>

                    </div>


                    <div class="mt-7">
                        <h3 class="font-bold text-sm mb-3">
                            Ringkasan Hasil Kegiatan
                        </h3>

                        <p class="text-xs text-gray-700 leading-6">
                            Berdasarkan data yang tercatat pada sistem PKLConnect,
                            terdapat {{ $jumlahSiswa }} siswa yang berada dalam
                            bimbingan {{ Auth::user()->nama }}.
                            Total jurnal yang telah dikirim sebanyak
                            {{ $totalJurnalTerkirim }} jurnal, dengan
                            {{ $totalJurnalDisetujui }} jurnal telah disetujui
                            dan {{ $totalMenungguRevisi }} jurnal masih menunggu
                            proses verifikasi atau revisi.
                        </p>
                    </div>


                    <div class="mt-10 flex justify-end">
                        <div class="text-center min-w-[200px]">
                            <p class="text-xs text-gray-600">
                                Guru Pembimbing,
                            </p>

                            <div class="h-16"></div>

                            <p class="text-sm font-bold underline">
                                {{ Auth::user()->nama }}
                            </p>
                        </div>
                    </div>

                </div>
            </section>

        </div>
    </main>

</div>

</body>
</html>
