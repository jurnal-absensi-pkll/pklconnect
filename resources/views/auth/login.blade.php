
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - PKLConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: system-ui;
        }
    </style>
</head>
<body class="bg-white">

<div class="flex min-h-screen">

    <div class="flex flex-1 flex-col bg-[#172B4D] py-12 px-12">

        <div class="flex justify-between items-center mb-auto">
            <div class="flex items-center gap-2.5">
                <img
                    src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/yco9lxeu_expires_30_days.png"
                    class="w-10 h-10 rounded-lg"
                    alt="Logo PKLConnect"
                >

                <div>
                    <div class="text-white text-lg font-bold">PKLConnect</div>
                    <div class="text-[#DCE7F2] text-xs">
                        SMK Negeri 2 Kota Mojokerto
                    </div>
                </div>
            </div>

            <a href="{{ url('/') }}"
               class="flex items-center gap-1 text-[#DCE7F2] text-xs font-bold">
                <span>←</span>
                Beranda
            </a>
        </div>

        <div class="flex flex-col items-center my-auto gap-6">

            <h1 class="text-white text-[32px] font-bold w-full leading-tight">
                Kelola PKL Lebih Mudah,<br>
                Terpantau, dan Terstruktur.
            </h1>

            <p class="text-[#DCE7F2] text-sm w-full">
                Masuk menggunakan akun Siswa (NISN) atau Guru Pembimbing
                untuk mengakses absensi harian, jurnal kegiatan, dan
                verifikasi laporan PKL.
            </p>

            <img
                src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/po7a4t2t_expires_30_days.png"
                class="w-full h-258px rounded-2xl object-cover"
                alt="Ilustrasi PKLConnect"
            >
        </div>

        <div class="text-[#DCE7F2] text-xs mt-auto">
            Tahun Ajaran 2026/2027 • Program Keahlian Rekayasa Perangkat Lunak
        </div>
    </div>

    <div class="flex flex-1 justify-center items-center px-6 py-12">

        <div class="w-full max-w-448px bg-white p-33px rounded-2xl border border-[#DFE2EC]"
             style="box-shadow: 0px 1px 2px #0000000D">

            <div class="mb-6">
                <h2 class="text-[#172B4D] text-2xl font-bold">
                    Masuk ke PKLConnect
                </h2>

                <p class="text-[#42474F] text-sm mt-1">
                    Pilih peran Anda dan masukkan kredensial akun sekolah.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if (session('status'))
                <div class="mb-4 p-3 rounded-lg bg-green-50 text-green-700 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST" id="loginForm">
                @csrf

                <div class="flex justify-center items-center bg-[#EDF1FB] p-5px gap-1 rounded-xl border border-[#DFE2EC] mb-6">

                    <button type="button"
                        class="role-button flex-1 bg-white text-[#172B4D] py-2.5 rounded-lg text-xs font-bold"
                        data-role="siswa"
                        onclick="pilihRole('siswa', this)">
                        Siswa
                    </button>

                    <button type="button"
                        class="role-button flex-1 text-[#42474F] py-2.5 rounded-lg text-xs font-bold"
                        data-role="guru"
                        onclick="pilihRole('guru', this)">
                        Guru
                    </button>

                    <button type="button"
                        class="role-button flex-1 text-[#42474F] py-2.5 rounded-lg text-xs font-bold"
                        data-role="admin"
                        onclick="pilihRole('admin', this)">
                        Admin
                    </button>

                </div>

                <input type="hidden" name="role" id="role" value="{{ old('role', 'siswa') }}">

                <div class="mb-4">
                    <label for="identitas"
                        class="block text-[#172B4D] text-xs font-bold mb-2">
                        <span id="labelIdentitas">NISN / Nama Pengguna</span>
                    </label>

                    <div class="flex items-center bg-white py-11px px-3 gap-3 rounded-lg border border-[#DFE2EC]">
                        <span class="text-[#315B8A]">♙</span>

                        <input
                            type="text"
                            id="identitas"
                            name="identitas"
                            value="{{ old('identitas') }}"
                            placeholder="Masukkan NISN atau nama pengguna"
                            class="flex-1 outline-none text-[#172B4D] text-sm"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password"
                        class="block text-[#172B4D] text-xs font-bold mb-2">
                        Kata Sandi
                    </label>

                    <div class="flex items-center bg-white py-2 px-3 rounded-lg border border-[#DFE2EC]">
                        <span class="text-[#315B8A] mr-3">▣</span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan kata sandi"
                            class="flex-1 outline-none text-[#172B4D] text-sm"
                            required
                        >

                        <button
                            type="button"
                            onclick="togglePassword()"
                            class="text-[#315B8A] text-xs font-bold">
                            Lihat
                        </button>
                    </div>
                </div>

                <div class="flex justify-between items-center mb-5">

                    <label class="flex items-center gap-2 text-[#42474F] text-xs">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            class="w-4 h-4 accent-[#315B8A]"
                        >
                        Ingat saya di perangkat ini
                    </label>

                    <a href="{{ route('password.request') }}"
                       class="text-[#315B8A] text-xs font-bold">
                        Lupa sandi?
                    </a>

                </div>

                <button
                    type="submit"
                    class="flex justify-center items-center w-full bg-[#315B8A] text-white py-3 gap-2 rounded-lg text-sm font-bold hover:bg-[#172B4D] transition">

                    <span id="buttonText">Masuk sebagai Siswa</span>
                    <span>→</span>

                </button>

            </form>

            <div class="pt-17px mt-4 border-t border-[#DFE2EC]">

                <p class="text-[#42474F] text-xs mb-3">
                    Akses cepat pratinjau peran:
                </p>

                <div class="flex items-center gap-2">

                    <button type="button"
                        onclick="pilihRole('siswa')"
                        class="flex-1 bg-[#F5F7FB] text-[#172B4D] text-[11px] font-bold py-2 rounded-lg border border-[#DFE2EC]">
                        Siswa
                    </button>

                    <button type="button"
                        onclick="pilihRole('guru')"
                        class="flex-1 bg-[#F5F7FB] text-[#172B4D] text-[11px] font-bold py-2 rounded-lg border border-[#DFE2EC]">
                        Guru
                    </button>

                    <button type="button"
                        onclick="pilihRole('admin')"
                        class="flex-1 bg-[#F5F7FB] text-[#172B4D] text-[11px] font-bold py-2 rounded-lg border border-[#DFE2EC]">
                        Admin
                    </button>

                </div>
            </div>

        </div>
    </div>

</div>

<script>
    function pilihRole(role, tombol = null) {
        document.getElementById('role').value = role;

        const tombolPeran = document.querySelectorAll('.role-button');

        tombolPeran.forEach(btn => {
            btn.classList.remove('bg-white', 'text-[#172B4D]');
            btn.classList.add('text-[#42474F]');
        });

        const tombolAktif = tombol ||
            document.querySelector(`.role-button[data-role="${role}"]`);

        if (tombolAktif) {
            tombolAktif.classList.add('bg-white', 'text-[#172B4D]');
            tombolAktif.classList.remove('text-[#42474F]');
        }

        const label = document.getElementById('labelIdentitas');
        const identitas = document.getElementById('identitas');
        const buttonText = document.getElementById('buttonText');

        if (role === 'siswa') {
            label.textContent = 'NISN / Nama Pengguna';
            identitas.placeholder = 'Masukkan NISN atau nama pengguna';
            buttonText.textContent = 'Masuk sebagai Siswa';
        } else if (role === 'guru') {
            label.textContent = 'NIP / Nama Pengguna';
            identitas.placeholder = 'Masukkan NIP atau nama pengguna';
            buttonText.textContent = 'Masuk sebagai Guru';
        } else {
            label.textContent = 'Nama Pengguna / Email';
            identitas.placeholder = 'Masukkan nama pengguna atau email';
            buttonText.textContent = 'Masuk sebagai Admin';
        }
    }

    function togglePassword() {
        const password = document.getElementById('password');

        password.type = password.type === 'password'
            ? 'text'
            : 'password';
    }

    document.addEventListener('DOMContentLoaded', function () {
        const role = document.getElementById('role').value;
        pilihRole(role);
    });
</script>

</body>
</html>
