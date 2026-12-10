
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - PKLConnect</title>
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
                    <a href="{{ route('siswa.notifikasi') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg bg-[#DCE7F2] text-sm font-bold text-[#172B4D]">
                        <span class="flex items-center gap-3"><span>♧</span> Notifikasi</span>
                        @if($totalBelumDibaca > 0)
                            <span class="rounded-full bg-[#315B8A] text-white text-[11px] font-bold px-2 py-0.5">{{ $totalBelumDibaca }}</span>
                        @endif
                    </a>
                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold text-[#42474F] hover:bg-[#F5F7FB]">
                        <span>◎</span> Profil
                    </a>
                </nav>
            </div>

            <div class="border-t border-[#DFE2EC] pt-4">
                <div class="flex items-center gap-3 px-2 py-2">
                    <div class="w-9 h-9 rounded-full bg-[#DCE7F2] flex items-center justify-center font-bold text-sm">
                        {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs font-bold truncate">{{ Auth::user()->nama }}</div>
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
            <header class="bg-white border-b border-[#DFE2EC] px-5 md:px-8 py-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-lg font-extrabold">Notifikasi &amp; Pengumuman</h1>
                    <p class="text-xs text-[#687386] mt-1">Pembaruan status jurnal, pengingat absensi, dan info sekolah</p>
                </div>

                @if($totalBelumDibaca > 0)
                    <form action="{{ route('siswa.notifikasi.tandai-semua') }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center justify-center gap-2 bg-white border border-[#DFE2EC] rounded-lg px-4 py-2.5 text-xs font-bold hover:bg-[#F5F7FB]">
                            <span>✓</span>
                            Tandai Semua Dibaca
                        </button>
                    </form>
                @else
                    <span class="text-xs font-semibold text-[#22A06B]">Semua notifikasi sudah dibaca</span>
                @endif
            </header>

            <section class="max-w-5xl mx-auto px-4 md:px-8 py-8">
                @if(session('success'))
                    <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="bg-white border border-[#DFE2EC] rounded-xl overflow-hidden shadow-sm">
                    @forelse($notifikasi as $item)
                        @php
                            $judul = strtolower($item->judul);
                        @endphp

                        <article class="flex flex-col sm:flex-row sm:items-start gap-4 p-5 md:p-6 border-b border-[#DFE2EC] last:border-b-0 {{ !$item->dibaca ? 'bg-[#DCE7F2]/40' : 'bg-white' }}">
                            <div class="w-10 h-10 shrink-0 rounded-full flex items-center justify-center text-lg {{ !$item->dibaca ? 'bg-[#DCE7F2] text-[#315B8A]' : 'bg-[#F5F7FB] text-[#687386]' }}">
                                @if(str_contains($judul, 'jurnal'))
                                    ▤
                                @elseif(str_contains($judul, 'absensi') || str_contains($judul, 'check'))
                                    ◷
                                @else
                                    ♧
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    @if(!$item->dibaca)
                                        <span class="w-2 h-2 rounded-full bg-[#315B8A] shrink-0"></span>
                                    @endif
                                    <h2 class="text-sm font-bold">{{ $item->judul }}</h2>
                                </div>

                                <p class="text-sm text-[#42474F] leading-6">{{ $item->pesan }}</p>

                                <p class="text-xs text-[#687386] mt-2">
                                    {{ \Carbon\Carbon::parse($item->created_at)->locale('id')->translatedFormat('d F Y • H:i') }} WIB
                                </p>
                            </div>

                            <div class="shrink-0">
                                @if(str_contains($judul, 'revisi'))
                                    <a href="{{ route('siswa.jurnal') }}" class="inline-flex items-center justify-center rounded-lg bg-[#315B8A] text-white text-xs font-bold px-4 py-2 hover:bg-[#172B4D]">
                                        Perbaiki
                                    </a>
                                @elseif(str_contains($judul, 'absensi') || str_contains($judul, 'check'))
                                    <a href="{{ route('siswa.absensi') }}" class="inline-flex items-center justify-center rounded-lg bg-[#F5F7FB] border border-[#DFE2EC] text-[#172B4D] text-xs font-bold px-4 py-2 hover:bg-[#DCE7F2]">
                                        Buka Absensi
                                    </a>
                                @elseif($item->dibaca)
                                    <span class="inline-flex rounded-full bg-[#EDF1FB] text-[#42474F] text-[11px] font-bold px-3 py-1.5">
                                        Sudah Dibaca
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-[#DCE7F2] text-[#315B8A] text-[11px] font-bold px-3 py-1.5">
                                        Belum Dibaca
                                    </span>
                                @endif
                            </div>
                        </article>
                    @empty
                        <div class="px-6 py-16 text-center">
                            <div class="text-4xl mb-3">♧</div>
                            <h2 class="font-bold text-base">Belum Ada Notifikasi</h2>
                            <p class="text-sm text-[#687386] mt-2">Notifikasi dan pengumuman untuk akunmu akan muncul di halaman ini.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-5">
                    {{ $notifikasi->links() }}
                </div>
            </section>
        </main>
    </div>
</body>
</html>
