
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Guru | PKLConnect</title>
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
            <div class="w-10 h-10 bg-[#172B4D] rounded-xl flex items-center justify-center text-white font-bold text-lg">P</div>
            <div>
                <h1 class="font-bold text-base">PKLConnect</h1>
                <p class="text-xs text-gray-500">Portal Guru</p>
            </div>
        </div>

        <nav class="space-y-1">
            <a href="{{ route('guru.dashboard') }}" class="flex items-center gap-3 text-gray-600 font-semibold p-3 rounded-lg hover:bg-gray-100">
                <span>▦</span> Dashboard
            </a>

            <a href="{{ url('/guru/data-siswa') }}" class="flex items-center gap-3 text-gray-600 font-semibold p-3 rounded-lg hover:bg-gray-100">
                <span>▤</span> Data Siswa
            </a>

            <a href="{{ url('/guru/verifikasi-jurnal') }}" class="flex items-center gap-3 text-gray-600 font-semibold p-3 rounded-lg hover:bg-gray-100">
                <span>◷</span> Verifikasi Jurnal
            </a>

            <a href="{{ url('/guru/rekap-absensi') }}" class="flex items-center gap-3 text-gray-600 font-semibold p-3 rounded-lg hover:bg-gray-100">
                <span>◴</span> Rekap Absensi
            </a>

            <a href="{{ url('/guru/rekap-jurnal') }}" class="flex items-center gap-3 text-gray-600 font-semibold p-3 rounded-lg hover:bg-gray-100">
                <span>▧</span> Rekap Jurnal
            </a>

            <a href="{{ route('guru.notifikasi') }}" class="flex items-center justify-between bg-[#DCE7F2] text-[#172B4D] font-bold p-3 rounded-lg">
                <span class="flex items-center gap-3"><span>♢</span> Notifikasi</span>
                @if($totalBelumDibaca > 0)
                    <span class="bg-red-100 text-red-700 text-xs font-bold px-2 py-1 rounded-full">{{ $totalBelumDibaca }}</span>
                @endif
            </a>
        </nav>

        <div class="mt-auto pt-10">
            <div class="flex items-center gap-3 p-2 mb-3">
                <div class="w-9 h-9 rounded-full bg-[#DCE7F2] flex items-center justify-center font-bold">
                    {{ strtoupper(substr($namaGuru ?? 'G', 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold truncate">{{ $namaGuru ?? 'Guru' }}</p>
                    <p class="text-xs text-gray-500">Guru Pembimbing</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left p-3 text-sm font-bold text-red-800 hover:bg-red-50 rounded-lg">
                    ↪ Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 min-w-0">

        <header class="bg-white border-b border-[#DFE2EC] px-5 md:px-8 py-4">
            <h2 class="text-lg font-bold">Notifikasi</h2>
            <p class="text-xs text-gray-500 mt-1">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }} • SMK Negeri 2 Kota Mojokerto
            </p>
        </header>

        <div class="p-5 md:p-8 space-y-6">

            <section class="flex flex-wrap justify-between items-center gap-4">
                <div>
                    <h1 class="text-2xl font-bold">Notifikasi</h1>
                    <p class="text-sm text-gray-500 mt-1">
                        Informasi terbaru terkait aktivitas siswa bimbingan PKL.
                    </p>
                </div>

                @if($totalBelumDibaca > 0)
                    <form action="{{ route('guru.notifikasi.tandai-semua') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-[#315B8A] hover:bg-[#24466D] text-white text-sm font-bold px-4 py-3 rounded-lg">
                            Tandai Semua Dibaca
                        </button>
                    </form>
                @endif
            </section>

            <section class="bg-white border border-[#DFE2EC] rounded-2xl overflow-hidden">

                <div class="p-5 md:p-6 border-b border-[#DFE2EC] flex flex-wrap justify-between items-center gap-3">
                    <div>
                        <h3 class="font-bold text-lg">Semua Notifikasi</h3>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $totalBelumDibaca }} notifikasi belum dibaca
                        </p>
                    </div>
                    <span class="text-xs font-bold bg-[#DCE7F2] text-[#315B8A] px-3 py-2 rounded-full">
                        {{ $notifikasi->total() }} Notifikasi
                    </span>
                </div>

                <div class="divide-y divide-gray-100">
                    @forelse($notifikasi as $item)
                        <div class="p-5 md:p-6 flex gap-4 {{ !$item->dibaca ? 'bg-[#F4F8FC]' : 'bg-white' }}">

                            <div class="w-11 h-11 shrink-0 rounded-xl flex items-center justify-center {{ !$item->dibaca ? 'bg-[#DCE7F2] text-[#315B8A]' : 'bg-gray-100 text-gray-500' }}">
                                <span class="text-xl">♢</span>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap justify-between gap-2">
                                    <h4 class="font-bold text-sm">{{ $item->judul }}</h4>

                                    @if(!$item->dibaca)
                                        <span class="text-xs font-bold text-[#315B8A] bg-[#DCE7F2] px-2.5 py-1 rounded-full">Baru</span>
                                    @else
                                        <span class="text-xs text-gray-400">Sudah dibaca</span>
                                    @endif
                                </div>

                                <p class="text-sm text-gray-600 mt-2 leading-relaxed">{{ $item->pesan }}</p>

                                <p class="text-xs text-gray-400 mt-3">
                                    {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d F Y, H:i') }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center">
                            <div class="w-16 h-16 mx-auto rounded-2xl bg-[#EDF1FB] flex items-center justify-center text-3xl text-[#315B8A]">♢</div>
                            <h3 class="font-bold mt-4">Belum Ada Notifikasi</h3>
                            <p class="text-sm text-gray-500 mt-2">
                                Notifikasi aktivitas siswa akan muncul di halaman ini.
                            </p>
                        </div>
                    @endforelse
                </div>

                @if($notifikasi->hasPages())
                    <div class="p-5 border-t border-[#DFE2EC]">
                        {{ $notifikasi->links() }}
                    </div>
                @endif

            </section>
        </div>
    </main>
</div>
</body>
</html>
