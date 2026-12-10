
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurnal Harian - PKLConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F5F7FB] text-[#172B4D] font-sans">
    <div class="min-h-screen flex flex-col md:flex-row">
        <aside class="w-full md:w-64 bg-white border-r p-5 flex flex-col">
            <h1 class="text-xl font-bold mb-8">PKLConnect</h1>
            <nav class="space-y-2">
                <a href="{{ route('siswa.dashboard') }}" class="block p-3 rounded-lg hover:bg-gray-100">Dashboard</a>
                <a href="{{ route('siswa.absensi') }}" class="block p-3 rounded-lg hover:bg-gray-100">Absensi</a>
                <a href="{{ route('siswa.jurnal') }}" class="block p-3 rounded-lg bg-[#DCE7F2] font-bold">Jurnal Harian</a>
                <a href="{{ url('/siswa/riwayat-jurnal') }}" class="block p-3 rounded-lg hover:bg-gray-100">Riwayat Jurnal</a>
                <a href="{{ url('/siswa/profil') }}" class="block p-3 rounded-lg hover:bg-gray-100">Profil</a>
            </nav>
            <form action="{{ route('logout') }}" method="POST" class="mt-auto pt-8">
                @csrf
                <button class="w-full text-left p-3 text-red-600">Logout</button>
            </form>
        </aside>

        <main class="flex-1 min-w-0">
            <header class="bg-white border-b px-6 py-5">
                <h2 class="text-xl font-bold">Jurnal Harian</h2>
                <p class="text-sm text-gray-500">Catat aktivitas dan hasil pekerjaan selama PKL.</p>
            </header>

            <div class="p-5 md:p-8 max-w-5xl space-y-6">
                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-4 rounded-lg">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 text-red-800 p-4 rounded-lg">{{ session('error') }}</div>
                @endif

                @if($errors->any())
                    <div class="bg-red-100 text-red-800 p-4 rounded-lg">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if($jurnalHariIni)
                    <section class="bg-white border rounded-2xl p-6">
                        <h3 class="font-bold text-lg">Jurnal hari ini sudah dibuat</h3>
                        <p class="text-sm text-gray-500 mt-2">{{ $jurnalHariIni->judul }}</p>
                        <p class="text-sm mt-3">Status: {{ ucfirst($jurnalHariIni->status) }}</p>
                        <a href="{{ url('/siswa/riwayat-jurnal') }}" class="inline-block mt-5 text-[#315B8A] font-bold">Lihat riwayat jurnal →</a>
                    </section>
                @else
                    <section class="bg-white border rounded-2xl p-6 md:p-8">
                        <div class="mb-6">
                            <h3 class="text-lg font-bold">Form Jurnal Kegiatan</h3>
                            <p class="text-sm text-gray-500 mt-1">Lengkapi aktivitas PKL kamu dengan jelas dan benar.</p>
                        </div>

                        <form action="{{ route('siswa.jurnal.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                            @csrf

                            <div>
                                <label class="block text-sm font-semibold mb-2">Tanggal Kegiatan</label>
                                <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-300">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Judul Kegiatan</label>
                                <input type="text" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Membuat halaman login website" class="w-full border rounded-lg p-3">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Deskripsi Kegiatan</label>
                                <textarea name="kegiatan" rows="5" required placeholder="Jelaskan pekerjaan yang kamu lakukan hari ini..." class="w-full border rounded-lg p-3">{{ old('kegiatan') }}</textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Hasil Kegiatan</label>
                                <textarea name="hasil" rows="4" required placeholder="Tuliskan hasil yang berhasil kamu capai..." class="w-full border rounded-lg p-3">{{ old('hasil') }}</textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Dokumentasi Kegiatan</label>
                                <input type="file" name="dokumentasi" accept="image/png,image/jpeg,image/jpg" class="w-full border rounded-lg p-3">
                                <p class="text-xs text-gray-500 mt-2">Format JPG atau PNG, maksimal 2 MB.</p>
                            </div>

                            <div class="flex flex-wrap justify-end gap-3 pt-4 border-t">
                                <button type="reset" class="border px-5 py-3 rounded-lg font-semibold">Reset</button>
                                <button type="submit" class="bg-[#315B8A] text-white px-6 py-3 rounded-lg font-bold">Kirim Jurnal</button>
                            </div>
                        </form>
                    </section>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
