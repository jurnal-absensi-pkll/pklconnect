
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Jurnal | PKLConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .brand { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>

<body class="bg-[#F5F7FB] text-[#172B4D]">

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="w-[260px] bg-white border-r border-[#DFE2EC] min-h-screen flex flex-col justify-between shrink-0">

        <div>
            <div class="flex items-center gap-3 p-6">
                <div class="w-10 h-10 rounded-xl bg-[#172B4D] text-white flex items-center justify-center font-bold">
                    P
                </div>
                <div>
                    <h2 class="brand font-extrabold text-base">PKLConnect</h2>
                    <p class="text-xs text-gray-500 font-semibold">Portal Guru</p>
                </div>
            </div>

            <nav class="px-4 space-y-2">

                <a href="{{ route('guru.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold text-gray-600 hover:bg-[#F5F7FB]">
                    <span>▦</span> Dashboard
                </a>

                <a href="{{ route('guru.data-siswa') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold text-gray-600 hover:bg-[#F5F7FB]">
                    <span>♧</span> Data Siswa
                </a>

                <a href="{{ route('guru.verifikasi-jurnal') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-lg text-sm font-bold bg-[#DCE7F2] text-[#172B4D]">
                    <span class="flex items-center gap-3">
                        <span>▤</span> Verifikasi Jurnal
                    </span>
                    <span class="bg-amber-100 text-amber-800 text-xs px-2 py-1 rounded-full">
                        {{ $jumlahMenunggu }}
                    </span>
                </a>

                <a href="{{ url('/guru/rekap-absensi') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold text-gray-600 hover:bg-[#F5F7FB]">
                    <span>◷</span> Rekap Absensi
                </a>

                <a href="{{ url('/guru/rekap-jurnal') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold text-gray-600 hover:bg-[#F5F7FB]">
                    <span>▧</span> Rekap Jurnal
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-[#DFE2EC]">
            <div class="flex items-center gap-3 px-2 py-3">
                <div class="w-10 h-10 rounded-full bg-[#DCE7F2] flex items-center justify-center font-bold text-[#315B8A]">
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

        <header class="bg-white border-b border-[#DFE2EC] px-8 py-5">
            <h1 class="brand text-xl font-extrabold">Verifikasi Jurnal Siswa</h1>
            <p class="text-xs text-gray-500 mt-1">
                Tinjau aktivitas, dokumentasi, dan berikan umpan balik
            </p>
        </header>

        <div class="p-8">

            @if(session('success'))
                <div class="mb-5 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 xl:grid-cols-[420px_minmax(0,1fr)] gap-6">

                <!-- ANTREAN JURNAL -->
                <section class="bg-white rounded-xl border border-[#DFE2EC] shadow-sm overflow-hidden h-fit">

                    <div class="p-5 border-b border-[#DFE2EC] flex items-center justify-between">
                        <h2 class="font-bold">Antrean Jurnal Masuk</h2>
                        <span class="bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1 rounded-full">
                            {{ $jumlahMenunggu }} Menunggu
                        </span>
                    </div>

                    @forelse($antrean as $item)
                        <a href="{{ route('guru.verifikasi-jurnal', ['jurnal' => $item->id]) }}"
                           class="block p-5 border-b border-[#DFE2EC] hover:bg-[#F5F7FB]
                           {{ $detailJurnal && $detailJurnal->id == $item->id ? 'bg-[#DCE7F266]' : '' }}">

                            <div class="flex justify-between items-start gap-3">
                                <p class="text-sm font-bold">
                                    {{ $item->nama }} ({{ $item->kelas }})
                                </p>

                                @if($item->status === 'menunggu_guru')
                                    <span class="shrink-0 bg-amber-100 text-amber-800 text-[11px] font-bold px-2 py-1 rounded-full">
                                        Menunggu
                                    </span>
                                @elseif($item->status === 'disetujui')
                                    <span class="shrink-0 bg-green-100 text-green-800 text-[11px] font-bold px-2 py-1 rounded-full">
                                        Disetujui
                                    </span>
                                @else
                                    <span class="shrink-0 bg-red-100 text-red-700 text-[11px] font-bold px-2 py-1 rounded-full">
                                        Revisi
                                    </span>
                                @endif
                            </div>

                            <p class="text-sm mt-2">
                                {{ $item->judul }}
                            </p>

                            <p class="text-xs text-gray-500 mt-2">
                                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('l, d F Y') }}
                                • {{ $item->nama_perusahaan ?? 'Perusahaan belum diatur' }}
                            </p>
                        </a>
                    @empty
                        <div class="p-8 text-center">
                            <div class="text-4xl mb-3">📭</div>
                            <p class="font-bold text-sm">Belum ada jurnal</p>
                            <p class="text-xs text-gray-500 mt-1">
                                Jurnal yang menunggu verifikasi akan muncul di sini.
                            </p>
                        </div>
                    @endforelse

                </section>


                <!-- DETAIL JURNAL -->
                <section class="bg-white rounded-xl border border-[#DFE2EC] shadow-sm p-6">

                    @if($detailJurnal)

                        <div class="flex flex-col md:flex-row justify-between gap-4 pb-5 border-b border-[#DFE2EC]">

                            <div>
                                <p class="text-xs font-bold text-[#315B8A]">
                                    {{ $detailJurnal->nama }}
                                    • NISN {{ $detailJurnal->nisn }}
                                    • {{ $detailJurnal->kelas }}
                                </p>

                                <h2 class="brand text-xl font-extrabold mt-2">
                                    {{ $detailJurnal->judul }}
                                </h2>

                                <p class="text-xs text-gray-500 mt-2">
                                    {{ \Carbon\Carbon::parse($detailJurnal->tanggal)->translatedFormat('l, d F Y') }}
                                    • {{ $detailJurnal->nama_perusahaan ?? 'Perusahaan belum diatur' }}
                                </p>
                            </div>

                            @if($detailJurnal->status === 'menunggu_guru')
                                <span class="h-fit bg-amber-100 text-amber-800 text-xs font-bold px-3 py-2 rounded-full">
                                    Menunggu
                                </span>
                            @elseif($detailJurnal->status === 'disetujui')
                                <span class="h-fit bg-green-100 text-green-800 text-xs font-bold px-3 py-2 rounded-full">
                                    Disetujui
                                </span>
                            @else
                                <span class="h-fit bg-red-100 text-red-700 text-xs font-bold px-3 py-2 rounded-full">
                                    Revisi
                                </span>
                            @endif

                        </div>


                        <!-- DESKRIPSI -->
                        <div class="mt-6">
                            <h3 class="text-sm font-bold mb-3">Deskripsi Aktivitas</h3>

                            <div class="bg-[#F5F7FB] border border-[#DFE2EC] rounded-xl p-4 text-sm text-gray-600 leading-7 whitespace-pre-line">
                                {{ $detailJurnal->kegiatan }}
                            </div>
                        </div>


                        <!-- HASIL KEGIATAN -->
                        <div class="mt-5">
                            <h3 class="text-sm font-bold mb-3">Hasil Kegiatan</h3>

                            <div class="bg-[#F5F7FB] border border-[#DFE2EC] rounded-xl p-4 text-sm text-gray-600 leading-7 whitespace-pre-line">
                                {{ $detailJurnal->hasil ?: 'Tidak ada hasil kegiatan yang ditambahkan.' }}
                            </div>
                        </div>


                        <!-- DOKUMENTASI -->
                        <div class="mt-6">
                            <h3 class="text-sm font-bold mb-3">
                                Pratinjau Dokumentasi Lapangan
                            </h3>

                            <div class="min-h-56 rounded-xl border border-[#DFE2EC] bg-[#F5F7FB] flex items-center justify-center overflow-hidden">

                                @if($detailJurnal->dokumentasi)
                                    <img
                                        src="{{ asset('storage/' . $detailJurnal->dokumentasi) }}"
                                        alt="Dokumentasi jurnal siswa"
                                        class="max-h-96 max-w-full object-contain"
                                    >
                                @else
                                    <div class="text-center p-8">
                                        <div class="text-4xl mb-2">🖼️</div>
                                        <p class="text-sm font-semibold text-gray-500">
                                            Belum ada dokumentasi
                                        </p>
                                    </div>
                                @endif

                            </div>
                        </div>


                        <!-- FORM CATATAN DAN KEPUTUSAN -->
                        <div class="mt-6">

                            <form
                                action="{{ route('guru.verifikasi-jurnal.keputusan', $detailJurnal->id) }}"
                                method="POST">

                                @csrf

                                <label for="catatan" class="block text-sm font-bold mb-2">
                                    Umpan Balik / Catatan Revisi Guru
                                </label>

                                <textarea
                                    id="catatan"
                                    name="catatan"
                                    rows="4"
                                    placeholder="Tuliskan apresiasi atau catatan perbaikan untuk siswa..."
                                    class="w-full bg-[#F5F7FB] border border-[#DFE2EC] rounded-lg p-4 text-sm outline-none focus:border-[#315B8A]"
                                >{{ old('catatan') }}</textarea>

                                @if($detailJurnal->status === 'menunggu_guru')

                                    <div class="flex flex-col sm:flex-row justify-end gap-3 mt-5">

                                        <button
                                            type="submit"
                                            name="keputusan"
                                            value="revisi"
                                            onclick="return confirm('Yakin ingin meminta siswa merevisi jurnal ini?')"
                                            class="bg-red-50 text-red-800 border border-red-300 px-5 py-3 rounded-lg text-sm font-bold hover:bg-red-100">
                                            ✕ Tolak / Minta Revisi
                                        </button>

                                        <button
                                            type="submit"
                                            name="keputusan"
                                            value="disetujui"
                                            onclick="return confirm('Yakin ingin menyetujui jurnal ini?')"
                                            class="bg-[#315B8A] text-white px-6 py-3 rounded-lg text-sm font-bold hover:bg-[#172B4D]">
                                            ✓ Setujui Jurnal
                                        </button>

                                    </div>

                                @else

                                    <p class="text-xs text-gray-500 mt-3">
                                        Jurnal ini sudah memiliki keputusan guru. Keputusan tidak dapat diubah dari halaman ini.
                                    </p>

                                @endif

                            </form>
                        </div>

                    @else

                        <div class="min-h-[500px] flex flex-col items-center justify-center text-center">
                            <div class="text-5xl mb-4">📚</div>
                            <h2 class="font-bold text-lg">Pilih Jurnal Siswa</h2>
                            <p class="text-sm text-gray-500 mt-2">
                                Pilih jurnal dari antrean di sebelah kiri untuk melihat detailnya.
                            </p>
                        </div>

                    @endif

                </section>

            </div>
        </div>
    </main>

</div>

</body>
</html>
