
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perusahaan PKL | PKLConnect</title>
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

            <!-- LOGO -->
            <div class="flex items-center pt-1 pl-2 gap-2.5">
                <img
                    src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/3l5k44nr_expires_30_days.png"
                    class="w-9 h-9 rounded-lg object-fill"
                >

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
                    <span class="mx-3">▦</span>
                    Dashboard
                </a>

                <a href="{{ route('admin.siswa') }}"
                   class="flex items-center py-2.5 rounded-lg text-[#42474F] text-sm font-bold">
                    <span class="mx-3">♙</span>
                    Data Siswa
                </a>

                <a href="{{ route('admin.guru') }}"
                   class="flex items-center py-2.5 rounded-lg text-[#42474F] text-sm font-bold">
                    <span class="mx-3">♧</span>
                    Data Guru
                </a>

                <a href="{{ route('admin.dudi') }}"
                   class="flex items-center bg-[#DCE7F2] rounded-lg text-[#172B4D] text-sm font-bold py-2.5">
                    <span class="mx-3">▣</span>
                    Perusahaan PKL
                </a>

                <a href="{{ route('admin.penempatan') }}"
                   class="flex items-center py-2.5 rounded-lg text-[#42474F] text-sm font-bold">
                    <span class="mx-3">▤</span>
                    Penempatan PKL
                </a>

                <a href="{{ route('admin.laporan') }}"
                   class="flex items-center py-2.5 rounded-lg text-[#42474F] text-sm font-bold">
                    <span class="mx-3">▧</span>
                    Laporan Sekolah
                </a>

                <a href="{{ route('admin.pengaturan') }}"
                   class="flex items-center py-2.5 rounded-lg text-[#42474F] text-sm font-bold">
                    <span class="mx-3">⚙</span>
                    Pengaturan
                </a>

            </div>
        </div>

        <!-- LOGOUT -->
        <div class="pt-6 pb-2.5">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="flex items-center text-[#68000E] text-sm font-bold">
                    <span class="mx-3">⇥</span>
                    Logout
                </button>
            </form>
        </div>

    </div>

    <!-- KONTEN UTAMA -->
    <div class="flex-1 min-w-0">

        <!-- HEADER -->
        <div class="flex justify-between items-center bg-white py-[15px] px-8">

            <span class="text-[#172B4D] text-lg font-bold">
                Manajemen Perusahaan Mitra PKL
            </span>

            <button
                type="button"
                class="flex shrink-0 items-center bg-[#315B8A] py-2 px-4 gap-[5px] rounded-lg border-0"
                style="box-shadow: 0px 1px 2px #0000000D"
            >
                <span class="text-white text-xs font-bold">
                    + Tambah Perusahaan
                </span>
            </button>

        </div>

        <!-- DAFTAR PERUSAHAAN -->
        <div class="flex flex-wrap justify-center items-stretch py-8 px-6 gap-6">

            @forelse ($dudi as $item)

                <div class="flex flex-col bg-white w-[261px] p-[25px] rounded-xl border border-solid border-[#DFE2EC]"
                     style="box-shadow: 0px 1px 2px #0000000D">

                    <!-- INFORMASI PERUSAHAAN -->
                    <div class="flex flex-col gap-1 mb-8">

                        <div class="flex flex-col items-start gap-1.5">

                            <span class="text-[#172B4D] text-lg font-bold">
                                {{ $item->nama_perusahaan }}
                            </span>

                            <div class="flex flex-col items-start bg-[#E6F7EF] py-0.5 px-2.5 rounded-full">

                                <span class="text-[#003822] text-[11px] font-bold">
                                    {{ $item->jumlah_siswa }} Siswa
                                </span>

                            </div>

                        </div>

                        <div class="text-[#42474F] text-xs">
                            {{ $item->alamat ?? '-' }}
                        </div>

                    </div>

                    <!-- DETAIL PERUSAHAAN -->
                    <div class="flex flex-col pt-[13px] mb-8 gap-3">

                        <div class="flex items-center justify-between gap-3">

                            <span class="text-[#42474F] text-xs">
                                Narahubung
                            </span>

                            <span class="text-[#172B4D] text-xs text-right">
                                {{ $item->penanggung_jawab ?? '-' }}
                            </span>

                        </div>

                        <div class="flex justify-between items-center gap-3">

                            <span class="text-[#42474F] text-xs">
                                Telepon
                            </span>

                            <span class="text-[#172B4D] text-xs text-right">
                                {{ $item->no_hp ?? '-' }}
                            </span>

                        </div>

                        <div class="flex items-center justify-between gap-3">

                            <span class="text-[#42474F] text-xs">
                                Periode
                            </span>

                            <span class="text-[#172B4D] text-xs text-right">

                                @if ($item->periode_mulai && $item->periode_selesai)

                                    {{ \Carbon\Carbon::parse($item->periode_mulai)->translatedFormat('j M Y') }}
                                    –
                                    {{ \Carbon\Carbon::parse($item->periode_selesai)->translatedFormat('j M Y') }}

                                @else
                                    Belum ada periode
                                @endif

                            </span>

                        </div>

                    </div>

                    <!-- TOMBOL EDIT -->
                    <button
                        type="button"
                        class="flex flex-col items-center bg-transparent py-[9px] rounded-lg border border-solid border-[#DFE2EC]"
                    >
                        <span class="text-[#172B4D] text-xs font-bold">
                            Edit Data Mitra
                        </span>
                    </button>

                </div>

            @empty

                <div class="w-full text-center py-16">

                    <div class="text-[#172B4D] font-bold text-lg">
                        Belum Ada Perusahaan PKL
                    </div>

                    <p class="text-[#42474F] text-sm mt-2">
                        Data perusahaan mitra PKL belum tersedia.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</div>

</body>
</html>
