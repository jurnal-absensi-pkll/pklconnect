
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Sekolah - PKLConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: system-ui; }

        @media print {
            .sidebar, .action-buttons { display: none !important; }
            .main-content { width: 100%; }
            body { background: white; }
        }
    </style>
</head>

<body>
<div class="flex flex-col bg-white min-h-screen">
    <div class="flex items-start self-stretch bg-white min-h-screen">

        <!-- SIDEBAR -->
        <div class="sidebar bg-white w-[260px] p-4 shrink-0">
            <div class="flex flex-col self-stretch mb-[567px] gap-6">

                <div class="flex items-center self-stretch pt-1 pl-2 gap-2.5">
                    <img src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/u7pjzifa_expires_30_days.png"
                         class="w-9 h-9 rounded-lg object-fill">
                    <div class="flex-1">
                        <div class="text-[#172B4D] text-base font-bold">PKLConnect</div>
                        <div class="text-[#42474F] text-[11px] font-bold">Admin Sekolah</div>
                    </div>
                </div>

                <div class="flex flex-col self-stretch gap-1">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center self-stretch py-2.5 rounded-lg">
                        <img src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/6i3eiuym_expires_30_days.png" class="w-[18px] h-[18px] mx-3 rounded-lg object-fill">
                        <span class="text-[#42474F] text-sm font-bold">Dashboard</span>
                    </a>

                    <a href="{{ route('admin.siswa') }}" class="flex items-center self-stretch py-2.5 rounded-lg">
                        <img src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/yslaoic9_expires_30_days.png" class="w-[18px] h-[18px] mx-3 rounded-lg object-fill">
                        <span class="text-[#42474F] text-sm font-bold">Data Siswa</span>
                    </a>

                    <a href="{{ route('admin.guru') }}" class="flex items-center self-stretch py-2.5 rounded-lg">
                        <img src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/gmj6kw5u_expires_30_days.png" class="w-[18px] h-[18px] mx-3 rounded-lg object-fill">
                        <span class="text-[#42474F] text-sm font-bold">Data Guru</span>
                    </a>

                    <a href="{{ route('admin.dudi') }}" class="flex items-center self-stretch py-2.5 rounded-lg">
                        <img src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/o50vikj7_expires_30_days.png" class="w-[18px] h-[18px] mx-3 rounded-lg object-fill">
                        <span class="text-[#42474F] text-sm font-bold">Perusahaan PKL</span>
                    </a>

                    <a href="{{ route('admin.penempatan') }}" class="flex items-center self-stretch py-2.5 rounded-lg">
                        <img src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/sra9yriz_expires_30_days.png" class="w-[18px] h-[18px] mx-3 rounded-lg object-fill">
                        <span class="text-[#42474F] text-sm font-bold">Penempatan PKL</span>
                    </a>

                    <a href="{{ route('admin.laporan') }}" class="flex items-center self-stretch bg-[#DCE7F2] rounded-lg">
                        <img src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/3bjawfip_expires_30_days.png" class="w-[18px] h-[18px] mx-3 rounded-lg object-fill">
                        <span class="flex-1 text-[#172B4D] text-sm font-bold py-2.5">Laporan Sekolah</span>
                    </a>

                    <a href="{{ route('admin.pengaturan') }}" class="flex items-center self-stretch py-2.5 rounded-lg">
                        <img src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/tzrea4kv_expires_30_days.png" class="w-[18px] h-[18px] mx-3 rounded-lg object-fill">
                        <span class="text-[#42474F] text-sm font-bold">Pengaturan</span>
                    </a>
                </div>
            </div>

            <div class="flex items-center self-stretch pt-[27px] pb-2.5">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center text-[#68000E] text-sm font-bold">
                        <img src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/u630vwae_expires_30_days.png" class="w-[18px] h-[18px] mx-3 rounded-lg object-fill">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- KONTEN UTAMA -->
        <div class="main-content flex-1 min-w-0">

            <div class="flex flex-col items-center self-stretch bg-white py-[18px] pl-8">
                <span class="text-[#172B4D] text-lg font-bold">Pusat Laporan PKL Sekolah</span>
            </div>

            <div class="flex flex-col self-stretch pt-8 pb-20 px-8 gap-6">

                <!-- BARIS PERTAMA -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    <!-- LAPORAN KEHADIRAN -->
                    <div class="flex flex-col bg-white p-[25px] gap-4 rounded-xl border border-solid border-[#DFE2EC]"
                         style="box-shadow: 0px 1px 2px #0000000D">

                        <div class="flex flex-col self-stretch gap-1">
                            <span class="text-[#172B4D] text-lg font-bold">Laporan Kehadiran Siswa (Seluruh Sekolah)</span>
                            <span class="text-[#42474F] text-sm">Rekap persentase hadir, izin, sakit, dan tanpa keterangan seluruh peserta PKL.</span>
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-sm text-[#42474F]">
                            <div>Total Absensi: <b>{{ $totalAbsensi }}</b></div>
                            <div>Persentase Hadir: <b>{{ $persentaseHadir }}%</b></div>
                            <div>Hadir: <b>{{ $totalHadir }}</b></div>
                            <div>Izin: <b>{{ $totalIzin }}</b></div>
                            <div>Sakit: <b>{{ $totalSakit }}</b></div>
                            <div>Alpa: <b>{{ $totalAlpa }}</b></div>
                        </div>

                        <div class="action-buttons flex items-center gap-2">
                            <button onclick="window.print()" class="bg-transparent py-[9px] px-[17px] rounded-lg border border-solid border-[#DFE2EC]">
                                <span class="text-[#172B4D] text-xs font-bold">Cetak</span>
                            </button>
                            <button onclick="window.print()" class="bg-[#315B8A] py-2 px-4 rounded-lg">
                                <span class="text-white text-xs font-bold">Ekspor PDF</span>
                            </button>
                        </div>
                    </div>

                    <!-- LAPORAN JURNAL -->
                    <div class="flex flex-col bg-white p-[25px] gap-4 rounded-xl border border-solid border-[#DFE2EC]"
                         style="box-shadow: 0px 1px 2px #0000000D">

                        <div class="flex flex-col self-stretch gap-1">
                            <span class="text-[#172B4D] text-lg font-bold">Laporan Jurnal Kegiatan PKL</span>
                            <span class="text-[#42474F] text-sm">Rekap jumlah jurnal terkirim, disetujui, menunggu verifikasi, dan revisi.</span>
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-sm text-[#42474F]">
                            <div>Total Jurnal: <b>{{ $totalJurnal }}</b></div>
                            <div>Draft: <b>{{ $jurnalDraft }}</b></div>
                            <div>Dikirim: <b>{{ $jurnalDikirim }}</b></div>
                            <div>Menunggu Guru: <b>{{ $jurnalMenunggu }}</b></div>
                            <div>Revisi: <b>{{ $jurnalRevisi }}</b></div>
                            <div>Disetujui: <b>{{ $jurnalDisetujui }}</b></div>
                        </div>

                        <div class="action-buttons flex items-center gap-2">
                            <button onclick="window.print()" class="bg-transparent py-[9px] px-[17px] rounded-lg border border-solid border-[#DFE2EC]">
                                <span class="text-[#172B4D] text-xs font-bold">Cetak</span>
                            </button>
                            <button onclick="window.print()" class="bg-[#315B8A] py-2 px-4 rounded-lg">
                                <span class="text-white text-xs font-bold">Ekspor PDF</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- BARIS KEDUA -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    <!-- LAPORAN PENEMPATAN -->
                    <div class="flex flex-col bg-white p-[25px] gap-4 rounded-xl border border-solid border-[#DFE2EC]"
                         style="box-shadow: 0px 1px 2px #0000000D">

                        <div class="flex flex-col self-stretch gap-1">
                            <span class="text-[#172B4D] text-lg font-bold">Laporan Penempatan Mitra Industri</span>
                            <span class="text-[#42474F] text-sm">Daftar pemetaan siswa di perusahaan mitra lengkap dengan periode magang.</span>
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-sm text-[#42474F]">
                            <div>Total Penempatan: <b>{{ $totalPenempatan }}</b></div>
                            <div>Direncanakan: <b>{{ $penempatanDirencanakan }}</b></div>
                            <div>Sedang Berjalan: <b>{{ $penempatanBerjalan }}</b></div>
                            <div>Selesai: <b>{{ $penempatanSelesai }}</b></div>
                        </div>

                        <div class="action-buttons flex items-center gap-2">
                            <button onclick="window.print()" class="bg-transparent py-[9px] px-[17px] rounded-lg border border-solid border-[#DFE2EC]">
                                <span class="text-[#172B4D] text-xs font-bold">Cetak</span>
                            </button>
                            <button onclick="window.print()" class="bg-[#315B8A] py-2 px-4 rounded-lg">
                                <span class="text-white text-xs font-bold">Ekspor PDF</span>
                            </button>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs text-[#42474F] border-collapse">
                                <thead>
                                    <tr class="border-b border-[#DFE2EC]">
                                        <th class="py-2">Siswa</th>
                                        <th class="py-2">Perusahaan</th>
                                        <th class="py-2">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($laporanPenempatan as $item)
                                        <tr class="border-b border-[#DFE2EC]">
                                            <td class="py-2">
                                                {{ $item->nama_siswa }}
                                                <br>{{ $item->kelas }}
                                            </td>
                                            <td class="py-2">{{ $item->nama_perusahaan }}</td>
                                            <td class="py-2">{{ ucfirst($item->status) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-3 text-center">Belum ada data penempatan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- LAPORAN SUPERVISI -->
                    <div class="flex flex-col bg-white p-[25px] gap-4 rounded-xl border border-solid border-[#DFE2EC]"
                         style="box-shadow: 0px 1px 2px #0000000D">

                        <div class="flex flex-col self-stretch gap-1">
                            <span class="text-[#172B4D] text-lg font-bold">Laporan Kinerja Supervisi Guru</span>
                            <span class="text-[#42474F] text-sm">Rekap penilaian siswa berdasarkan guru pembimbing.</span>
                        </div>

                        <div class="text-sm text-[#42474F]">
                            Total Guru Pembimbing: <b>{{ $totalGuru }}</b>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs text-[#42474F] border-collapse">
                                <thead>
                                    <tr class="border-b border-[#DFE2EC]">
                                        <th class="py-2">Guru</th>
                                        <th class="py-2">Jumlah Penilaian</th>
                                        <th class="py-2">Rata-rata Nilai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($laporanSupervisi as $item)
                                        <tr class="border-b border-[#DFE2EC]">
                                            <td class="py-2">{{ $item->nama_guru }}</td>
                                            <td class="py-2">{{ $item->jumlah_penilaian }}</td>
                                            <td class="py-2">{{ $item->rata_nilai_akhir ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-3 text-center">Belum ada data penilaian guru.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="action-buttons flex items-center gap-2">
                            <button onclick="window.print()" class="bg-transparent py-[9px] px-[17px] rounded-lg border border-solid border-[#DFE2EC]">
                                <span class="text-[#172B4D] text-xs font-bold">Cetak</span>
                            </button>
                            <button onclick="window.print()" class="bg-[#315B8A] py-2 px-4 rounded-lg">
                                <span class="text-white text-xs font-bold">Ekspor PDF</span>
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
