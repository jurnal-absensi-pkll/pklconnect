<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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

    public function dataSiswa(Request $request)
    {
        $guru = DB::table('guru')
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$guru, 404, 'Data guru pembimbing tidak ditemukan.');

        $query = DB::table('penempatan_pkl')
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
                'siswa.nisn',
                'siswa.kelas',
                'users.nama',
                'dudi.nama_perusahaan',
                'absensi.status as status_absensi',
                'absensi.jam_masuk'
            )
            ->selectSub(function ($subquery) {
                $subquery->from('jurnal')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('jurnal.siswa_id', 'siswa.id');
            }, 'total_jurnal');

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($subquery) use ($cari) {
                $subquery->where('users.nama', 'like', "%{$cari}%")
                    ->orWhere('siswa.nisn', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('kelas')) {
            $query->where('siswa.kelas', $request->kelas);
        }

        if ($request->filled('perusahaan')) {
            $query->where('dudi.id', $request->perusahaan);
        }

        $dataSiswa = $query
            ->orderBy('users.nama')
            ->distinct()
            ->paginate(10)
            ->withQueryString();

        $kelasList = DB::table('penempatan_pkl')
            ->join('siswa', 'penempatan_pkl.siswa_id', '=', 'siswa.id')
            ->where('penempatan_pkl.guru_id', $guru->id)
            ->select('siswa.kelas')
            ->distinct()
            ->orderBy('siswa.kelas')
            ->pluck('siswa.kelas');

        $perusahaanList = DB::table('penempatan_pkl')
            ->join('dudi', 'penempatan_pkl.dudi_id', '=', 'dudi.id')
            ->where('penempatan_pkl.guru_id', $guru->id)
            ->select('dudi.id', 'dudi.nama_perusahaan')
            ->distinct()
            ->orderBy('dudi.nama_perusahaan')
            ->get();

        return view('guru.data-siswa', compact(
            'guru',
            'dataSiswa',
            'kelasList',
            'perusahaanList'
        ));
    }

    public function detailSiswa($id)
    {
        $guru = DB::table('guru')
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$guru, 404, 'Data guru tidak ditemukan.');

        $siswa = DB::table('siswa')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('penempatan_pkl', 'siswa.id', '=', 'penempatan_pkl.siswa_id')
            ->leftJoin('dudi', 'penempatan_pkl.dudi_id', '=', 'dudi.id')
            ->where('siswa.id', $id)
            ->where('penempatan_pkl.guru_id', $guru->id)
            ->select(
                'siswa.id',
                'siswa.nisn',
                'siswa.kelas',
                'users.nama',
                'users.email',
                'dudi.nama_perusahaan',
                'dudi.penanggung_jawab',
                'penempatan_pkl.tanggal_mulai',
                'penempatan_pkl.tanggal_selesai'
            )
            ->first();

        abort_if(!$siswa, 404, 'Data siswa tidak ditemukan.');

        $totalAbsensi = DB::table('absensi')
            ->where('siswa_id', $id)
            ->count();

        $totalHadir = DB::table('absensi')
            ->where('siswa_id', $id)
            ->where('status', 'hadir')
            ->count();

        $persentaseKehadiran = $totalAbsensi > 0
            ? round(($totalHadir / $totalAbsensi) * 100, 1)
            : 0;

        $totalJurnal = DB::table('jurnal')
            ->where('siswa_id', $id)
            ->count();

        $jurnalDisetujui = DB::table('jurnal')
            ->where('siswa_id', $id)
            ->where('status', 'disetujui')
            ->count();

        $jurnalMenunggu = DB::table('jurnal')
            ->where('siswa_id', $id)
            ->whereIn('status', ['dikirim', 'menunggu_guru'])
            ->count();

        $jurnalRevisi = DB::table('jurnal')
            ->where('siswa_id', $id)
            ->whereIn('status', ['revisi_dudi', 'revisi_guru'])
            ->count();

        $riwayatJurnal = DB::table('jurnal')
            ->where('siswa_id', $id)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $riwayatAbsensi = DB::table('absensi')
            ->where('siswa_id', $id)
            ->orderByDesc('tanggal')
            ->limit(5)
            ->get();

        return view('guru.detail-siswa', compact(
            'guru',
            'siswa',
            'totalAbsensi',
            'totalHadir',
            'persentaseKehadiran',
            'totalJurnal',
            'jurnalDisetujui',
            'jurnalMenunggu',
            'jurnalRevisi',
            'riwayatJurnal',
            'riwayatAbsensi'
        ));
    }

    public function verifikasiJurnal(Request $request)
    {
        $guru = DB::table('guru')
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$guru, 404, 'Data guru tidak ditemukan.');

        $antrean = DB::table('jurnal')
            ->join('siswa', 'jurnal.siswa_id', '=', 'siswa.id')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->join('penempatan_pkl', 'siswa.id', '=', 'penempatan_pkl.siswa_id')
            ->leftJoin('dudi', 'penempatan_pkl.dudi_id', '=', 'dudi.id')
            ->where('penempatan_pkl.guru_id', $guru->id)
            ->whereIn('jurnal.status', [
                'menunggu_guru',
                'disetujui',
                'revisi_guru'
            ])
            ->select(
                'jurnal.id',
                'jurnal.tanggal',
                'jurnal.judul',
                'jurnal.status',
                'siswa.id as siswa_id',
                'siswa.nisn',
                'siswa.kelas',
                'users.nama',
                'dudi.nama_perusahaan'
            )
            ->orderByRaw("
                CASE
                    WHEN jurnal.status = 'menunggu_guru' THEN 1
                    WHEN jurnal.status = 'revisi_guru' THEN 2
                    ELSE 3
                END
            ")
            ->orderByDesc('jurnal.tanggal')
            ->get();

        $jumlahMenunggu = $antrean->where('status', 'menunggu_guru')->count();

        $jurnalDipilih = null;

        if ($request->filled('jurnal')) {
            $jurnalDipilih = $antrean->firstWhere(
                'id',
                (int) $request->jurnal
            );
        }

        if (!$jurnalDipilih) {
            $jurnalDipilih = $antrean->firstWhere(
                'status',
                'menunggu_guru'
            );
        }

        if (!$jurnalDipilih) {
            $jurnalDipilih = $antrean->first();
        }

        $detailJurnal = null;

        if ($jurnalDipilih) {
            $detailJurnal = DB::table('jurnal')
                ->join('siswa', 'jurnal.siswa_id', '=', 'siswa.id')
                ->join('users', 'siswa.user_id', '=', 'users.id')
                ->join('penempatan_pkl', 'siswa.id', '=', 'penempatan_pkl.siswa_id')
                ->leftJoin('dudi', 'penempatan_pkl.dudi_id', '=', 'dudi.id')
                ->where('jurnal.id', $jurnalDipilih->id)
                ->where('penempatan_pkl.guru_id', $guru->id)
                ->select(
                    'jurnal.*',
                    'siswa.nisn',
                    'siswa.kelas',
                    'users.nama',
                    'dudi.nama_perusahaan'
                )
                ->first();
        }

        return view('guru.verifikasi-jurnal', compact(
            'guru',
            'antrean',
            'jumlahMenunggu',
            'detailJurnal'
        ));
    }

    public function keputusanJurnal(Request $request, $id)
    {
        $request->validate([
            'keputusan' => 'required|in:disetujui,revisi',
            'catatan' => 'required_if:keputusan,revisi|nullable|string|max:2000',
        ], [
            'catatan.required_if' => 'Catatan revisi wajib diisi.',
        ]);

        $guru = DB::table('guru')
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$guru, 404, 'Data guru tidak ditemukan.');

        DB::transaction(function () use ($request, $id, $guru) {
            $jurnal = DB::table('jurnal')
                ->join('penempatan_pkl', 'jurnal.siswa_id', '=', 'penempatan_pkl.siswa_id')
                ->where('jurnal.id', $id)
                ->where('penempatan_pkl.guru_id', $guru->id)
                ->where('jurnal.status', 'menunggu_guru')
                ->select('jurnal.*')
                ->lockForUpdate()
                ->first();

            abort_if(!$jurnal, 404, 'Jurnal tidak ditemukan atau sudah diverifikasi.');

            $statusBaru = $request->keputusan === 'disetujui'
                ? 'disetujui'
                : 'revisi_guru';

            DB::table('jurnal')
                ->where('id', $id)
                ->update([
                    'status' => $statusBaru,
                    'updated_at' => now(),
                ]);

            DB::table('verifikasi_jurnal')->insert([
                'jurnal_id' => $id,
                'user_id' => Auth::id(),
                'tahap' => 'guru',
                'keputusan' => $request->keputusan,
                'catatan' => $request->catatan,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('notifikasi')->insert([
                'user_id' => DB::table('siswa')
                    ->where('id', $jurnal->siswa_id)
                    ->value('user_id'),
                'judul' => $request->keputusan === 'disetujui'
                    ? 'Jurnal Disetujui Guru'
                    : 'Jurnal Memerlukan Revisi',
                'pesan' => $request->keputusan === 'disetujui'
                    ? 'Jurnal "' . $jurnal->judul . '" telah disetujui oleh guru.'
                    : 'Jurnal "' . $jurnal->judul . '" perlu diperbaiki. Catatan: ' . $request->catatan,
                'dibaca' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('guru.verifikasi-jurnal')
            ->with('success', 'Keputusan verifikasi jurnal berhasil disimpan.');
    }

    public function rekapAbsensi(Request $request)
    {
        $guru = DB::table('guru')
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$guru, 404, 'Data guru tidak ditemukan.');

        $tanggalMulai = $request->input(
            'dari_tanggal',
            now()->startOfMonth()->toDateString()
        );

        $tanggalSelesai = $request->input(
            'sampai_tanggal',
            now()->toDateString()
        );

        $siswaTerpilih = $request->input('siswa');

        $daftarSiswa = DB::table('penempatan_pkl')
            ->join('siswa', 'penempatan_pkl.siswa_id', '=', 'siswa.id')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->where('penempatan_pkl.guru_id', $guru->id)
            ->select('siswa.id', 'users.nama', 'siswa.kelas')
            ->distinct()
            ->orderBy('users.nama')
            ->get();

        $query = DB::table('penempatan_pkl')
            ->join('siswa', 'penempatan_pkl.siswa_id', '=', 'siswa.id')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->leftJoin('absensi', function ($join) use ($tanggalMulai, $tanggalSelesai) {
                $join->on('absensi.siswa_id', '=', 'siswa.id')
                    ->whereBetween('absensi.tanggal', [
                        $tanggalMulai,
                        $tanggalSelesai
                    ]);
            })
            ->where('penempatan_pkl.guru_id', $guru->id);

        if ($siswaTerpilih) {
            $query->where('siswa.id', $siswaTerpilih);
        }

        $rekap = $query
            ->select(
                'siswa.id as siswa_id',
                'users.nama',
                'siswa.kelas'
            )
            ->selectRaw("
                COUNT(absensi.id) as total_absensi,
                SUM(CASE WHEN absensi.status = 'hadir' THEN 1 ELSE 0 END) as total_hadir,
                SUM(CASE WHEN absensi.status IN ('izin', 'sakit', 'alpa') THEN 1 ELSE 0 END) as total_tidak_hadir,
                SUM(CASE WHEN absensi.status = 'terlambat' THEN 1 ELSE 0 END) as total_terlambat
            ")
            ->groupBy('siswa.id', 'users.nama', 'siswa.kelas')
            ->orderBy('users.nama')
            ->get();

        $jumlahSiswa = $rekap->count();

        $totalHadir = $rekap->sum('total_hadir');
        $totalAbsensi = $rekap->sum('total_absensi');
        $totalTidakHadir = $rekap->sum('total_tidak_hadir');
        $totalTerlambat = $rekap->sum('total_terlambat');

        $rataKehadiran = $totalAbsensi > 0
            ? round(($totalHadir / $totalAbsensi) * 100, 1)
            : 0;

        return view('guru.rekap-absensi', compact(
            'guru',
            'daftarSiswa',
            'rekap',
            'tanggalMulai',
            'tanggalSelesai',
            'siswaTerpilih',
            'jumlahSiswa',
            'totalHadir',
            'totalAbsensi',
            'totalTidakHadir',
            'totalTerlambat',
            'rataKehadiran'
        ));
    }

    public function rekapJurnalLaporan()
    {
        $guru = DB::table('guru')
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$guru, 404, 'Data guru tidak ditemukan.');

        $rekap = DB::table('penempatan_pkl')
            ->join('siswa', 'penempatan_pkl.siswa_id', '=', 'siswa.id')
            ->join('users', 'siswa.user_id', '=', 'users.id')
            ->where('penempatan_pkl.guru_id', $guru->id)
            ->select(
                'siswa.id as siswa_id',
                'users.nama',
                'siswa.kelas'
            )
            ->selectSub(function ($query) {
                $query->from('jurnal')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('jurnal.siswa_id', 'siswa.id')
                    ->where('jurnal.status', '!=', 'draft');
            }, 'total_terkirim')
            ->selectSub(function ($query) {
                $query->from('jurnal')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('jurnal.siswa_id', 'siswa.id')
                    ->where('jurnal.status', 'disetujui');
            }, 'total_disetujui')
            ->selectSub(function ($query) {
                $query->from('jurnal')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('jurnal.siswa_id', 'siswa.id')
                    ->whereIn('jurnal.status', [
                        'menunggu_guru',
                        'revisi_guru',
                        'revisi_dudi'
                    ]);
            }, 'total_menunggu_revisi')
            ->selectSub(function ($query) {
                $query->from('jurnal')
                    ->select('jurnal.judul')
                    ->whereColumn('jurnal.siswa_id', 'siswa.id')
                    ->where('jurnal.status', '!=', 'draft')
                    ->orderByDesc('jurnal.tanggal')
                    ->orderByDesc('jurnal.id')
                    ->limit(1);
            }, 'aktivitas_utama')
            ->orderBy('users.nama')
            ->get();

        $jumlahSiswa = $rekap->count();

        $totalJurnalTerkirim = $rekap->sum('total_terkirim');
        $totalJurnalDisetujui = $rekap->sum('total_disetujui');
        $totalMenungguRevisi = $rekap->sum('total_menunggu_revisi');

        $persentasePersetujuan = $totalJurnalTerkirim > 0
            ? round(($totalJurnalDisetujui / $totalJurnalTerkirim) * 100, 1)
            : 0;

        $totalAbsensi = DB::table('absensi')
            ->join('penempatan_pkl', 'absensi.siswa_id', '=', 'penempatan_pkl.siswa_id')
            ->where('penempatan_pkl.guru_id', $guru->id)
            ->count();

        $totalHadir = DB::table('absensi')
            ->join('penempatan_pkl', 'absensi.siswa_id', '=', 'penempatan_pkl.siswa_id')
            ->where('penempatan_pkl.guru_id', $guru->id)
            ->where('absensi.status', 'hadir')
            ->count();

        $rataKehadiran = $totalAbsensi > 0
            ? round(($totalHadir / $totalAbsensi) * 100, 1)
            : 0;

        return view('guru.rekap-jurnal-laporan', compact(
            'guru',
            'rekap',
            'jumlahSiswa',
            'totalJurnalTerkirim',
            'totalJurnalDisetujui',
            'totalMenungguRevisi',
            'persentasePersetujuan',
            'rataKehadiran'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | NOTIFIKASI GURU
    |--------------------------------------------------------------------------
    */

    public function notifikasi()
    {
        $guru = DB::table('guru')
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$guru, 404, 'Data guru tidak ditemukan.');

        $notifikasi = DB::table('notifikasi')
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->paginate(10);

        $totalBelumDibaca = DB::table('notifikasi')
            ->where('user_id', Auth::id())
            ->where('dibaca', false)
            ->count();

        return view('guru.notifikasi', compact(
            'guru',
            'notifikasi',
            'totalBelumDibaca'
        ));
    }

    public function tandaiSemuaNotifikasiDibaca()
    {
        DB::table('notifikasi')
            ->where('user_id', Auth::id())
            ->where('dibaca', false)
            ->update([
                'dibaca' => true,
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            'Semua notifikasi berhasil ditandai sudah dibaca.'
        );
    }
}
