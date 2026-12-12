
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Guru Pembimbing | PKLConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8F9FC] text-[#172B4D]">

<div class="flex min-h-screen">

    <aside class="w-[260px] bg-white border-r border-[#DFE2EC] flex flex-col">
        <div class="px-6 py-7 border-b border-[#DFE2EC]">
            <h1 class="text-2xl font-bold text-[#172B4D]">PKLConnect</h1>
            <p class="text-sm text-gray-500 mt-1">Admin Sekolah</p>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2 text-sm">
            <a href="{{ route('admin.dashboard') }}"
               class="block px-4 py-3 rounded-lg hover:bg-[#DCE7F2]">
                Dashboard
            </a>

            <a href="{{ route('admin.siswa') }}"
               class="block px-4 py-3 rounded-lg hover:bg-[#DCE7F2]">
                Data Siswa
            </a>

            <a href="{{ route('admin.guru') }}"
               class="block px-4 py-3 rounded-lg bg-[#DCE7F2] font-semibold">
                Data Guru
            </a>

            <a href="{{ route('admin.dudi') }}"
               class="block px-4 py-3 rounded-lg hover:bg-[#DCE7F2]">
                Perusahaan PKL
            </a>

            <a href="{{ route('admin.penempatan') }}"
               class="block px-4 py-3 rounded-lg hover:bg-[#DCE7F2]">
                Penempatan PKL
            </a>

            <a href="{{ route('admin.laporan') }}"
               class="block px-4 py-3 rounded-lg hover:bg-[#DCE7F2]">
                Laporan Sekolah
            </a>

            <a href="{{ route('admin.pengaturan') }}"
               class="block px-4 py-3 rounded-lg hover:bg-[#DCE7F2]">
                Pengaturan
            </a>
        </nav>

        <div class="p-4 border-t border-[#DFE2EC]">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full text-left px-4 py-3 rounded-lg text-red-600 hover:bg-red-50">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 p-8">

        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold text-[#172B4D]">
                    Manajemen Guru Pembimbing
                </h2>
            </div>

            <button type="button"
                class="bg-[#6C9BCF] hover:bg-[#5889BE] text-white px-5 py-3 rounded-lg font-medium">
                + Tambah Guru
            </button>
        </div>

        <div class="bg-white border border-[#DFE2EC] rounded-xl overflow-hidden">

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#EDF1FB] text-[#172B4D]">
                        <tr>
                            <th class="px-6 py-4 font-semibold">NIP</th>
                            <th class="px-6 py-4 font-semibold">Nama Guru Pembimbing</th>
                            <th class="px-6 py-4 font-semibold">Jurusan / Binaan</th>
                            <th class="px-6 py-4 font-semibold">Jumlah Siswa</th>
                            <th class="px-6 py-4 font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#DFE2EC]">

                        @forelse ($guru as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-5">
                                    {{ $item->nip ?? '-' }}
                                </td>

                                <td class="px-6 py-5 font-medium">
                                    {{ $item->nama }}
                                </td>

                                <td class="px-6 py-5">
                                    {{ $item->jurusan_binaan ?: '-' }}
                                </td>

                                <td class="px-6 py-5">
                                    {{ $item->jumlah_siswa }} Siswa
                                </td>

                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-2">
                                        <button type="button"
                                            class="bg-[#DCE7F2] text-[#172B4D] px-3 py-2 rounded-lg">
                                            Atur Bimbingan
                                        </button>

                                        <button type="button"
                                            class="border border-[#DFE2EC] px-4 py-2 rounded-lg">
                                            Edit
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"
                                    class="px-6 py-10 text-center text-gray-500">
                                    Belum ada data guru pembimbing.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>

    </main>
</div>

</body>
</html>
