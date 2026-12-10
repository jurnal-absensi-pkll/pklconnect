<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - PKLConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: system-ui, sans-serif;
        }
    </style>
</head>
<body class="min-h-screen bg-white">

    <div class="min-h-screen flex flex-col lg:flex-row">

        <div class="flex-1 bg-[#172B4D] px-6 py-8 lg:px-12 lg:py-12 flex flex-col justify-between">

            <div class="flex justify-between items-center">
                <div class="flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center text-white font-bold">
                        P
                    </div>
                    <div>
                        <div class="text-white text-lg font-bold">PKLConnect</div>
                        <div class="text-[#DCE7F2] text-xs">SMKN 2 Kota Mojokerto</div>
                    </div>
                </div>

                <a href="{{ route('login') }}" class="text-[#DCE7F2] text-xs font-bold hover:text-white">
                    ← Kembali ke Login
                </a>
            </div>

            <div class="max-w-512px my-16 lg:my-0">
                <h1 class="text-white text-3xl font-bold leading-tight mb-6">
                    Pulihkan Akses Akun<br>
                    PKLConnect Anda
                </h1>

                <p class="text-[#DCE7F2] text-sm leading-relaxed mb-6">
                    Masukkan email sekolah atau NISN/username terdaftar. Kami akan mengirimkan tautan pengaturan ulang kata sandi ke email resmi Anda.
                </p>

                <div class="bg-[#001C37] p-17px rounded-2xl border border-[#1B4876]">
                    <h2 class="text-white text-xs font-bold mb-3">
                        Panduan Pemulihan Akun
                    </h2>

                    <div class="space-y-2 text-[#DCE7F2] text-xs">
                        <p>1. Pastikan email atau NISN sesuai data akademik sekolah.</p>
                        <p>2. Periksa kotak masuk atau folder spam email sekolah Anda.</p>
                        <p>3. Hubungi Admin PKL sekolah jika email belum terdaftar.</p>
                    </div>
                </div>
            </div>

            <p class="text-[#DCE7F2] text-xs">
                Kelola PKL Lebih Mudah, Terpantau, dan Terstruktur.
            </p>

        </div>

        <div class="flex-1 flex items-center justify-center px-5 py-12 lg:py-0">

            <div class="w-full max-w-448px bg-white p-8 rounded-2xl border border-[#DFE2EC] shadow-sm">

                <div class="mb-6">
                    <h2 class="text-[#172B4D] text-2xl font-bold mb-1">
                        Lupa Kata Sandi
                    </h2>

                    <p class="text-[#42474F] text-sm">
                        Kami akan mengirimkan instruksi reset kata sandi ke email Anda.
                    </p>
                </div>

                @if (session('status'))
                    <div class="bg-blue-50 border border-blue-200 text-blue-700 text-sm p-3 rounded-lg mb-4">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 text-sm p-3 rounded-lg mb-4">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('password.email') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="identitas" class="block text-[#172B4D] text-xs font-bold mb-2">
                            Email Sekolah atau NISN / Username
                        </label>

                        <div class="flex items-center bg-white py-11px px-3 gap-3 rounded-lg border border-[#DFE2EC]">
                            <span class="text-[#315B8A]">✉</span>

                            <input
                                type="text"
                                id="identitas"
                                name="identitas"
                                value="{{ old('identitas') }}"
                                placeholder="Masukkan email, NISN, atau username"
                                class="flex-1 outline-none text-[#172B4D] text-sm"
                                required
                            >
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="flex justify-center items-center w-full bg-[#315B8A] text-white py-3 gap-2 rounded-lg text-sm font-bold hover:bg-[#172B4D] transition"
                    >
                        ✉
                        Kirim Tautan Reset
                    </button>
                </form>

                <div class="flex justify-between items-center pt-18px mt-4 border-t border-[#DFE2EC]">
                    <a href="{{ route('login') }}" class="text-[#315B8A] text-xs font-bold">
                        ← Kembali ke Halaman Login
                    </a>

                    <a href="{{ route('home') }}" class="text-[#42474F] text-xs">
                        Beranda
                    </a>
                </div>

            </div>

        </div>

    </div>

</body>
</html>
