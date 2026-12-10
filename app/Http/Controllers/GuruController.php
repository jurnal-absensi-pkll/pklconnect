<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{
    public function dashboard()
    {
        $guru = DB::table('guru')
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$guru, 404, 'Data guru pembimbing tidak ditemukan.');

        $namaGuru = DB::table('users')
            ->where('id', Auth::id())
            ->value('nama');

        $penempatan = DB::table('penempatan_pkl')
            ->where('guru_id', $guru->id);

        $totalSiswa = (clone $penempatan)
            ->distinct('siswa_id')
            ->count('siswa_id');

        $totalPerusahaan = DB::table('penempatan_pkl')
            ->where('guru_id', $guru->id)
            ->distinct('dudi_id')
            ->count('dudi_id');

        $siswaHadir = DB::table('absensi')
            ->join('penempatan_pkl', 'absensi.siswa_id', '=', 'penempatan_pkl.siswa_id')
            ->where('penempatan_pkl.guru_id', $guru->id)
            ->whereDate('absensi.tanggal', today())
            ->where('absensi.status', 'hadir')
            ->distinct('absensi.siswa_id')
            ->count('absensi.siswa_id');

        $siswaIzinSakit = DB::table('absensi')
            ->join('penempatan_pkl', 'absensi.siswa_id', '=', 'penempatan_pkl.siswa_id')
            ->where('penempatan_pkl.guru_id', $guru->id)
            ->whereDate('absensi.tanggal', today())
            ->whereIn('absensi.status', ['izin', 'sakit'])
            ->distinct('absensi.siswa_id')
            ->count('absensi.siswa_id');

        $jurnalMenunggu = DB::table('jurnal')
            ->join('penempatan_pkl', 'jurnal.siswa_id', '=', 'penempatan_pkl.siswa_id')
            ->where('penempatan_pkl.guru_id', $guru->id)
            ->whereIn('jurnal.status', ['dikirim', 'menunggu_guru'])
            ->distinct('jurnal.id')
            ->count('jurnal.id');

        $jurnalDisetujui = DB::table('jurnal')
            ->join('penempatan_pkl', 'jurnal.siswa_id', '=', 'penempatan_pkl.siswa_id')
            ->where('penempatan_pkl.guru_id', $guru->id)
            ->where('jurnal.status', 'disetujui')
            ->distinct('jurnal.id')
            ->count('jurnal.id');

        $totalJurnal = DB::table('jurnal')
            ->join('penempatan_pkl', 'jurnal.siswa_id', '=', 'penempatan_pkl.siswa_id')
            ->where('penempatan_pkl.guru_id', $guru->id)
            ->distinct('jurnal.id')
            ->count('jurnal.id');

        $persentasePersetujuan = $totalJurnal > 0
            ? round(($jurnalDisetujui / $totalJurnal) * 100, 1)
            : 0;

        $pemantauanSiswa = DB::table('penempatan_pkl')
            ->join('siswa', 'penempatan_pkl.siswa_id', '=', 'siswa.id')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->leftJoin('dudi', 'penempatan_pkl.dudi_id', '=', 'dudi.id')
            ->leftJoin('absensi', function ($join) {
                $join->on('absensi.siswa_id', '=', 'siswa.id')
                    ->whereDate('absensi.tanggal', today());
            })
            ->where('penempatan_pkl.guru_id', $guru->id)
            ->select(
                'siswa.id as siswa_id',
                'users.nama',
                'siswa.kelas',
                'dudi.nama_perusahaan',
                'absensi.status as status_absensi'
            )
            ->selectSub(function ($query) {
                $query->from('jurnal')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('jurnal.siswa_id', 'siswa.id');
            }, 'total_jurnal')
            ->orderBy('users.nama')
            ->distinct()
            ->limit(6)
            ->get();

        $aktivitasTerbaru = DB::table('jurnal')
            ->join('siswa', 'jurnal.siswa_id', '=', 'siswa.id')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('penempatan_pkl', 'siswa.id', '=', 'penempatan_pkl.siswa_id')
            ->where('penempatan_pkl.guru_id', $guru->id)
            ->select(
                'jurnal.judul',
                'jurnal.status',
                'jurnal.created_at',
                'users.nama'
            )
            ->orderByDesc('jurnal.created_at')
            ->distinct()
            ->limit(5)
            ->get();

        return view('guru.dashboard', compact(
            'guru',
            'namaGuru',
            'totalSiswa',
            'totalPerusahaan',
            'siswaHadir',
            'siswaIzinSakit',
            'jurnalMenunggu',
            'jurnalDisetujui',
            'totalJurnal',
            'persentasePersetujuan',
            'pemantauanSiswa',
            'aktivitasTerbaru'
        ));
    }
}
