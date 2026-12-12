
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa PKL - PKLConnect</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { box-sizing: border-box; }
        body { margin:0; background:#F5F7FB; color:#172B4D; font-family:Inter,sans-serif; }
        .heading { font-family:'Plus Jakarta Sans',sans-serif; }
        .sidebar {
            width:260px; min-width:260px; min-height:100vh;
            background:white; border-right:1px solid #DFE2EC;
            padding:20px 16px; display:flex; flex-direction:column;
            justify-content:space-between;
        }
        .nav-link {
            display:flex; align-items:center; gap:12px;
            padding:11px 12px; border-radius:8px;
            color:#42474F; font-size:13px; font-weight:600;
            text-decoration:none;
        }
        .nav-link:hover { background:#F5F7FB; }
        .nav-link.active { background:#DCE7F2; color:#172B4D; }
        .card {
            background:white; border:1px solid #DFE2EC;
            border-radius:12px; padding:20px;
        }
        .metric {
            background:white; border:1px solid #DFE2EC;
            border-radius:12px; padding:18px;
        }
        table { width:100%; border-collapse:collapse; min-width:550px; }
        th {
            background:#EDF1FB; color:#172B4D;
            font-size:11px; text-align:left; padding:13px;
        }
        td {
            border-top:1px solid #EDF0F5;
            padding:13px; font-size:12px; color:#42474F;
        }
        .table-wrap { overflow-x:auto; }
        @media(max-width:850px) {
            .sidebar { width:220px; min-width:220px; }
        }
        @media(max-width:650px) {
            .layout { display:block !important; }
            .sidebar { width:100%; min-height:auto; border-right:0; }
            .sidebar-bottom { display:none; }
            .content { padding:18px !important; }
            .metrics { grid-template-columns:repeat(2,minmax(0,1fr)) !important; }
        }
    </style>
</head>
<body>

<div class="layout flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div>
            <div class="flex items-center gap-3 px-2 mb-8">
                <div class="w-10 h-10 rounded-xl bg-[#172B4D] flex items-center justify-center text-white font-bold">
                    P
                </div>
                <div>
                    <h1 class="heading font-extrabold">PKLConnect</h1>
                    <p class="text-[11px] text-gray-500">Portal Guru</p>
                </div>
            </div>

            <nav class="space-y-1">
                <a href="{{ route('guru.dashboard') }}" class="nav-link">
                    <span>▦</span> Dashboard
                </a>
                <a href="{{ route('guru.data-siswa') }}" class="nav-link active">
                    <span>♙</span> Data Siswa
                </a>
                <a href="{{ url('/guru/verifikasi-jurnal') }}" class="nav-link">
                    <span>▤</span> Verifikasi Jurnal
                    <span class="bg-amber-100 text-amber-900 text-[10px] px-2 py-1 rounded-full">6</span>
                </a>
                <a href="{{ url('/guru/rekap-absensi') }}" class="nav-link">
                    <span>▣</span> Rekap Absensi
                </a>
                <a href="{{ url('/guru/rekap-jurnal') }}" class="nav-link">
                    <span>▤</span> Rekap Jurnal
                </a>
                <a href="{{ url('/guru/laporan') }}" class="nav-link">
                    <span>▧</span> Laporan
                </a>
            </nav>
        </div>

        <div class="sidebar-bottom border-t border-[#EDF0F5] pt-4">
            <div class="flex items-center gap-3 px-2 mb-4">
                <div class="w-9 h-9 rounded-full bg-[#DCE7F2] flex items-center justify-center font-bold">
                    {{ strtoupper(substr(Auth::user()->nama ?? 'G', 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold truncate">{{ Auth::user()->nama ?? 'Guru Pembimbing' }}</p>
                    <p class="text-xs text-gray-500">Guru Pembimbing</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="nav-link w-full text-left text-red-800" type="submit">
                    ↪ Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="flex-1 min-w-0">

        <header class="bg-white border-b border-[#DFE2EC] px-7 py-5">
            <a href="{{ route('guru.data-siswa') }}"
               class="text-xs font-semibold text-[#315B8A] hover:underline">
                ← Kembali
            </a>
            <h2 class="heading text-xl font-extrabold mt-3">Detail Siswa PKL</h2>
            <p class="text-xs text-gray-500 mt-1">
                Informasi lengkap dan pemantauan aktivitas siswa bimbingan
            </p>
        </header>

        <section class="content p-7 space-y-5">

            <!-- PROFIL SISWA -->
            <div class="card">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-2xl bg-[#DCE7F2] flex items-center justify-center text-2xl font-bold text-[#172B4D]">
                            {{ strtoupper(substr($siswa->nama, 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="heading text-xl font-extrabold">
                                {{ $siswa->nama }}
                            </h3>
                            <span class="inline-block mt-2 bg-[#E6F7EF] text-[#087443] text-[11px] font-bold px-3 py-1 rounded-full">
                                @if($siswa->tanggal_mulai && $siswa->tanggal_selesai)
                                    Siswa PKL
                                @else
                                    Data Penempatan PKL
                                @endif
                            </span>
                            <p class="text-xs text-gray-500 mt-2">
                                NISN: {{ $siswa->nisn }}
                                • Kelas {{ $siswa->kelas }}
                            </p>
                        </div>
                    </div>

                    <a href="{{ url('/guru/verifikasi-jurnal') }}"
                       class="bg-[#172B4D] text-white rounded-lg px-4 py-2.5 text-xs font-bold hover:bg-[#315B8A]">
                        Verifikasi Jurnal
                    </a>
                </div>

                @if($siswa->email)
                    <p class="text-xs text-gray-500 mt-5">
                        ✉ {{ $siswa->email }}
                    </p>
                @endif

                <div class="border-t border-[#EDF0F5] mt-5 pt-5 grid md:grid-cols-2 gap-5">
                    <div>
                        <p class="text-[11px] text-gray-500 mb-1">Perusahaan Tempat PKL</p>
                        <p class="font-bold text-sm">{{ $siswa->nama_perusahaan ?? '-' }}</p>
                        <p class="text-xs text-gray-500 mt-2">
                            Pembimbing Lapangan:
                            {{ $siswa->penanggung_jawab ?? '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-[11px] text-gray-500 mb-1">Periode PKL</p>
                        <p class="font-bold text-sm">
                            {{ $siswa->tanggal_mulai ? \Carbon\Carbon::parse($siswa->tanggal_mulai)->translatedFormat('d M Y') : '-' }}
                            –
                            {{ $siswa->tanggal_selesai ? \Carbon\Carbon::parse($siswa->tanggal_selesai)->translatedFormat('d M Y') : '-' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- RINGKASAN -->
            <div class="metrics grid grid-cols-4 gap-4">

                <div class="metric">
                    <p class="text-xs text-gray-500">Tingkat Kehadiran</p>
                    <h3 class="heading text-2xl font-extrabold mt-3">
                        {{ number_format($persentaseKehadiran, 1, ',', '.') }}%
                    </h3>
                    <p class="text-[11px] text-gray-500 mt-2">
                        {{ $totalHadir }} Hadir dari {{ $totalAbsensi }} catatan
                    </p>
                </div>

                <div class="metric">
                    <p class="text-xs text-gray-500">Progres Jurnal</p>
                    <h3 class="heading text-2xl font-extrabold mt-3">
                        {{ $totalJurnal }} / 30
                    </h3>
                    <p class="text-[11px] text-gray-500 mt-2">
                        {{ min(round(($totalJurnal / 30) * 100), 100) }}% target tercapai
                    </p>
                </div>

                <div class="metric">
                    <p class="text-xs text-gray-500">Jurnal Disetujui</p>
                    <h3 class="heading text-2xl font-extrabold text-[#22A06B] mt-3">
                        {{ $jurnalDisetujui }}
                    </h3>
                    <p class="text-[11px] text-gray-500 mt-2">
                        Jurnal yang telah disetujui
                    </p>
                </div>

                <div class="metric">
                    <p class="text-xs text-gray-500">Menunggu / Revisi</p>
                    <h3 class="heading text-2xl font-extrabold text-amber-600 mt-3">
                        {{ $jurnalMenunggu + $jurnalRevisi }}
                    </h3>
                    <p class="text-[11px] text-gray-500 mt-2">
                        {{ $jurnalMenunggu }} menunggu • {{ $jurnalRevisi }} revisi
                    </p>
                </div>

            </div>

            <!-- RIWAYAT JURNAL -->
            <div class="card">
                <div class="flex justify-between items-center mb-5">
                    <div>
                        <h3 class="heading font-extrabold text-base">Riwayat Pengiriman Jurnal</h3>
                        <p class="text-xs text-gray-500 mt-1">Aktivitas jurnal terbaru siswa</p>
                    </div>
                    <a href="{{ url('/guru/verifikasi-jurnal') }}"
                       class="text-xs font-bold text-[#315B8A]">
                        Lihat Jurnal →
                    </a>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Judul Aktivitas</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatJurnal as $jurnal)
                                @php
                                    $statusJurnal = [
                                        'draft' => 'Draft',
                                        'dikirim' => 'Dikirim',
                                        'revisi_dudi' => 'Revisi',
                                        'menunggu_guru' => 'Menunggu',
                                        'revisi_guru' => 'Revisi',
                                        'disetujui' => 'Disetujui',
                                    ];
                                    $statusWarna = $jurnal->status === 'disetujui'
                                        ? 'bg-green-100 text-green-800'
                                        : (str_contains($jurnal->status, 'revisi')
                                            ? 'bg-red-100 text-red-800'
                                            : 'bg-amber-100 text-amber-800');
                                @endphp
                                <tr>
                                    <td>
                                        {{ \Carbon\Carbon::parse($jurnal->tanggal)->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="font-semibold text-[#172B4D]">
                                        {{ $jurnal->judul }}
                                    </td>
                                    <td>
                                        <span class="rounded-full px-3 py-1 text-[10px] font-bold {{ $statusWarna }}">
                                            {{ $statusJurnal[$jurnal->status] ?? ucfirst($jurnal->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-8 text-gray-500">
                                        Belum ada riwayat jurnal.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- RIWAYAT ABSENSI -->
            <div class="card">
                <div class="mb-5">
                    <h3 class="heading font-extrabold text-base">Riwayat Absensi Terbaru</h3>
                    <p class="text-xs text-gray-500 mt-1">Catatan kehadiran siswa</p>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Masuk / Pulang</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatAbsensi as $absen)
                                @php
                                    $warnaAbsensi = $absen->status === 'hadir'
                                        ? 'bg-green-100 text-green-800'
                                        : (in_array($absen->status, ['izin', 'sakit'])
                                            ? 'bg-amber-100 text-amber-800'
                                            : 'bg-red-100 text-red-800');
                                @endphp
                                <tr>
                                    <td>
                                        {{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('d M Y') }}
                                    </td>
                                    <td>
                                        {{ $absen->jam_masuk ? \Carbon\Carbon::parse($absen->jam_masuk)->format('H:i') : '—' }}
                                        –
                                        {{ $absen->jam_pulang ? \Carbon\Carbon::parse($absen->jam_pulang)->format('H:i') : '—' }}
                                    </td>
                                    <td>
                                        <span class="rounded-full px-3 py-1 text-[10px] font-bold {{ $warnaAbsensi }}">
                                            {{ ucfirst($absen->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-8 text-gray-500">
                                        Belum ada riwayat absensi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </section>
    </main>
</div>

</body>
</html>
