
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - PKLConnect</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #F5F7FB;
            color: #172B4D;
        }
        .heading { font-family: 'Plus Jakarta Sans', sans-serif; }
        .sidebar {
            width: 260px;
            min-width: 260px;
            background: #fff;
            border-right: 1px solid #DFE2EC;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px 16px;
        }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 12px;
            border-radius: 8px;
            color: #42474F;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }
        .nav-link:hover { background: #F5F7FB; }
        .nav-link.active {
            background: #DCE7F2;
            color: #172B4D;
        }
        .main-content { min-width: 0; flex: 1; }
        .table-wrap { overflow-x: auto; }
        table { min-width: 850px; width: 100%; border-collapse: collapse; }
        th {
            background: #EDF1FB;
            color: #172B4D;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            padding: 15px 16px;
            white-space: nowrap;
        }
        td {
            padding: 15px 16px;
            border-top: 1px solid #EDF0F5;
            font-size: 13px;
            color: #42474F;
            white-space: nowrap;
        }
        tr:hover td { background: #FAFBFD; }
        .filter-input {
            width: 100%;
            border: 1px solid #DFE2EC;
            background: #F5F7FB;
            border-radius: 8px;
            padding: 10px 12px;
            outline: none;
            color: #172B4D;
            font-size: 13px;
        }
        .filter-input:focus {
            border-color: #6C9BCF;
            box-shadow: 0 0 0 3px #DCE7F2;
        }
        @media(max-width: 900px) {
            .sidebar { width: 220px; min-width: 220px; }
        }
        @media(max-width: 650px) {
            .layout { display: block !important; }
            .sidebar {
                width: 100%;
                min-height: auto;
                border-right: 0;
                border-bottom: 1px solid #DFE2EC;
            }
            .sidebar-bottom { display: none; }
            .main-content { width: 100%; }
            .page-content { padding: 20px 14px !important; }
            .filter-grid { grid-template-columns: 1fr !important; }
        }
    </style>
</head>

<body>
<div class="layout flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div>
            <div class="flex items-center gap-3 px-2 mb-8">
                <div class="w-10 h-10 rounded-xl bg-[#172B4D] flex items-center justify-center text-white font-bold heading">
                    P
                </div>
                <div>
                    <h1 class="heading font-extrabold text-base text-[#172B4D]">PKLConnect</h1>
                    <p class="text-[11px] text-[#42474F] font-semibold">Portal Guru</p>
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
                    <span>▤</span>
                    <span class="flex-1">Verifikasi Jurnal</span>
                    <span class="bg-amber-100 text-amber-900 text-[10px] px-2 py-1 rounded-full">6</span>
                </a>

                <a href="{{ url('/guru/rekap-absensi') }}" class="nav-link">
                    <span>▣</span> Rekap Absensi
                </a>

                <a href="{{ url('/guru/rekap-jurnal') }}" class="nav-link">
                    <span>▤</span> Rekap Jurnal
                </a>
            </nav>
        </div>

        <div class="sidebar-bottom border-t border-[#EDF0F5] pt-4">
            <div class="flex items-center gap-3 px-2 mb-4">
                <div class="w-9 h-9 rounded-full bg-[#DCE7F2] flex items-center justify-center font-bold text-[#172B4D]">
                    {{ strtoupper(substr(Auth::user()->nama ?? 'G', 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-[#172B4D] truncate">
                        {{ Auth::user()->nama ?? 'Guru Pembimbing' }}
                    </p>
                    <p class="text-xs text-[#42474F]">Guru Pembimbing</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link w-full text-left text-red-800">
                    <span>↪</span> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- HEADER -->
        <header class="bg-white px-8 py-5 border-b border-[#DFE2EC]">
            <h2 class="heading text-lg font-extrabold text-[#172B4D]">
                Pemantauan Data Siswa PKL
            </h2>
            <p class="text-xs text-[#42474F] mt-1">
                Kelola dan pantau progres siswa bimbingan
            </p>
        </header>

        <section class="page-content p-8">

            <!-- FILTER -->
            <form action="{{ route('guru.data-siswa') }}" method="GET"
                  class="bg-white border border-[#DFE2EC] rounded-xl p-5 mb-6 shadow-sm">

                <div class="filter-grid grid grid-cols-3 gap-4">

                    <div>
                        <label class="block text-xs font-bold text-[#172B4D] mb-2">
                            Cari Siswa atau NISN
                        </label>
                        <input
                            type="text"
                            name="cari"
                            value="{{ request('cari') }}"
                            placeholder="Masukkan nama atau NISN..."
                            class="filter-input">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#172B4D] mb-2">
                            Filter Kelas
                        </label>
                        <select name="kelas" class="filter-input">
                            <option value="">Semua Kelas</option>
                            @foreach($kelasList as $kelas)
                                <option value="{{ $kelas }}"
                                    {{ request('kelas') == $kelas ? 'selected' : '' }}>
                                    {{ $kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#172B4D] mb-2">
                            Filter Perusahaan PKL
                        </label>
                        <select name="perusahaan" class="filter-input">
                            <option value="">Semua Perusahaan</option>
                            @foreach($perusahaanList as $perusahaan)
                                <option value="{{ $perusahaan->id }}"
                                    {{ request('perusahaan') == $perusahaan->id ? 'selected' : '' }}>
                                    {{ $perusahaan->nama_perusahaan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="flex justify-end gap-2 mt-4">
                    <a href="{{ route('guru.data-siswa') }}"
                       class="px-4 py-2 rounded-lg border border-[#DFE2EC] text-xs font-bold text-[#42474F]">
                        Reset
                    </a>
                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-[#172B4D] text-white text-xs font-bold hover:bg-[#315B8A]">
                        Terapkan Filter
                    </button>
                </div>
            </form>

            <!-- TABLE -->
            <div class="bg-white rounded-xl border border-[#DFE2EC] shadow-sm overflow-hidden">

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Siswa</th>
                                <th>NISN</th>
                                <th>Perusahaan PKL</th>
                                <th>Status Kehadiran</th>
                                <th>Progres Jurnal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($dataSiswa as $siswa)
                                @php
                                    $jumlahJurnal = min((int) $siswa->total_jurnal, 30);
                                    $persentase = round(($jumlahJurnal / 30) * 100);

                                    $status = $siswa->status_absensi;
                                    $jamMasuk = $siswa->jam_masuk
                                        ? \Carbon\Carbon::parse($siswa->jam_masuk)->format('H:i')
                                        : null;

                                    if ($status === 'hadir') {
                                        $labelStatus = 'Hadir' . ($jamMasuk ? ' (' . $jamMasuk . ')' : '');
                                        $statusClass = 'bg-[#E6F7EF] text-[#003822]';
                                    } elseif ($status === 'izin') {
                                        $labelStatus = 'Izin';
                                        $statusClass = 'bg-amber-100 text-amber-900';
                                    } elseif ($status === 'sakit') {
                                        $labelStatus = 'Sakit';
                                        $statusClass = 'bg-amber-100 text-amber-900';
                                    } elseif ($status === 'alpa') {
                                        $labelStatus = 'Tidak Hadir';
                                        $statusClass = 'bg-red-100 text-red-900';
                                    } else {
                                        $labelStatus = 'Belum Absen';
                                        $statusClass = 'bg-gray-100 text-gray-700';
                                    }
                                @endphp

                                <tr>
                                    <td>
                                        <div class="font-semibold text-[#172B4D]">
                                            {{ $siswa->nama }}
                                        </div>
                                        <div class="text-xs text-[#7B8494] mt-1">
                                            {{ $siswa->kelas }}
                                        </div>
                                    </td>

                                    <td>{{ $siswa->nisn }}</td>

                                    <td>
                                        {{ $siswa->nama_perusahaan ?? '-' }}
                                    </td>

                                    <td>
                                        <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-bold {{ $statusClass }}">
                                            {{ $labelStatus }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="font-semibold text-[#172B4D]">
                                            {{ $jumlahJurnal }}/30 ({{ $persentase }}%)
                                        </div>
                                    </td>

                                    <td>
                                        <a href="{{ route('guru.detail-siswa', $siswa->siswa_id) }}"
                                            class="inline-block bg-[#F5F7FB] border border-[#DFE2EC] rounded-lg px-3 py-2 text-xs font-bold text-[#172B4D] hover:bg-[#DCE7F2]">
                                                Detail Siswa
                                        </a>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-12">
                                        <div class="text-3xl mb-3">♙</div>
                                        <p class="font-bold text-[#172B4D]">
                                            Data siswa belum tersedia
                                        </p>
                                        <p class="text-xs text-[#7B8494] mt-1">
                                            Belum ada siswa bimbingan yang sesuai dengan pencarian.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                @if($dataSiswa->hasPages())
                    <div class="p-4 border-t border-[#EDF0F5]">
                        {{ $dataSiswa->links() }}
                    </div>
                @endif

            </div>

        </section>
    </main>
</div>
</body>
</html>
