<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ADMIN
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        $totalSiswa = DB::table('siswa')->count();

        $siswaAktif = DB::table('penempatan_pkl')
            ->where('status', 'berjalan')
            ->distinct()
            ->count('siswa_id');

        $totalGuru = DB::table('guru')->count();
        $totalDudi = DB::table('dudi')->count();

        $totalHadir = DB::table('absensi')
            ->whereDate('tanggal', today())
            ->where('status', 'hadir')
            ->count();

        $persentaseKehadiran = $siswaAktif > 0
            ? round(($totalHadir / $siswaAktif) * 100, 1)
            : 0;

        $jurnalDisetujui = DB::table('jurnal')
            ->where('status', 'disetujui')
            ->count();

        $jurnalMenunggu = DB::table('jurnal')
            ->where('status', 'menunggu_guru')
            ->count();

        $jurnalRevisi = DB::table('jurnal')
            ->whereIn('status', ['revisi_dudi', 'revisi_guru'])
            ->count();

        $totalJurnalStatistik = $jurnalDisetujui
            + $jurnalMenunggu
            + $jurnalRevisi;

        $persenDisetujui = $totalJurnalStatistik > 0
            ? round(($jurnalDisetujui / $totalJurnalStatistik) * 100)
            : 0;

        $persenMenunggu = $totalJurnalStatistik > 0
            ? round(($jurnalMenunggu / $totalJurnalStatistik) * 100)
            : 0;

        $persenRevisi = $totalJurnalStatistik > 0
            ? round(($jurnalRevisi / $totalJurnalStatistik) * 100)
            : 0;

        $aktivitasPenempatan = DB::table('penempatan_pkl as p')
            ->leftJoin('siswa as s', 'p.siswa_id', '=', 's.id')
            ->leftJoin('users as u', 's.user_id', '=', 'u.id')
            ->select('p.updated_at as waktu', 'u.nama as nama_siswa')
            ->get()
            ->map(function ($item) {
                return (object) [
                    'waktu' => $item->waktu,
                    'judul' => 'Penempatan PKL diperbarui',
                    'deskripsi' => 'Penempatan siswa ' .
                        ($item->nama_siswa ?? '-') . ' diperbarui.',
                ];
            });

        $aktivitasDudi = DB::table('dudi')
            ->select('created_at as waktu', 'nama_perusahaan')
            ->get()
            ->map(function ($item) {
                return (object) [
                    'waktu' => $item->waktu,
                    'judul' => 'Mitra baru: ' . $item->nama_perusahaan,
                    'deskripsi' => 'Perusahaan mitra ditambahkan ke sistem.',
                ];
            });

        $aktivitasLaporan = DB::table('laporan')
            ->select('created_at as waktu', 'judul')
            ->get()
            ->map(function ($item) {
                return (object) [
                    'waktu' => $item->waktu,
                    'judul' => 'Laporan baru dibuat',
                    'deskripsi' => $item->judul,
                ];
            });

        $aktivitas = $aktivitasPenempatan
            ->concat($aktivitasDudi)
            ->concat($aktivitasLaporan)
            ->sortByDesc('waktu')
            ->take(5)
            ->values();

        return view('admin.dashboard', compact(
            'totalSiswa',
            'siswaAktif',
            'totalGuru',
            'totalDudi',
            'totalHadir',
            'persentaseKehadiran',
            'jurnalDisetujui',
            'jurnalMenunggu',
            'jurnalRevisi',
            'totalJurnalStatistik',
            'persenDisetujui',
            'persenMenunggu',
            'persenRevisi',
            'aktivitas'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | DATA SISWA
    |--------------------------------------------------------------------------
    */

    public function siswa(Request $request)
    {
        $query = DB::table('siswa as s')
            ->join('users as u', 's.user_id', '=', 'u.id')
            ->leftJoin('penempatan_pkl as p', function ($join) {
                $join->on('p.siswa_id', '=', 's.id')
                    ->where('p.status', '=', 'berjalan');
            })
            ->select(
                's.id',
                's.nisn',
                'u.nama',
                's.kelas',
                'p.id as penempatan_id'
            );

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('u.nama', 'like', "%{$cari}%")
                    ->orWhere('s.nisn', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('kelas')) {
            $query->where('s.kelas', $request->kelas);
        }

        $siswa = $query
            ->orderBy('u.nama')
            ->paginate(10)
            ->withQueryString();

        $kelasList = DB::table('siswa')
            ->select('kelas')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        return view('admin.siswa', compact('siswa', 'kelasList'));
    }

    /*
    |--------------------------------------------------------------------------
    | DATA GURU
    |--------------------------------------------------------------------------
    */

    public function guru()
    {
        $guru = DB::table('guru as g')
            ->join('users as u', 'g.user_id', '=', 'u.id')
            ->leftJoin('penempatan_pkl as p', 'p.guru_id', '=', 'g.id')
            ->leftJoin('siswa as s', 'p.siswa_id', '=', 's.id')
            ->select(
                'g.id',
                'g.nip',
                'u.nama',
                DB::raw("GROUP_CONCAT(DISTINCT s.kelas ORDER BY s.kelas SEPARATOR ' & ') as jurusan_binaan"),
                DB::raw('COUNT(DISTINCT s.id) as jumlah_siswa')
            )
            ->groupBy('g.id', 'g.nip', 'u.nama')
            ->orderBy('u.nama')
            ->get();

        return view('admin.guru', compact('guru'));
    }

    /*
    |--------------------------------------------------------------------------
    | DATA PERUSAHAAN PKL
    |--------------------------------------------------------------------------
    */

    public function dudi()
    {
        $dudi = DB::table('dudi as d')
            ->leftJoin('penempatan_pkl as p', 'p.dudi_id', '=', 'd.id')
            ->select(
                'd.id',
                'd.nama_perusahaan',
                'd.alamat',
                'd.penanggung_jawab',
                'd.no_hp',
                DB::raw('COUNT(DISTINCT p.siswa_id) as jumlah_siswa'),
                DB::raw('MIN(p.tanggal_mulai) as periode_mulai'),
                DB::raw('MAX(p.tanggal_selesai) as periode_selesai')
            )
            ->groupBy(
                'd.id',
                'd.nama_perusahaan',
                'd.alamat',
                'd.penanggung_jawab',
                'd.no_hp'
            )
            ->orderBy('d.nama_perusahaan')
            ->get();

        return view('admin.dudi', compact('dudi'));
    }

    /*
    |--------------------------------------------------------------------------
    | PENEMPATAN PKL
    |--------------------------------------------------------------------------
    */

    public function penempatan()
    {
        $penempatan = DB::table('penempatan_pkl as p')
            ->join('siswa as s', 'p.siswa_id', '=', 's.id')
            ->join('users as us', 's.user_id', '=', 'us.id')
            ->join('dudi as d', 'p.dudi_id', '=', 'd.id')
            ->join('guru as g', 'p.guru_id', '=', 'g.id')
            ->join('users as ug', 'g.user_id', '=', 'ug.id')
            ->select(
                'p.id',
                'us.nama as nama_siswa',
                's.kelas',
                'd.nama_perusahaan',
                'ug.nama as nama_guru',
                'p.tanggal_mulai',
                'p.tanggal_selesai',
                'p.status'
            )
            ->orderByDesc('p.tanggal_mulai')
            ->get();

        $siswa = DB::table('siswa as s')
            ->join('users as u', 's.user_id', '=', 'u.id')
            ->select('s.id', 'u.nama', 's.kelas')
            ->orderBy('u.nama')
            ->get();

        $dudi = DB::table('dudi')
            ->select('id', 'nama_perusahaan')
            ->orderBy('nama_perusahaan')
            ->get();

        $guru = DB::table('guru as g')
            ->join('users as u', 'g.user_id', '=', 'u.id')
            ->select('g.id', 'u.nama')
            ->orderBy('u.nama')
            ->get();

        return view('admin.penempatan', compact(
            'penempatan',
            'siswa',
            'dudi',
            'guru'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PENEMPATAN
    |--------------------------------------------------------------------------
    */

    public function simpanPenempatan(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'dudi_id' => 'required|exists:dudi,id',
            'guru_id' => 'required|exists:guru,id',
            'tanggal_mulai' => 'required|date',
        ]);

        $sudahDitempatkan = DB::table('penempatan_pkl')
            ->where('siswa_id', $request->siswa_id)
            ->where('status', 'berjalan')
            ->exists();

        if ($sudahDitempatkan) {
            return redirect()
                ->route('admin.penempatan')
                ->withInput()
                ->with('error', 'Siswa tersebut masih memiliki penempatan PKL yang berjalan.');
        }

        DB::table('penempatan_pkl')->insert([
            'siswa_id' => $request->siswa_id,
            'dudi_id' => $request->dudi_id,
            'guru_id' => $request->guru_id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => null,
            'status' => 'berjalan',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.penempatan')
            ->with('success', 'Penempatan siswa berhasil disimpan.');
    }

    /*
    |--------------------------------------------------------------------------
    | LAPORAN SEKOLAH
    |--------------------------------------------------------------------------
    */

    public function laporan()
    {
        $laporanKehadiran = DB::table('absensi')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        $totalAbsensi = DB::table('absensi')->count();

        $totalHadir = DB::table('absensi')
            ->where('status', 'hadir')->count();

        $totalIzin = DB::table('absensi')
            ->where('status', 'izin')->count();

        $totalSakit = DB::table('absensi')
            ->where('status', 'sakit')->count();

        $totalAlpa = DB::table('absensi')
            ->where('status', 'alpa')->count();

        $persentaseHadir = $totalAbsensi > 0
            ? round(($totalHadir / $totalAbsensi) * 100, 1)
            : 0;

        $totalJurnal = DB::table('jurnal')->count();

        $jurnalDraft = DB::table('jurnal')
            ->where('status', 'draft')->count();

        $jurnalDikirim = DB::table('jurnal')
            ->where('status', 'dikirim')->count();

        $jurnalRevisi = DB::table('jurnal')
            ->whereIn('status', ['revisi_dudi', 'revisi_guru'])->count();

        $jurnalMenunggu = DB::table('jurnal')
            ->where('status', 'menunggu_guru')->count();

        $jurnalDisetujui = DB::table('jurnal')
            ->where('status', 'disetujui')->count();

        $laporanJurnal = DB::table('jurnal')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        $totalPenempatan = DB::table('penempatan_pkl')->count();

        $penempatanDirencanakan = DB::table('penempatan_pkl')
            ->where('status', 'direncanakan')->count();

        $penempatanBerjalan = DB::table('penempatan_pkl')
            ->where('status', 'berjalan')->count();

        $penempatanSelesai = DB::table('penempatan_pkl')
            ->where('status', 'selesai')->count();

        $laporanPenempatan = DB::table('penempatan_pkl as p')
            ->join('siswa as s', 'p.siswa_id', '=', 's.id')
            ->join('users as us', 's.user_id', '=', 'us.id')
            ->join('dudi as d', 'p.dudi_id', '=', 'd.id')
            ->join('guru as g', 'p.guru_id', '=', 'g.id')
            ->join('users as ug', 'g.user_id', '=', 'ug.id')
            ->select(
                'us.nama as nama_siswa',
                's.kelas',
                'd.nama_perusahaan',
                'ug.nama as nama_guru',
                'p.tanggal_mulai',
                'p.tanggal_selesai',
                'p.status'
            )
            ->orderByDesc('p.tanggal_mulai')
            ->get();

        $totalGuru = DB::table('guru')->count();

        $laporanSupervisi = DB::table('penilaian as p')
            ->join('guru as g', 'p.guru_id', '=', 'g.id')
            ->join('users as u', 'g.user_id', '=', 'u.id')
            ->select(
                'g.id',
                'g.nip',
                'u.nama as nama_guru',
                DB::raw('COUNT(p.id) as jumlah_penilaian'),
                DB::raw('ROUND(AVG(p.nilai_kedisiplinan), 2) as rata_kedisiplinan'),
                DB::raw('ROUND(AVG(p.nilai_kerjasama), 2) as rata_kerjasama'),
                DB::raw('ROUND(AVG(p.nilai_keterampilan), 2) as rata_keterampilan'),
                DB::raw('ROUND(AVG(p.nilai_tanggung_jawab), 2) as rata_tanggung_jawab'),
                DB::raw('ROUND(AVG(p.nilai_akhir), 2) as rata_nilai_akhir')
            )
            ->groupBy('g.id', 'g.nip', 'u.nama')
            ->orderBy('u.nama')
            ->get();

        return view('admin.laporan', compact(
            'laporanKehadiran',
            'totalAbsensi',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlpa',
            'persentaseHadir',
            'totalJurnal',
            'jurnalDraft',
            'jurnalDikirim',
            'jurnalRevisi',
            'jurnalMenunggu',
            'jurnalDisetujui',
            'laporanJurnal',
            'totalPenempatan',
            'penempatanDirencanakan',
            'penempatanBerjalan',
            'penempatanSelesai',
            'laporanPenempatan',
            'totalGuru',
            'laporanSupervisi'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | PENGATURAN ADMIN
    |--------------------------------------------------------------------------
    */

    public function pengaturan()
    {
        $dataPengaturan = DB::table('pengaturan')
            ->pluck('nilai', 'nama_pengaturan');

        return view('admin.pengaturan', compact('dataPengaturan'));
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PENGATURAN ADMIN
    |--------------------------------------------------------------------------
    */

    public function simpanPengaturan(Request $request)
    {
        $request->validate([
            'nama_sekolah' => 'required|string|max:100',
            'tahun_ajaran' => 'required|string|max:20',
            'tanggal_mulai_pkl' => 'required|date',
            'tanggal_selesai_pkl' => 'required|date|after_or_equal:tanggal_mulai_pkl',
            'batas_jam_masuk' => 'required|date_format:H:i',
        ]);

        $pengaturan = [
            'nama_sekolah' => $request->nama_sekolah,
            'tahun_ajaran' => $request->tahun_ajaran,
            'tanggal_mulai_pkl' => $request->tanggal_mulai_pkl,
            'tanggal_selesai_pkl' => $request->tanggal_selesai_pkl,
            'batas_jam_masuk' => $request->batas_jam_masuk,
        ];

        foreach ($pengaturan as $nama => $nilai) {
            DB::table('pengaturan')->updateOrInsert(
                ['nama_pengaturan' => $nama],
                [
                    'nilai' => $nilai,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        return redirect()
            ->route('admin.pengaturan')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }
}
