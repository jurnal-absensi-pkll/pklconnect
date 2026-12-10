
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Siswa - PKLConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #F5F7FB;
        }
        h1, h2, h3, .brand {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="min-h-screen text-[#172B4D]">
    <div class="min-h-screen lg:flex">
        <aside class="hidden lg:flex lg:w-[260px] lg:flex-col lg:justify-between bg-white border-r border-[#DFE2EC] p-4">
            <div>
                <a href="{{ route('siswa.dashboard') }}" class="flex items-center gap-3 px-2 pt-1 mb-9">
                    <div class="w-9 h-9 rounded-lg bg-[#172B4D] flex items-center justify-center text-white font-extrabold">P</div>
                    <div>
                        <div class="brand text-base font-extrabold">PKLConnect</div>
                        <div class="text-[11px] font-bold text-[#42474F]">Portal Siswa</div>
                    </div>
                </a>

                <nav class="space-y-1">
                    <a href="{{ route('siswa.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold text-[#42474F] hover:bg-[#F5F7FB]">
                        <span>▦</span> Dashboard
                    </a>
                    <a href="{{ route('siswa.absensi') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold text-[#42474F] hover:bg-[#F5F7FB]">
                        <span>◷</span> Absensi
                    </a>
                    <a href="{{ route('siswa.jurnal') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold text-[#42474F] hover:bg-[#F5F7FB]">
                        <span>▤</span> Jurnal Harian
                    </a>
                    <a href="{{ route('siswa.riwayat-jurnal') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold text-[#42474F] hover:bg-[#F5F7FB]">
                        <span>◫</span> Riwayat Jurnal
                    </a>
                    <a href="{{ route('siswa.notifikasi') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold text-[#42474F] hover:bg-[#F5F7FB]">
                        <span>♧</span> Notifikasi
                    </a>
                    <a href="{{ route('siswa.profil') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-[#DCE7F2] text-sm font-bold text-[#172B4D]">
                        <span>◎</span> Profil
                    </a>
                </nav>
            </div>

            <div class="border-t border-[#DFE2EC] pt-4">
                <div class="flex items-center gap-3 px-2 py-2">
                    <div class="w-9 h-9 rounded-full bg-[#DCE7F2] flex items-center justify-center font-bold text-sm">
                        {{ strtoupper(substr($siswa->nama, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs font-bold truncate">{{ $siswa->nama }}</div>
                        <div class="text-xs text-[#687386]">{{ $siswa->kelas }}</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-bold text-[#68000E] hover:bg-red-50">
                        <span>↪</span> Logout
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 min-w-0">
            <header class="bg-white border-b border-[#DFE2EC] px-5 md:px-8 py-5 flex items-center justify-between gap-4">
                <div>
                    <h1 class="text-lg font-extrabold">Profil Siswa &amp; Lokasi PKL</h1>
                    <p class="text-xs text-[#687386] mt-1">Informasi identitas, akademik, dan tempat pelaksanaan PKL</p>
                </div>
                <a href="{{ route('siswa.notifikasi') }}" class="bg-[#EDF2F9] text-[#172B4D] text-xs font-bold py-2.5 px-4 rounded-lg hover:bg-[#DCE7F2]">
                    Notifikasi
                </a>
            </header>

            <section class="max-w-6xl mx-auto px-4 md:px-8 py-8">
                <div class="bg-white rounded-2xl border border-[#DFE2EC] p-6 md:p-8 mb-6 shadow-sm">
                    <div class="flex flex-col md:flex-row md:items-center gap-5">
                        <div class="w-20 h-20 rounded-full border-2 border-[#DCE7F2] bg-[#EDF2F9] flex items-center justify-center text-3xl font-extrabold text-[#315B8A]">
                            {{ strtoupper(substr($siswa->nama, 0, 1)) }}
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <h2 class="text-2xl font-extrabold">{{ $siswa->nama }}</h2>
                                @if($siswa->status_akun === 'aktif')
                                    <span class="bg-[#E6F7EF] text-[#003822] text-[11px] font-bold px-2.5 py-1 rounded-full">Siswa PKL Aktif</span>
                                @else
                                    <span class="bg-red-100 text-red-700 text-[11px] font-bold px-2.5 py-1 rounded-full">Akun Nonaktif</span>
                                @endif
                            </div>
                            <p class="text-sm text-[#42474F]">
                                NISN: {{ $siswa->nisn }} • Kelas {{ $siswa->kelas }} • SMK Negeri 2 Kota Mojokerto
                            </p>
                            <p class="text-xs text-[#687386] mt-2">{{ $siswa->email ?: 'Email belum ditambahkan' }}</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                    <div class="bg-white p-6 rounded-xl border border-[#DFE2EC] shadow-sm">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 rounded-lg bg-[#DCE7F2] flex items-center justify-center text-lg">▤</div>
                            <h2 class="text-lg font-bold">Data Akademik Siswa</h2>
                        </div>

                        <div class="divide-y divide-[#EDF0F5]">
                            <div class="flex justify-between items-start gap-4 py-4">
                                <span class="text-xs text-[#687386]">NISN</span>
                                <span class="text-sm font-semibold text-right">{{ $siswa->nisn }}</span>
                            </div>
                            <div class="flex justify-between items-start gap-4 py-4">
                                <span class="text-xs text-[#687386]">Kelas</span>
                                <span class="text-sm font-semibold text-right">{{ $siswa->kelas }}</span>
                            </div>
                            <div class="flex justify-between items-start gap-4 py-4">
                                <span class="text-xs text-[#687386]">Kompetensi Keahlian</span>
                                <span class="text-sm font-semibold text-right">{{ $siswa->jurusan }}</span>
                            </div>
                            <div class="flex justify-between items-start gap-4 py-4">
                                <span class="text-xs text-[#687386]">Tahun Ajaran</span>
                                <span class="text-sm font-semibold text-right">{{ $tahunAjaran }}</span>
                            </div>
                            <div class="flex justify-between items-start gap-4 py-4">
                                <span class="text-xs text-[#687386]">Guru Pembimbing</span>
                                <span class="text-sm font-semibold text-right">{{ $penempatan->nama_guru ?? 'Belum ditentukan' }}</span>
                            </div>
                            <div class="flex justify-between items-start gap-4 py-4">
                                <span class="text-xs text-[#687386]">Jenis Kelamin</span>
                                <span class="text-sm font-semibold text-right">{{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl border border-[#DFE2EC] shadow-sm">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 rounded-lg bg-[#DCE7F2] flex items-center justify-center text-lg">⌖</div>
                            <h2 class="text-lg font-bold">Informasi Perusahaan PKL</h2>
                        </div>

                        @if($penempatan)
                            <div class="divide-y divide-[#EDF0F5]">
                                <div class="flex justify-between items-start gap-4 py-4">
                                    <span class="text-xs text-[#687386]">Nama Perusahaan</span>
                                    <span class="text-sm font-semibold text-right">{{ $penempatan->nama_perusahaan ?? 'Belum tersedia' }}</span>
                                </div>
                                <div class="flex justify-between items-start gap-4 py-4">
                                    <span class="text-xs text-[#687386]">Bidang Usaha</span>
                                    <span class="text-sm font-semibold text-right">{{ $penempatan->bidang_usaha ?? 'Belum tersedia' }}</span>
                                </div>
                                <div class="flex justify-between items-start gap-4 py-4">
                                    <span class="text-xs text-[#687386]">Pembimbing Lapangan</span>
                                    <span class="text-sm font-semibold text-right">{{ $penempatan->penanggung_jawab ?? 'Belum ditentukan' }}</span>
                                </div>
                                <div class="flex justify-between items-start gap-4 py-4">
                                    <span class="text-xs text-[#687386]">Periode PKL</span>
                                    <span class="text-sm font-semibold text-right">
                                        {{ $penempatan->tanggal_mulai ? \Carbon\Carbon::parse($penempatan->tanggal_mulai)->translatedFormat('d M Y') : '-' }}
                                        –
                                        {{ $penempatan->tanggal_selesai ? \Carbon\Carbon::parse($penempatan->tanggal_selesai)->translatedFormat('d M Y') : '-' }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-start gap-4 py-4">
                                    <span class="text-xs text-[#687386]">Status Penempatan</span>
                                    <span class="text-sm font-semibold text-right capitalize">{{ str_replace('_', ' ', $penempatan->status) }}</span>
                                </div>
                                <div class="py-4">
                                    <span class="text-xs text-[#687386]">Alamat Perusahaan</span>
                                    <p class="text-sm font-semibold mt-2 leading-6">{{ $penempatan->alamat_perusahaan ?? 'Alamat belum tersedia' }}</p>
                                </div>
                                <div class="flex justify-between items-start gap-4 py-4">
                                    <span class="text-xs text-[#687386]">Nomor Perusahaan</span>
                                    <span class="text-sm font-semibold text-right">{{ $penempatan->no_hp_perusahaan ?? '-' }}</span>
                                </div>
                            </div>
                        @else
                            <div class="py-12 text-center">
                                <div class="text-4xl mb-3">⌖</div>
                                <h3 class="font-bold">Belum Ada Penempatan PKL</h3>
                                <p class="text-sm text-[#687386] mt-2 leading-6">
                                    Informasi perusahaan dan pembimbing lapangan akan muncul setelah Admin menetapkan penempatan PKL kamu.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="bg-white border border-[#DFE2EC] rounded-xl p-6 mt-6 shadow-sm">
                    <h2 class="text-base font-bold mb-4">Informasi Kontak Siswa</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <p class="text-xs text-[#687386] mb-1">Nomor Handphone</p>
                            <p class="text-sm font-semibold">{{ $siswa->no_hp ?: 'Belum ditambahkan' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-[#687386] mb-1">Alamat</p>
                            <p class="text-sm font-semibold">{{ $siswa->alamat ?: 'Belum ditambahkan' }}</p>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
