
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penempatan PKL | PKLConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: system-ui;
        }
    </style>
</head>
<body class="bg-white">

<div class="flex min-h-screen bg-white">

    <!-- SIDEBAR -->
    <div class="bg-white w-[260px] p-4 shrink-0 flex flex-col justify-between">

        <div class="flex flex-col gap-6">

            <div class="flex items-center pt-1 pl-2 gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-[#172B4D] flex items-center justify-center text-white font-bold">
                    P
                </div>

                <div>
                    <div class="text-[#172B4D] text-base font-bold">
                        PKLConnect
                    </div>
                    <div class="text-[#42474F] text-[11px] font-bold">
                        Admin Sekolah
                    </div>
                </div>
            </div>

            <!-- MENU -->
            <div class="flex flex-col gap-1">

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center py-2.5 rounded-lg text-[#42474F] text-sm font-bold">
                    <span class="mx-3">▦</span> Dashboard
                </a>

                <a href="{{ route('admin.siswa') }}"
                   class="flex items-center py-2.5 rounded-lg text-[#42474F] text-sm font-bold">
                    <span class="mx-3">♙</span> Data Siswa
                </a>

                <a href="{{ route('admin.guru') }}"
                   class="flex items-center py-2.5 rounded-lg text-[#42474F] text-sm font-bold">
                    <span class="mx-3">♧</span> Data Guru
                </a>

                <a href="{{ route('admin.dudi') }}"
                   class="flex items-center py-2.5 rounded-lg text-[#42474F] text-sm font-bold">
                    <span class="mx-3">▣</span> Perusahaan PKL
                </a>

                <a href="{{ route('admin.penempatan') }}"
                   class="flex items-center bg-[#DCE7F2] rounded-lg text-[#172B4D] text-sm font-bold py-2.5">
                    <span class="mx-3">▤</span> Penempatan PKL
                </a>

                <a href="{{ route('admin.laporan') }}"
                   class="flex items-center py-2.5 rounded-lg text-[#42474F] text-sm font-bold">
                    <span class="mx-3">▧</span> Laporan Sekolah
                </a>

                <a href="{{ route('admin.pengaturan') }}"
                   class="flex items-center py-2.5 rounded-lg text-[#42474F] text-sm font-bold">
                    <span class="mx-3">⚙</span> Pengaturan
                </a>

            </div>
        </div>

        <!-- LOGOUT -->
        <div class="pt-6 pb-2.5">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="flex items-center text-[#68000E] text-sm font-bold">
                    <span class="mx-3">⇥</span> Logout
                </button>
            </form>
        </div>

    </div>

    <!-- KONTEN UTAMA -->
    <div class="flex-1 min-w-0">

        <!-- HEADER -->
        <div class="flex items-center justify-center bg-white py-[18px] pl-8">
            <span class="text-[#172B4D] text-lg font-bold">
                Penempatan Siswa PKL
            </span>
        </div>

        <!-- PESAN BERHASIL -->
        @if (session('success'))
            <div class="mx-8 mt-5 p-3 rounded-lg bg-green-100 text-green-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- PESAN ERROR -->
        @if (session('error'))
            <div class="mx-8 mt-5 p-3 rounded-lg bg-red-100 text-red-800 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <!-- VALIDASI -->
        @if ($errors->any())
            <div class="mx-8 mt-5 p-3 rounded-lg bg-red-100 text-red-800 text-sm">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="pt-8 px-8">

            <!-- FORM PENEMPATAN -->
            <form
                action="{{ route('admin.penempatan.simpan') }}"
                method="POST"
                class="flex flex-col bg-white p-[25px] mb-6 gap-4 rounded-xl border border-solid border-[#DFE2EC]"
                style="box-shadow: 0px 1px 2px #0000000D"
            >

                @csrf

                <div>
                    <span class="text-[#172B4D] text-base font-bold">
                        Buat Penempatan Baru
                    </span>
                </div>

                <div class="flex flex-wrap items-end gap-4">

                    <!-- SISWA -->
                    <div class="flex flex-1 min-w-[150px] flex-col gap-1">
                        <label class="text-[#172B4D] text-[11px] font-bold">
                            Siswa
                        </label>

                        <select
                            name="siswa_id"
                            required
                            class="w-full bg-[#F5F7FB] text-[#172B4D] text-sm py-[10px] px-3 rounded-lg border border-solid border-[#DFE2EC]"
                        >
                            <option value="">Pilih Siswa</option>

                            @foreach ($siswa as $item)
                                <option
                                    value="{{ $item->id }}"
                                    {{ old('siswa_id') == $item->id ? 'selected' : '' }}
                                >
                                    {{ $item->nama }} ({{ $item->kelas }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- PERUSAHAAN -->
                    <div class="flex flex-1 min-w-[150px] flex-col gap-1">
                        <label class="text-[#172B4D] text-[11px] font-bold">
                            Perusahaan Mitra
                        </label>

                        <select
                            name="dudi_id"
                            required
                            class="w-full bg-[#F5F7FB] text-[#172B4D] text-sm py-[10px] px-3 rounded-lg border border-solid border-[#DFE2EC]"
                        >
                            <option value="">Pilih Perusahaan</option>

                            @foreach ($dudi as $item)
                                <option
                                    value="{{ $item->id }}"
                                    {{ old('dudi_id') == $item->id ? 'selected' : '' }}
                                >
                                    {{ $item->nama_perusahaan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- GURU -->
                    <div class="flex flex-1 min-w-[150px] flex-col gap-1">
                        <label class="text-[#172B4D] text-[11px] font-bold">
                            Guru Pembimbing
                        </label>

                        <select
                            name="guru_id"
                            required
                            class="w-full bg-[#F5F7FB] text-[#172B4D] text-sm py-[10px] px-3 rounded-lg border border-solid border-[#DFE2EC]"
                        >
                            <option value="">Pilih Guru</option>

                            @foreach ($guru as $item)
                                <option
                                    value="{{ $item->id }}"
                                    {{ old('guru_id') == $item->id ? 'selected' : '' }}
                                >
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- TANGGAL MULAI -->
                    <div class="flex flex-1 min-w-[140px] flex-col gap-1">
                        <label class="text-[#172B4D] text-[11px] font-bold">
                            Tanggal Mulai
                        </label>

                        <input
                            type="date"
                            name="tanggal_mulai"
                            value="{{ old('tanggal_mulai') }}"
                            required
                            class="w-full bg-[#F5F7FB] text-[#172B4D] text-sm py-[9px] px-3 rounded-lg border border-solid border-[#DFE2EC]"
                        >
                    </div>

                    <!-- TOMBOL SIMPAN -->
                    <button
                        type="submit"
                        class="flex flex-1 min-w-[150px] justify-center items-center bg-[#315B8A] text-white text-xs font-bold py-2.5 rounded-lg border-0 hover:bg-[#24466D]"
                    >
                        Simpan Penempatan
                    </button>

                </div>
            </form>

            <!-- DAFTAR PENEMPATAN -->
            <div
                class="bg-white rounded-xl border border-solid border-[#DFE2EC] overflow-x-auto"
                style="box-shadow: 0px 1px 2px #0000000D"
            >

                <table class="w-full min-w-[850px] border-collapse">

                    <thead>
                        <tr class="bg-[#EDF1FB]">

                            <th class="text-left text-[#172B4D] text-xs font-bold py-3 pl-[15px]">
                                Siswa
                            </th>

                            <th class="text-left text-[#172B4D] text-xs font-bold py-3 pl-4">
                                Perusahaan PKL
                            </th>

                            <th class="text-left text-[#172B4D] text-xs font-bold py-3 pl-4">
                                Guru Pembimbing
                            </th>

                            <th class="text-left text-[#172B4D] text-xs font-bold py-3 pl-4">
                                Periode
                            </th>

                            <th class="text-left text-[#172B4D] text-xs font-bold py-3 pl-4">
                                Status
                            </th>

                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($penempatan as $item)

                            <tr class="border-t border-[#DFE2EC]">

                                <td class="text-[#172B4D] text-sm py-[15px] pl-[15px]">
                                    {{ $item->nama_siswa }}
                                    ({{ $item->kelas }})
                                </td>

                                <td class="text-[#42474F] text-sm py-[15px] pl-4">
                                    {{ $item->nama_perusahaan }}
                                </td>

                                <td class="text-[#42474F] text-sm py-[15px] pl-4">
                                    {{ $item->nama_guru }}
                                </td>

                                <td class="text-[#42474F] text-xs py-[15px] pl-4">
                                    @if ($item->tanggal_mulai && $item->tanggal_selesai)
                                        {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('j M Y') }}
                                        –
                                        {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('j M Y') }}
                                    @elseif ($item->tanggal_mulai)
                                        {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('j M Y') }}
                                        – Belum ditentukan
                                    @else
                                        -
                                    @endif
                                </td>

                                <td class="py-[15px] pl-4">

                                    @if ($item->status == 'berjalan')
                                        <span class="inline-block bg-[#E6F7EF] text-[#003822] text-[11px] font-bold py-[3px] px-2.5 rounded-full">
                                            Aktif
                                        </span>

                                    @elseif ($item->status == 'selesai')
                                        <span class="inline-block bg-[#EDF1FB] text-[#172B4D] text-[11px] font-bold py-[3px] px-2.5 rounded-full">
                                            Selesai
                                        </span>

                                    @else
                                        <span class="inline-block bg-[#FFF3DF] text-[#805400] text-[11px] font-bold py-[3px] px-2.5 rounded-full">
                                            {{ ucfirst($item->status ?? 'Belum ada status') }}
                                        </span>
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center text-[#42474F] text-sm py-10">
                                    Belum ada data penempatan PKL.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

</body>
</html>
