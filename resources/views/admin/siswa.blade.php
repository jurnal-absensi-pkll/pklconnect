
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdminKelolaDataSiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: system-ui;
        }
    </style>
</head>

<body>
<div class="flex flex-col bg-white min-h-screen">
    <div class="self-stretch bg-white overflow-hidden">
        <div class="flex items-stretch min-h-screen">

            <!-- SIDEBAR -->
            <div class="bg-white w-[260px] shrink-0 p-4 flex flex-col justify-between">

                <div class="flex flex-col self-stretch gap-6">

                    <!-- LOGO -->
                    <div class="flex items-center self-stretch pt-1 pl-2 gap-2.5">
                        <img
                            src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/sxomnov1_expires_30_days.png"
                            class="w-9 h-9 rounded-lg object-fill"
                        />

                        <div class="flex-1">
                            <div class="flex flex-col items-start self-stretch">
                                <span class="text-[#172B4D] text-base font-bold">
                                    PKLConnect
                                </span>
                            </div>

                            <div class="flex flex-col items-start self-stretch">
                                <span class="text-[#42474F] text-[11px] font-bold">
                                    Admin Sekolah
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- MENU -->
                    <div class="flex flex-col self-stretch gap-1">

                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center self-stretch py-2.5 rounded-lg hover:bg-[#F5F7FB]">
                            <img src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/lh1g63aq_expires_30_days.png"
                                 class="w-[18px] h-[18px] mx-3 rounded-lg object-fill">
                            <span class="text-[#42474F] text-sm font-bold">
                                Dashboard
                            </span>
                        </a>

                        <a href="{{ route('admin.siswa') }}"
                           class="flex items-center self-stretch bg-[#DCE7F2] rounded-lg">
                            <img src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/cv6c71bz_expires_30_days.png"
                                 class="w-[18px] h-[18px] mx-3 rounded-lg object-fill">
                            <span class="flex-1 text-[#172B4D] text-sm font-bold py-2.5">
                                Data Siswa
                            </span>
                        </a>

                        <a href="{{ route('admin.guru') }}"
                           class="flex items-center self-stretch py-2.5 rounded-lg hover:bg-[#F5F7FB]">
                            <img src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/d6jtccpe_expires_30_days.png"
                                 class="w-[18px] h-[18px] mx-3 rounded-lg object-fill">
                            <span class="text-[#42474F] text-sm font-bold">
                                Data Guru
                            </span>
                        </a>

                        <a href="{{ route('admin.dudi') }}"
                           class="flex items-center self-stretch py-2.5 rounded-lg hover:bg-[#F5F7FB]">
                            <img src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/gg6v1ksb_expires_30_days.png"
                                 class="w-[18px] h-[18px] mx-3 rounded-lg object-fill">
                            <span class="text-[#42474F] text-sm font-bold">
                                Perusahaan PKL
                            </span>
                        </a>

                        <a href="{{ route('admin.penempatan') }}"
                           class="flex items-center self-stretch py-2.5 rounded-lg hover:bg-[#F5F7FB]">
                            <img src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/o0l1336q_expires_30_days.png"
                                 class="w-[18px] h-[18px] mx-3 rounded-lg object-fill">
                            <span class="text-[#42474F] text-sm font-bold">
                                Penempatan PKL
                            </span>
                        </a>

                        <a href="{{ route('admin.laporan') }}"
                           class="flex items-center self-stretch py-2.5 rounded-lg hover:bg-[#F5F7FB]">
                            <img src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/5xzx0j2p_expires_30_days.png"
                                 class="w-[18px] h-[18px] mx-3 rounded-lg object-fill">
                            <span class="text-[#42474F] text-sm font-bold">
                                Laporan Sekolah
                            </span>
                        </a>

                        <a href="{{ route('admin.pengaturan') }}"
                           class="flex items-center self-stretch py-2.5 rounded-lg hover:bg-[#F5F7FB]">
                            <img src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/xl8rdclw_expires_30_days.png"
                                 class="w-[18px] h-[18px] mx-3 rounded-lg object-fill">
                            <span class="text-[#42474F] text-sm font-bold">
                                Pengaturan
                            </span>
                        </a>

                    </div>
                </div>

                <!-- LOGOUT -->
                <form action="{{ route('logout') }}" method="POST"
                      class="flex items-center self-stretch pt-[27px] pb-2.5">
                    @csrf

                    <button type="submit" class="flex items-center">
                        <img
                            src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/jscndmgh_expires_30_days.png"
                            class="w-[18px] h-[18px] mx-3 rounded-lg object-fill"
                        />

                        <span class="text-[#68000E] text-sm font-bold">
                            Logout
                        </span>
                    </button>
                </form>

            </div>

            <!-- KONTEN UTAMA -->
            <div class="flex-1 min-w-0">

                <!-- HEADER -->
                <div class="flex justify-between items-center self-stretch bg-white py-3.5 px-8 border-b border-[#DFE2EC]">

                    <span class="text-[#172B4D] text-lg font-bold">
                        Manajemen Data Siswa
                    </span>

                    <div class="flex shrink-0 items-center gap-[9px]">

                        <button
                            type="button"
                            onclick="alert('Fitur impor Excel/CSV akan dibuat selanjutnya.')"
                            class="flex shrink-0 items-center bg-white text-left py-[9px] px-[17px] gap-[5px] rounded-lg border border-solid border-[#DFE2EC]"
                        >
                            <img
                                src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/gltei4ru_expires_30_days.png"
                                class="w-4 h-4 rounded-lg object-fill"
                            />

                            <span class="text-[#172B4D] text-xs font-bold">
                                Impor Excel/CSV
                            </span>
                        </button>

                        <button
                            type="button"
                            onclick="alert('Form tambah siswa akan dibuat selanjutnya.')"
                            class="flex shrink-0 items-center bg-[#315B8A] text-left py-2 px-4 gap-[5px] rounded-lg border-0"
                            style="box-shadow: 0px 1px 2px #0000000D"
                        >
                            <img
                                src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/lddy1tff_expires_30_days.png"
                                class="w-4 h-4 rounded-lg object-fill"
                            />

                            <span class="text-white text-xs font-bold">
                                Tambah Siswa
                            </span>
                        </button>

                    </div>
                </div>

                <!-- AREA DATA SISWA -->
                <div class="self-stretch pt-8 px-8">

                    <!-- PENCARIAN DAN FILTER -->
                    <form action="{{ route('admin.siswa') }}" method="GET"
                          class="flex items-center self-stretch bg-white p-[17px] mb-6 gap-4 rounded-xl border border-solid border-[#DFE2EC]"
                          style="box-shadow: 0px 1px 2px #0000000D">

                        <div class="flex flex-1 items-center bg-[#F5F7FB] py-[9px] px-[15px] rounded-lg border border-solid border-[#DFE2EC]">

                            <input
                                type="text"
                                name="cari"
                                value="{{ request('cari') }}"
                                placeholder="Cari nama atau NISN siswa..."
                                class="flex-1 h-[22px] text-[#172B4D] bg-transparent text-sm outline-none border-0"
                            />

                        </div>

                        <div class="relative shrink-0">
                            <select
                                name="kelas"
                                onchange="this.form.submit()"
                                class="appearance-none bg-[#F5F7FB] text-[#172B4D] text-sm py-[9px] pl-[13px] pr-12 rounded-lg border border-solid border-[#DFE2EC] outline-none"
                            >
                                <option value="">
                                    Semua Kelas (XII RPL)
                                </option>

                                @foreach($kelasList as $kelas)
                                    <option value="{{ $kelas }}"
                                        {{ request('kelas') == $kelas ? 'selected' : '' }}>
                                        {{ $kelas }}
                                    </option>
                                @endforeach
                            </select>

                            <img
                                src="https://storage.googleapis.com/tagjs-prod.appspot.com/v1/vRVWIVrxuK/0ji2pzz8_expires_30_days.png"
                                class="w-[21px] h-[21px] absolute right-2 top-1/2 -translate-y-1/2 pointer-events-none"
                            />
                        </div>

                        <button type="submit" class="hidden">Cari</button>
                    </form>

                    <!-- TABEL -->
                    <div class="self-stretch bg-white p-[1px] rounded-xl border border-solid border-[#DFE2EC]"
                         style="box-shadow: 0px 1px 2px #0000000D">

                        <div class="self-stretch">

                            <!-- HEADER TABEL -->
                            <div class="flex items-center self-stretch bg-[#EDF1FB] pb-[1px]">

                                <div class="flex flex-1 flex-col items-start py-3 pl-[15px]">
                                    <span class="text-[#172B4D] text-xs font-bold">
                                        NISN
                                    </span>
                                </div>

                                <div class="flex flex-1 flex-col items-start py-3 pl-4">
                                    <span class="text-[#172B4D] text-xs font-bold">
                                        Nama Lengkap
                                    </span>
                                </div>

                                <div class="flex flex-col shrink-0 items-start py-3 pl-4 w-[18%]">
                                    <span class="text-[#172B4D] text-xs font-bold">
                                        Kelas
                                    </span>
                                </div>

                                <div class="flex flex-1 flex-col items-start py-3 pl-4">
                                    <span class="text-[#172B4D] text-xs font-bold">
                                        Status PKL
                                    </span>
                                </div>

                                <div class="flex flex-1 flex-col items-end py-3 pr-[17px]">
                                    <span class="text-[#172B4D] text-xs font-bold">
                                        Aksi
                                    </span>
                                </div>

                            </div>

                            <!-- ISI TABEL -->
                            <div class="self-stretch">

                                @forelse($siswa as $item)

                                    <div class="flex items-center self-stretch border-b border-[#F1F2F5] last:border-0 min-h-[57px]">

                                        <div class="flex-1 py-[15px] pl-[15px] min-w-0">
                                            <span class="text-[#42474F] text-sm">
                                                {{ $item->nisn }}
                                            </span>
                                        </div>

                                        <div class="flex-1 py-[15px] pl-4 min-w-0">
                                            <span class="text-[#172B4D] text-sm">
                                                {{ $item->nama }}
                                            </span>
                                        </div>

                                        <div class="w-[18%] py-[15px] pl-4 shrink-0">
                                            <span class="text-[#42474F] text-sm">
                                                {{ $item->kelas }}
                                            </span>
                                        </div>

                                        <div class="flex-1 py-[15px] pl-4 min-w-0">

                                            @if($item->penempatan_id)
                                                <div class="inline-flex items-center bg-[#E6F7EF] py-[1px] px-2.5 rounded-full">
                                                    <span class="text-[#003822] text-[11px] font-bold">
                                                        Ditempatkan
                                                    </span>
                                                </div>
                                            @else
                                                <div class="inline-flex items-center bg-amber-100 py-[1px] px-2.5 rounded-full">
                                                    <span class="text-[#472A00] text-[11px] font-bold">
                                                        Belum Ditempatkan
                                                    </span>
                                                </div>
                                            @endif

                                        </div>

                                        <div class="flex flex-1 shrink-0 justify-end items-center py-3.5 pr-4 gap-[9px]">

                                            <button
                                                type="button"
                                                onclick="alert('Fitur edit siswa akan dibuat selanjutnya.')"
                                                class="flex flex-col shrink-0 items-start py-[5px] px-[11px] rounded-lg border border-solid border-[#DFE2EC]"
                                            >
                                                <span class="text-[#172B4D] text-[11px] font-bold">
                                                    Edit
                                                </span>
                                            </button>

                                            <button
                                                type="button"
                                                onclick="alert('Fitur hapus siswa akan dibuat selanjutnya.')"
                                                class="flex flex-col shrink-0 items-start bg-red-100 py-[5px] px-2.5 rounded-lg"
                                            >
                                                <span class="text-[#68000E] text-[11px] font-bold">
                                                    Hapus
                                                </span>
                                            </button>

                                        </div>

                                    </div>

                                @empty

                                    <div class="flex items-center justify-center py-10">
                                        <span class="text-[#42474F] text-sm">
                                            Belum ada data siswa.
                                        </span>
                                    </div>

                                @endforelse

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
