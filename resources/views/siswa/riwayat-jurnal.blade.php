
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Jurnal - PKLConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: system-ui, sans-serif;
        }
    </style>
</head>
<body class="bg-[#F5F7FB] text-[#172B4D]">
    <div class="min-h-screen flex flex-col md:flex-row">
        <aside class="w-full md:w-[260px] bg-white border-r border-[#DFE2EC] p-5 flex flex-col md:min-h-screen">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 rounded-lg bg-[#172B4D] text-white flex items-center justify-center font-bold">P</div>
                <div>
                    <h1 class="font-bold">PKLConnect</h1>
                    <p class="text-xs text-gray-500">Portal Siswa</p>
                </div>
            </div>

            <nav class="space-y-1">
                <a href="{{ route('siswa.dashboard') }}" class="block p-3 rounded-lg text-sm font-semibold hover:bg-gray-100">Dashboard</a>
                <a href="{{ route('siswa.absensi') }}" class="block p-3 rounded-lg text-sm font-semibold hover:bg-gray-100">Absensi</a>
                <a href="{{ route('siswa.jurnal') }}" class="block p-3 rounded-lg text-sm font-semibold hover:bg-gray-100">Jurnal Harian</a>
                <a href="{{ route('siswa.riwayat-jurnal') }}" class="flex justify-between items-center bg-[#DCE7F2] text-[#172B4D] p-3 rounded-lg text-sm font-bold">
                    <span>Riwayat Jurnal</span>
                    @if($totalRevisi > 0)
                        <span class="bg-amber-100 text-amber-900 text-xs px-2 py-0.5 rounded-full">{{ $totalRevisi }}</span>
                    @endif
                </a>
                <a href="{{ url('/siswa/profil') }}" class="block p-3 rounded-lg text-sm font-semibold hover:bg-gray-100">Profil</a>
            </nav>

            <div class="mt-auto pt-8">
                <div class="flex items-center gap-3 mb-3 p-2">
                    <div class="w-9 h-9 rounded-full bg-[#DCE7F2] flex items-center justify-center font-bold">
                        {{ strtoupper(substr(Auth::user()->nama ?? 'S', 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-xs font-bold">{{ Auth::user()->nama }}</p>
                        <p class="text-xs text-gray-500">{{ $siswa->kelas }}</p>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left p-3 rounded-lg text-sm font-bold text-red-700 hover:bg-red-50">Logout</button>
                </form>
            </div>
        </aside>

        <main class="flex-1 min-w-0">
            <header class="bg-white border-b border-[#DFE2EC] px-5 md:px-8 py-4 flex flex-wrap justify-between items-center gap-4">
                <div>
                    <h2 class="text-lg font-bold">Riwayat Jurnal PKL</h2>
                    <p class="text-xs text-gray-500">Pantau status verifikasi dan umpan balik guru</p>
                </div>
                <a href="{{ route('siswa.jurnal') }}" class="bg-[#315B8A] text-white text-xs font-bold py-2.5 px-4 rounded-lg">
                    + Tulis Jurnal
                </a>
            </header>

            <div class="p-5 md:p-8">
                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-5">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-5">{{ session('error') }}</div>
                @endif

                <section class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
                    <div class="bg-white border border-[#DFE2EC] rounded-xl p-4">
                        <p class="text-xs text-gray-500">Semua Jurnal</p>
                        <h3 class="text-2xl font-bold mt-2">{{ $totalJurnal }}</h3>
                    </div>
                    <div class="bg-white border border-[#DFE2EC] rounded-xl p-4">
                        <p class="text-xs text-gray-500">Disetujui</p>
                        <h3 class="text-2xl font-bold text-green-700 mt-2">{{ $totalDisetujui }}</h3>
                    </div>
                    <div class="bg-white border border-[#DFE2EC] rounded-xl p-4">
                        <p class="text-xs text-gray-500">Menunggu</p>
                        <h3 class="text-2xl font-bold text-amber-700 mt-2">{{ $totalMenunggu }}</h3>
                    </div>
                    <div class="bg-white border border-[#DFE2EC] rounded-xl p-4">
                        <p class="text-xs text-gray-500">Perlu Revisi</p>
                        <h3 class="text-2xl font-bold text-red-700 mt-2">{{ $totalRevisi }}</h3>
                    </div>
                </section>

                <div class="flex items-center gap-2 overflow-x-auto pb-4 mb-2">
                    <a href="{{ route('siswa.riwayat-jurnal', ['status' => 'semua']) }}"
                       class="shrink-0 py-2 px-4 rounded-full text-xs font-bold {{ $filter === 'semua' ? 'bg-[#315B8A] text-white' : 'bg-white border border-[#DFE2EC] text-[#172B4D]' }}">
                        Semua ({{ $totalJurnal }})
                    </a>

                    <a href="{{ route('siswa.riwayat-jurnal', ['status' => 'disetujui']) }}"
                       class="shrink-0 py-2 px-4 rounded-full text-xs font-bold {{ $filter === 'disetujui' ? 'bg-[#315B8A] text-white' : 'bg-white border border-[#DFE2EC] text-[#172B4D]' }}">
                        Disetujui ({{ $totalDisetujui }})
                    </a>

                    <a href="{{ route('siswa.riwayat-jurnal', ['status' => 'menunggu']) }}"
                       class="shrink-0 py-2 px-4 rounded-full text-xs font-bold {{ $filter === 'menunggu' ? 'bg-[#315B8A] text-white' : 'bg-white border border-[#DFE2EC] text-[#172B4D]' }}">
                        Menunggu ({{ $totalMenunggu }})
                    </a>

                    <a href="{{ route('siswa.riwayat-jurnal', ['status' => 'revisi']) }}"
                       class="shrink-0 py-2 px-4 rounded-full text-xs font-bold {{ $filter === 'revisi' ? 'bg-[#315B8A] text-white' : 'bg-white border border-[#DFE2EC] text-[#172B4D]' }}">
                        Revisi ({{ $totalRevisi }})
                    </a>
                </div>

                <div class="space-y-4">
                    @forelse($jurnal as $item)
                        @php
                            $status = match($item->status) {
                                'disetujui' => 'Disetujui',
                                'revisi_dudi', 'revisi_guru' => 'Revisi',
                                'draft' => 'Draft',
                                default => 'Menunggu',
                            };

                            $warnaStatus = match($status) {
                                'Disetujui' => 'bg-[#E6F7EF] text-[#003822]',
                                'Revisi' => 'bg-red-100 text-red-900',
                                'Draft' => 'bg-gray-100 text-gray-700',
                                default => 'bg-amber-100 text-amber-900',
                            };
                        @endphp

                        <article class="bg-white p-5 md:p-6 rounded-xl border border-[#DFE2EC] shadow-sm">
                            <div class="flex flex-wrap justify-between items-start gap-3">
                                <div class="min-w-0">
                                    <p class="text-xs text-gray-500">
                                        {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('l, d F Y') }}
                                    </p>
                                    <h3 class="text-base md:text-lg font-bold mt-1">{{ $item->judul }}</h3>
                                </div>
                                <span class="shrink-0 text-xs font-bold px-3 py-1.5 rounded-full {{ $warnaStatus }}">
                                    {{ $status }}
                                </span>
                            </div>

                            <p class="text-sm text-gray-600 mt-4 leading-relaxed">
                                {{ $item->kegiatan }}
                            </p>

                            @if($item->catatan_terbaru)
                                <div class="mt-4 p-4 rounded-lg border {{ $status === 'Revisi' ? 'bg-red-50 border-red-200 text-red-900' : 'bg-green-50 border-green-200 text-green-900' }}">
                                    <p class="text-xs font-bold mb-1">Catatan Pembimbing</p>
                                    <p class="text-xs leading-relaxed">{{ $item->catatan_terbaru }}</p>
                                    @if($item->waktu_verifikasi)
                                        <p class="text-[11px] mt-2 opacity-75">
                                            Diperiksa pada {{ \Carbon\Carbon::parse($item->waktu_verifikasi)->translatedFormat('d M Y, H:i') }} WIB
                                        </p>
                                    @endif
                                </div>
                            @elseif($status === 'Menunggu')
                                <p class="text-xs text-gray-500 mt-4">Menunggu umpan balik pembimbing.</p>
                            @endif

                            <div class="flex flex-wrap justify-between items-center gap-3 mt-5 pt-4 border-t border-gray-100">
                                <span class="text-xs text-gray-500">
                                    Dikirim {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d M Y') }}
                                </span>
                                @if($status === 'Revisi')
                                    <a href="{{ route('siswa.jurnal') }}" class="bg-[#315B8A] text-white text-xs font-bold px-4 py-2.5 rounded-lg">
                                        Perbaiki Jurnal
                                    </a>
                                @endif
                            </div>
                        </article>
                    @empty
                        <div class="bg-white border border-[#DFE2EC] rounded-xl p-10 text-center">
                            <div class="text-4xl mb-3">📋</div>
                            <h3 class="font-bold">Belum ada riwayat jurnal</h3>
                            <p class="text-sm text-gray-500 mt-2">Jurnal yang kamu kirim akan muncul di halaman ini.</p>
                            <a href="{{ route('siswa.jurnal') }}" class="inline-block mt-5 bg-[#315B8A] text-white text-sm font-bold px-5 py-3 rounded-lg">
                                Tulis Jurnal
                            </a>
                        </div>
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $jurnal->links() }}
                </div>
            </div>
        </main>
    </div>
</body>
</html>
